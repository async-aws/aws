<?php

declare(strict_types=1);

namespace AsyncAws\Test\Unit\CodeGenerator\Smithy;

use AsyncAws\CodeGenerator\Smithy\ModelConverter;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ModelConverterTest extends TestCase
{
    public function testMetadata(): void
    {
        $metadata = $this->convert([], ['aws.protocols#awsQuery' => [], 'aws.protocols#awsJson1_0' => []])['source']['metadata'];

        self::assertSame('json', $metadata['protocol']);
        self::assertSame('1.0', $metadata['jsonVersion']);
        self::assertSame('Demo_2020', $metadata['targetPrefix']);
        self::assertSame('2020-01-01', $metadata['apiVersion']);
        self::assertSame('demo', $metadata['endpointPrefix']);
        self::assertSame('demo-signing', $metadata['signingName']);
    }

    public function testDefaultEndpointPrefix(): void
    {
        $definitions = (new ModelConverter())->convert(['smithy' => '2.0', 'shapes' => [
            'demo#Braket' => ['type' => 'service', 'version' => '2020-01-01', 'traits' => [
                'aws.api#service' => ['sdkId' => 'Braket'],
                'aws.protocols#restJson1' => [],
                'smithy.rules#endpointRuleSet' => ['parameters' => [], 'rules' => []],
            ]],
        ]]);

        self::assertSame('braket', $definitions['source']['metadata']['endpointPrefix']);
    }

    public function testRejectsUnsupportedProtocol(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->convert([], ['smithy.protocols#rpcv2Cbor' => []]);
    }

    public function testRejectsModelsWithoutEndpointRules(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('The model of the service "demo#Demo_2020" has no endpoint rules');
        $this->convert([], ['aws.protocols#restJson1' => [], 'smithy.rules#endpointRuleSet' => []]);
    }

    public function testRejectsDuplicateNames(): void
    {
        $shape = ['type' => 'structure', 'members' => []];

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('The model contains several shapes named "Bucket".');
        (new ModelConverter())->convert(['smithy' => '2.0', 'shapes' => [
            'demo#Demo' => ['type' => 'service', 'version' => '2020-01-01', 'traits' => [
                'aws.api#service' => ['sdkId' => 'Demo', 'arnNamespace' => 'demo'],
                'aws.protocols#restJson1' => [],
                'smithy.rules#endpointRuleSet' => ['parameters' => [], 'rules' => []],
            ]],
            'demo#Bucket' => $shape,
            'demo.other#Bucket' => $shape,
        ]]);
    }

    public function testRejectsOtherFormats(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        (new ModelConverter())->convert(['version' => '2.0', 'shapes' => []]);
    }

    #[DataProvider('provideUris')]
    public function testRemovesOperationIdFromUri(string $uri, string $expected): void
    {
        $operation = ['type' => 'operation', 'traits' => ['smithy.api#http' => ['method' => 'GET', 'uri' => $uri]]];

        $source = $this->convert(['Get' => $operation], ['aws.protocols#restXml' => []])['source'];

        self::assertSame(['method' => 'GET', 'requestUri' => $expected], $source['operations']['Get']['http']);
    }

    public static function provideUris(): iterable
    {
        yield ['/{Bucket}/{Key+}?x-id=Get', '/{Bucket}/{Key+}'];
        yield ['/{Bucket}?list-type=2&x-id=Get', '/{Bucket}?list-type=2'];
        yield ['/{Bucket}?x-id=Get&uploads', '/{Bucket}?uploads'];
        yield ['/{Bucket}?uploads', '/{Bucket}?uploads'];
    }

    public function testMembers(): void
    {
        $source = $this->convert([
            'Input' => ['type' => 'structure', 'members' => [
                'Id' => ['target' => 'demo#Id', 'traits' => ['smithy.api#httpLabel' => [], 'smithy.api#required' => []]],
                'Since' => ['target' => 'smithy.api#Timestamp', 'traits' => ['smithy.api#timestampFormat' => 'date-time', 'smithy.api#httpQuery' => 'since']],
                'Color' => ['target' => 'demo#Color', 'traits' => ['smithy.api#jsonName' => 'color']],
                'Choice' => ['target' => 'demo#Choice'],
            ]],
            'Id' => ['type' => 'string'],
            'Color' => ['type' => 'enum', 'members' => [
                'RED' => ['target' => 'smithy.api#Unit', 'traits' => ['smithy.api#enumValue' => 'red']],
                'BLUE' => ['target' => 'smithy.api#Unit'],
            ]],
            'Choice' => ['type' => 'union', 'members' => ['Text' => ['target' => 'smithy.api#String']]],
        ], ['aws.protocols#restJson1' => []])['source'];

        $input = $source['shapes']['Input'];
        self::assertSame(['Id'], $input['required']);
        self::assertSame(['shape' => 'Id', 'location' => 'uri', 'locationName' => 'Id'], $input['members']['Id']);
        self::assertSame('since', $input['members']['Since']['locationName']);
        self::assertSame('iso8601', $source['shapes'][$input['members']['Since']['shape']]['timestampFormat']);
        self::assertSame('color', $input['members']['Color']['locationName']);
        self::assertSame(['red', 'BLUE'], $source['shapes']['Color']['enum']);
        self::assertTrue($source['shapes']['Choice']['union']);
        self::assertSame(['type' => 'string'], $source['shapes']['String']);
    }

    public function testFlattened(): void
    {
        $flattened = ['smithy.api#xmlFlattened' => []];
        $shapes = $this->convert([
            'A' => ['type' => 'structure', 'members' => [
                'Always' => ['target' => 'demo#AlwaysList', 'traits' => $flattened],
                'Sometimes' => ['target' => 'demo#SometimesList', 'traits' => $flattened],
            ]],
            'B' => ['type' => 'structure', 'members' => ['Sometimes' => ['target' => 'demo#SometimesList']]],
            'AlwaysList' => ['type' => 'list', 'member' => ['target' => 'smithy.api#String']],
            'SometimesList' => ['type' => 'list', 'member' => ['target' => 'smithy.api#String']],
        ], ['aws.protocols#restXml' => []])['source']['shapes'];

        self::assertTrue($shapes['AlwaysList']['flattened']);
        self::assertArrayNotHasKey('flattened', $shapes['A']['members']['Always']);
        self::assertArrayNotHasKey('flattened', $shapes['SometimesList']);
        self::assertTrue($shapes['A']['members']['Sometimes']['flattened']);
        self::assertArrayNotHasKey('flattened', $shapes['B']['members']['Sometimes']);
    }

    #[DataProvider('provideErrors')]
    public function testErrors(array $protocols, ?array $expected): void
    {
        $shapes = $this->convert(['NotFoundException' => ['type' => 'structure', 'members' => [], 'traits' => [
            'smithy.api#error' => 'client',
            'smithy.api#httpError' => 404,
            'aws.protocols#awsQueryError' => ['code' => 'NotFound', 'httpResponseCode' => 400],
        ]]], array_fill_keys($protocols, []))['source']['shapes'];

        self::assertTrue($shapes['NotFoundException']['exception']);
        self::assertSame($expected, $shapes['NotFoundException']['error'] ?? null);
    }

    public static function provideErrors(): iterable
    {
        yield 'query errors have a code' => [['aws.protocols#awsQuery'], ['senderFault' => true, 'httpStatusCode' => 400, 'code' => 'NotFound']];
        yield 'JSON errors are identified by their shape' => [['aws.protocols#awsJson1_0'], null];
        yield 'services supporting CBOR have details' => [['aws.protocols#awsJson1_0', 'smithy.protocols#rpcv2Cbor'], ['senderFault' => true, 'httpStatusCode' => 400, 'code' => 'NotFound']];
    }

    public function testOperationTraits(): void
    {
        $definitions = $this->convert([
            'List' => ['type' => 'operation', 'output' => ['target' => 'demo#Output'], 'traits' => [
                'smithy.api#documentation' => "<p>Lists\n      items</p>",
                'smithy.api#paginated' => ['items' => 'Items'],
                'smithy.waiters#waitable' => ['Ready' => ['minDelay' => 5, 'acceptors' => [
                    ['state' => 'success', 'matcher' => ['success' => true]],
                    ['state' => 'retry', 'matcher' => ['errorType' => 'demo#NotFound']],
                    ['state' => 'failure', 'matcher' => ['output' => ['path' => 'Status', 'expected' => 'KO', 'comparator' => 'stringEquals']]],
                ]]],
            ]],
            'Output' => ['type' => 'structure', 'members' => []],
        ], ['aws.protocols#awsQuery' => [], 'smithy.api#paginated' => ['inputToken' => 'Next', 'outputToken' => 'NextToken']]);

        self::assertSame(['shape' => 'Output', 'resultWrapper' => 'ListResult'], $definitions['source']['operations']['List']['output']);
        self::assertSame('<p>Lists items</p>', $definitions['documentation']['operations']['List']);
        self::assertSame(['input_token' => 'Next', 'output_token' => 'NextToken', 'result_key' => 'Items'], $definitions['pagination']['pagination']['List']);
        self::assertSame(['operation' => 'List', 'delay' => 5, 'acceptors' => [
            ['matcher' => 'status', 'expected' => 200, 'state' => 'success'],
            ['matcher' => 'error', 'expected' => 'NotFound', 'state' => 'retry'],
            ['matcher' => 'path', 'argument' => 'Status', 'expected' => 'KO', 'state' => 'failure'],
        ]], $definitions['waiter']['waiters']['Ready']);
    }

    private function convert(array $shapes, array $serviceTraits): array
    {
        $model = ['demo#Demo_2020' => ['type' => 'service', 'version' => '2020-01-01', 'traits' => $serviceTraits + [
            'aws.api#service' => ['sdkId' => 'Demo', 'arnNamespace' => 'demo'],
            'aws.auth#sigv4' => ['name' => 'demo-signing'],
            'smithy.rules#endpointRuleSet' => ['parameters' => [], 'rules' => []],
        ]]];
        foreach ($shapes as $name => $shape) {
            $model['demo#' . $name] = $shape;
        }

        return (new ModelConverter())->convert(['smithy' => '2.0', 'shapes' => $model]);
    }
}
