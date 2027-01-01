<?php

declare(strict_types=1);

namespace AsyncAws\CodeGenerator\Generator;

use AsyncAws\CodeGenerator\Smithy\EndpointResolver;
use AsyncAws\CodeGenerator\Smithy\Partitions;

/**
 * Generates the methods of the client describing its endpoints, except when `AbstractApi` already handles them.
 *
 * @phpstan-import-type Endpoint from EndpointResolver
 * @phpstan-import-type Endpoints from EndpointResolver
 *
 * @internal
 */
final class EndpointGenerator
{
    /**
     * @param Endpoints $endpoints
     * @param string[]  $supportedVersions
     *
     * @return array<string, string|null> body by method, null when the parent is enough
     */
    public function generate(string $serviceName, array $endpoints, array $supportedVersions): array
    {
        $methods = ['getEndpointMetadata' => null, 'getServiceCode' => null, 'getFipsServiceCode' => null, 'getSignatureScopeName' => null, 'getSignatureVersion' => null];

        $default = $endpoints['default'];
        $usesParent = false;
        if (null !== $default && null === $default['signRegion'] && preg_match('#^https://([^%]+)\.%region%\.%dnsSuffix%$#', $default['endpoint'], $matches)) {
            $signVersions = array_values(array_intersect($supportedVersions, $default['signVersions']));
            if (1 === \count($signVersions)) {
                $usesParent = true;
                $methods['getServiceCode'] = \sprintf('return %s;', var_export($matches[1], true));
                $methods['getFipsServiceCode'] = self::generateFipsServiceCode($matches[1], $endpoints['fips']);
                if ($matches[1] !== $default['signService']) {
                    $methods['getSignatureScopeName'] = \sprintf('return %s;', var_export($default['signService'], true));
                }
                if ('v4' !== $signVersions[0]) {
                    $methods['getSignatureVersion'] = \sprintf('return %s;', var_export($signVersions[0], true));
                }
            }
        }

        $dump = static fn (?array $endpoint): string => self::dumpEndpoint($serviceName, $endpoint, $supportedVersions);

        $body = '';
        if (null !== $endpoints['global']) {
            $body .= \sprintf("if (null === \$region) {\n%s}\n\n", $dump($endpoints['global']));
        } elseif (!$usesParent) {
            $body .= "if (null === \$region) {\n\$region = Configuration::DEFAULT_REGION;}\n\n";
        }

        $regions = $endpoints['regions'];
        $partitions = array_flip(Partitions::getPrefixes());
        $conditions = [];
        foreach ($endpoints['prefixes'] as $prefix => $endpoint) {
            $globalRegion = $partitions[$prefix] . '-global';
            if (isset($regions[$globalRegion]) && $regions[$globalRegion] === $endpoint) {
                $conditions[$dump($endpoint)][] = \sprintf('%s === $region', var_export($globalRegion, true));
                unset($regions[$globalRegion]);
            }
            $conditions[$dump($endpoint)][] = \sprintf('str_starts_with($region, %s)', var_export($prefix, true));
        }

        $cases = [];
        foreach ($regions as $region => $endpoint) {
            $cases[$dump($endpoint)][] = $region;
        }
        if ([] !== $cases) {
            $body .= "switch (\$region) {\n";
            foreach ($cases as $code => $names) {
                foreach ($names as $region) {
                    $body .= \sprintf("case %s:\n", var_export($region, true));
                }
                $body .= $code;
            }
            $body .= "}\n\n";
        }
        if (!$usesParent || null === $endpoints['fips']) {
            $body .= \sprintf("if (str_starts_with(\$region, 'fips-') || str_ends_with(\$region, '-fips')) {\n%s}\n", $dump(null));
        }
        foreach ($conditions as $code => $tests) {
            $body .= \sprintf("if (%s) {\n%s}\n", implode(' || ', $tests), $code);
        }

        if (!$usesParent) {
            $methods['getEndpointMetadata'] = $body . "\n" . $dump($default);
        } elseif ('' !== $body) {
            $methods['getEndpointMetadata'] = $body . "\nreturn parent::getEndpointMetadata(\$region);";
        }

        return $methods;
    }

    /**
     * @param Endpoint|null $endpoint
     * @param string[]      $supportedVersions
     */
    private static function dumpEndpoint(string $serviceName, ?array $endpoint, array $supportedVersions): string
    {
        if (null === $endpoint) {
            return \sprintf('throw new UnsupportedRegion(sprintf(\'The region "%%s" is not supported by "%s".\', $region));', $serviceName) . "\n";
        }

        return strtr('return [
            "endpoint" => ENDPOINT,
            "signRegion" => REGION,
            "signService" => SERVICE,
            "signVersions" => VERSIONS,
        ];' . "\n", [
            'ENDPOINT' => strtr('"' . $endpoint['endpoint'] . '"', ['%region%' => '$region', '%dnsSuffix%' => 'amazonaws.com']),
            'REGION' => null === $endpoint['signRegion'] ? '$region' : var_export($endpoint['signRegion'], true),
            'SERVICE' => var_export($endpoint['signService'], true),
            'VERSIONS' => json_encode(array_values(array_intersect($supportedVersions, $endpoint['signVersions']))),
        ]);
    }

    /**
     * @param array{regions: array<string, string>, prefixes: array<string, string>, default: string}|null $codes
     */
    private static function generateFipsServiceCode(string $serviceCode, ?array $codes): ?string
    {
        if (null === $codes) {
            return null;
        }

        $conditions = [];
        foreach ($codes['regions'] as $region => $code) {
            $conditions[$code][] = \sprintf('%s === $region', var_export($region, true));
        }
        foreach ($codes['prefixes'] as $prefix => $code) {
            $conditions[$code][] = \sprintf('str_starts_with($region, %s)', var_export($prefix, true));
        }
        $isRegular = $serviceCode . '-fips' === $codes['default'];
        if ([] === $conditions && $isRegular) {
            return null;
        }

        $body = '';
        foreach ($conditions as $code => $tests) {
            $body .= \sprintf("if (%s) {\nreturn %s;\n}\n\n", implode(' || ', $tests), var_export($code, true));
        }

        return $body . ($isRegular ? 'return parent::getFipsServiceCode($region);' : \sprintf('return %s;', var_export($codes['default'], true)));
    }
}
