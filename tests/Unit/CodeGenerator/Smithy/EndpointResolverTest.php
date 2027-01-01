<?php

declare(strict_types=1);

namespace AsyncAws\Test\Unit\CodeGenerator\Smithy;

use AsyncAws\CodeGenerator\Generator\EndpointGenerator;
use AsyncAws\CodeGenerator\Smithy\EndpointResolver;
use AsyncAws\CodeGenerator\Smithy\Partitions;
use AsyncAws\Core\AbstractApi;
use AsyncAws\Core\Configuration;
use AsyncAws\Core\Exception\UnsupportedRegion;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class EndpointResolverTest extends TestCase
{
    #[DataProvider('provideRegions')]
    public function testGeneratedEndpoint(?string $region, string $endpoint, string $signRegion): void
    {
        $metadata = $this->getMetadata(self::getRegionalRules(), $region);

        self::assertSame($endpoint, $metadata['endpoint']);
        self::assertSame($signRegion, $metadata['signRegion']);
        self::assertSame('demo', $metadata['signService']);
        self::assertSame(['v4'], $metadata['signVersions']);
    }

    public static function provideRegions(): iterable
    {
        yield 'default region' => [null, 'https://demo.us-east-1.amazonaws.com', 'us-east-1'];
        yield 'standard' => ['eu-west-3', 'https://demo.eu-west-3.amazonaws.com', 'eu-west-3'];
        yield 'China' => ['cn-north-1', 'https://demo.cn-north-1.amazonaws.com.cn', 'cn-north-1'];
        yield 'isolated' => ['us-iso-west-1', 'https://demo.us-iso-west-1.c2s.ic.gov', 'us-iso-west-1'];
        yield 'other isolated partition' => ['us-isob-west-1', 'https://demo.us-isob-west-1.sc2s.sgov.gov', 'us-isob-west-1'];
        yield 'FIPS prefix' => ['fips-us-east-2', 'https://demo-fips.us-east-2.amazonaws.com', 'us-east-2'];
        yield 'FIPS suffix' => ['us-gov-west-1-fips', 'https://demo-fips.us-gov-west-1.amazonaws.com', 'us-gov-west-1'];
        yield 'FIPS for a region opened later' => ['fips-mx-central-7', 'https://demo-fips.mx-central-7.amazonaws.com', 'mx-central-7'];
        yield 'specific rule' => ['local', 'http://localhost:8000', 'us-east-1'];
    }

    public function testDomainNamesMatchCore(): void
    {
        foreach (Partitions::getPrefixes() as $prefix) {
            $region = ('' === $prefix ? 'us-' : $prefix) . 'any-1';

            self::assertSame(\sprintf('https://demo.%s.%s', $region, Partitions::resolve($region)['dnsSuffix']), $this->getMetadata(self::getRegionalRules(), $region)['endpoint']);
        }

        $endpoints = (new EndpointResolver())->resolve(self::getRegionalRules(), ['signingName' => 'demo', 'signatureVersion' => 'v4']);
        self::assertSame([], $endpoints['prefixes']);
    }

    public function testGlobalEndpoint(): void
    {
        $rules = ['parameters' => self::getParameters(), 'rules' => [[
            'type' => 'tree',
            'conditions' => [['fn' => 'aws.partition', 'argv' => [['ref' => 'Region']], 'assign' => 'PartitionResult']],
            'rules' => [[
                'type' => 'endpoint',
                'conditions' => [],
                'endpoint' => [
                    'url' => 'https://demo.{PartitionResult#dnsSuffix}',
                    'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingRegion' => '{PartitionResult#implicitGlobalRegion}']]],
                ],
            ]],
        ]]];

        self::assertSame('https://demo.amazonaws.com', $this->getMetadata($rules, null)['endpoint']);
        self::assertSame('us-east-1', $this->getMetadata($rules, 'eu-west-1')['signRegion']);
        self::assertSame('https://demo.amazonaws.com.cn', $this->getMetadata($rules, 'aws-cn-global')['endpoint']);
        self::assertSame('cn-northwest-1', $this->getMetadata($rules, 'cn-north-1')['signRegion']);
        self::assertSame('us-gov-west-1', $this->getMetadata($rules, 'us-gov-east-1')['signRegion']);
    }

    public function testRejectedRegion(): void
    {
        $rules = ['parameters' => self::getParameters(), 'rules' => [
            ['type' => 'error', 'conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]]], 'error' => 'FIPS is not supported'],
            ['type' => 'endpoint', 'conditions' => [], 'endpoint' => ['url' => 'https://demo.{Region}.amazonaws.com']],
        ]];

        self::assertSame('https://demo.eu-west-1.amazonaws.com', $this->getMetadata($rules, 'eu-west-1')['endpoint']);
        $this->expectException(UnsupportedRegion::class);
        $this->getMetadata($rules, 'fips-us-east-2');
    }

    public function testSpecificFipsEndpoints(): void
    {
        $rules = self::getRegionalRules();
        $endpoint = static fn (string $url, array $conditions): array => ['type' => 'endpoint', 'conditions' => $conditions, 'endpoint' => ['url' => $url]];
        $isFips = ['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]];
        array_unshift(
            $rules['rules'][0]['rules'],
            $endpoint('https://demo.{Region}.amazonaws.com', [$isFips, ['fn' => 'stringEquals', 'argv' => [['fn' => 'getAttr', 'argv' => [['ref' => 'PartitionResult'], 'name']], 'aws-us-gov']]]),
            $endpoint('https://special.{Region}.amazonaws.com', [$isFips, ['fn' => 'stringEquals', 'argv' => [['ref' => 'Region'], 'us-west-2']]])
        );

        self::assertSame('https://demo.us-gov-east-1.amazonaws.com', $this->getMetadata($rules, 'fips-us-gov-east-1')['endpoint']);
        self::assertSame('https://demo.us-gov-east-1.amazonaws.com', $this->getMetadata($rules, 'us-gov-east-1-fips')['endpoint']);
        self::assertSame('https://special.us-west-2.amazonaws.com', $this->getMetadata($rules, 'fips-us-west-2')['endpoint']);
        self::assertSame('https://demo-fips.us-east-1.amazonaws.com', $this->getMetadata($rules, 'fips-us-east-1')['endpoint']);
    }

    public function testGlobalFipsEndpoint(): void
    {
        $rules = ['parameters' => self::getParameters(), 'rules' => [
            ['type' => 'endpoint', 'conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]]], 'endpoint' => ['url' => 'https://demo-fips.amazonaws.com']],
            ['type' => 'endpoint', 'conditions' => [], 'endpoint' => ['url' => 'https://demo.amazonaws.com']],
        ]];

        self::assertSame('https://demo.amazonaws.com', $this->getMetadata($rules, 'eu-west-1')['endpoint']);
        self::assertSame('https://demo-fips.amazonaws.com', $this->getMetadata($rules, 'aws-global-fips')['endpoint']);
        self::assertSame('https://demo-fips.amazonaws.com', $this->getMetadata($rules, 'fips-aws-global')['endpoint']);
        $this->expectException(UnsupportedRegion::class);
        $this->getMetadata($rules, 'fips-us-east-1');
    }

    public function testUnknownPartition(): void
    {
        Partitions::assertKnown(['eu-west-1', 'us-south-1', 'us-gov-east-1', 'eusc-de-east-1']);

        $this->expectExceptionMessage('The partition of the region(s) "moon-sea-1" is unknown.');
        Partitions::assertKnown(['eu-west-1', 'moon-sea-1']);
    }

    private function getMetadata(array $rules, ?string $region): array
    {
        $endpoints = (new EndpointResolver())->resolve($rules, ['signingName' => 'demo', 'signatureVersion' => 'v4']);
        $code = '';
        foreach ((new EndpointGenerator())->generate('Demo', $endpoints, ['v4']) as $name => $body) {
            if (null !== $body) {
                $signature = ['getEndpointMetadata' => '(?string $region): array', 'getFipsServiceCode' => '(string $region): string'][$name] ?? '(): string';
                $code .= \sprintf('public function %s%s { %s }', $name, $signature, $body);
            }
        }
        $code = strtr($code, ['Configuration::' => '\\' . Configuration::class . '::', 'new UnsupportedRegion' => 'new \\' . UnsupportedRegion::class]);

        /** @var AbstractApi $client */
        $client = eval(\sprintf('return new class extends \\%s { public function __construct() {} %s };', AbstractApi::class, $code));

        return (new \ReflectionMethod($client, 'getEndpointMetadata'))->invoke($client, $region);
    }

    private static function getParameters(): array
    {
        return ['Region' => ['type' => 'string'], 'UseFIPS' => ['type' => 'boolean', 'default' => false]];
    }

    private static function getRegionalRules(): array
    {
        $endpoint = static fn (string $url): array => ['type' => 'endpoint', 'conditions' => [], 'endpoint' => ['url' => $url]];

        return ['parameters' => self::getParameters(), 'rules' => [[
            'type' => 'tree',
            'conditions' => [
                ['fn' => 'isSet', 'argv' => [['ref' => 'Region']]],
                ['fn' => 'aws.partition', 'argv' => [['ref' => 'Region']], 'assign' => 'PartitionResult'],
            ],
            'rules' => [
                ['conditions' => [['fn' => 'stringEquals', 'argv' => [['ref' => 'Region'], 'local']]], 'endpoint' => [
                    'url' => 'http://localhost:8000',
                    'properties' => ['authSchemes' => [['name' => 'sigv4', 'signingName' => 'demo', 'signingRegion' => 'us-east-1']]],
                ]] + $endpoint(''),
                ['conditions' => [['fn' => 'booleanEquals', 'argv' => [['ref' => 'UseFIPS'], true]]]] + $endpoint('https://demo-fips.{Region}.{PartitionResult#dnsSuffix}'),
                $endpoint('https://demo.{Region}.{PartitionResult#dnsSuffix}'),
            ],
        ]]];
    }
}
