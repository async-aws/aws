<?php

declare(strict_types=1);

namespace AsyncAws\CodeGenerator\Smithy;

/**
 * Resolves the endpoints of a service by prefix of region.
 *
 * URLs may contain the placeholders `%region%` and `%dnsSuffix%`.
 *
 * @phpstan-type Endpoint array{endpoint: string, signRegion: string|null, signService: string, signVersions: string[]}
 * @phpstan-type Endpoints array{global: Endpoint|null, regions: array<string, Endpoint|null>, prefixes: array<string, Endpoint|null>, default: Endpoint|null, fips: FipsServiceCodes|null}
 * @phpstan-type FipsServiceCodes array{regions: array<string, string>, prefixes: array<string, string>, default: string}
 *
 * @internal
 */
final class EndpointResolver
{
    /**
     * Partitions with a global FIPS endpoint.
     */
    private const GLOBAL_FIPS_PARTITIONS = ['aws', 'aws-us-gov'];

    /**
     * @param array<string, mixed> $ruleSet
     * @param array<string, mixed> $metadata
     *
     * @return Endpoints
     */
    public function resolve(array $ruleSet, array $metadata): array
    {
        $rules = new EndpointRuleSet($ruleSet);

        $global = $this->resolveRegion($rules, $metadata, 'aws-global');
        if (null !== $global && str_contains($global['endpoint'], '%region%')) {
            $global = null;
        }

        $endpoints = ['global' => $global, 'regions' => [], 'prefixes' => [], 'default' => $this->resolveRegion($rules, $metadata, 'us-any-1'), 'fips' => $this->resolveFipsServiceCodes($rules, $metadata)];
        if (null !== $endpoints['default']) {
            $endpoints['default']['endpoint'] = (string) preg_replace('/(?<=%region%\.)amazonaws\.com$/', '%dnsSuffix%', $endpoints['default']['endpoint']);
        }
        foreach (array_filter(Partitions::getPrefixes()) as $prefix) {
            $region = $prefix . 'any-1';
            $endpoint = $this->resolveRegion($rules, $metadata, $region);
            if (!self::isSame($endpoint, $endpoints['default'], $region)) {
                $endpoints['prefixes'][$prefix] = $endpoint;
            }
        }

        foreach ($rules->getSpecificRegions() as $region) {
            $endpoint = $this->resolveRegion($rules, $metadata, $region);
            if (!self::isSame($endpoint, self::getGenericEndpoint($endpoints, $region), $region)) {
                $endpoints['regions'][$region] = $endpoint;
            }
        }

        foreach (array_keys(Partitions::getPrefixes()) as $partition) {
            $region = $partition . '-global';
            $endpoint = $this->resolveRegion($rules, $metadata, $region);
            if (null !== $endpoint && !str_contains($endpoint['endpoint'], '%region%') && !self::isSame($endpoint, $endpoints['default'], $region)) {
                $endpoints['regions'][$region] = $endpoint;
            }
        }
        ksort($endpoints['regions']);

        foreach (self::GLOBAL_FIPS_PARTITIONS as $partition) {
            $region = $partition . '-global';
            $endpoint = $this->resolveRegion($rules, $metadata, $region, true);
            if (null !== $endpoint && !str_contains($endpoint['endpoint'], '%region%')) {
                $endpoints['regions']['fips-' . $region] = $endpoints['regions'][$region . '-fips'] = $endpoint;
            }
        }

        return $endpoints;
    }

    /**
     * Resolves the prefix of the regional FIPS endpoints.
     *
     * @param array<string, mixed> $metadata
     *
     * @return FipsServiceCodes|null null when FIPS endpoints are not regional
     */
    private function resolveFipsServiceCodes(EndpointRuleSet $rules, array $metadata): ?array
    {
        $default = $this->resolveFipsServiceCode($rules, $metadata, 'us-any-1');
        if (null === $default) {
            return null;
        }

        $codes = ['regions' => [], 'prefixes' => [], 'default' => $default];
        foreach (array_filter(Partitions::getPrefixes()) as $prefix) {
            $code = $this->resolveFipsServiceCode($rules, $metadata, $prefix . 'any-1');
            if (null !== $code && $code !== $default) {
                $codes['prefixes'][$prefix] = $code;
            }
        }
        foreach ($rules->getSpecificRegions() as $region) {
            $generic = $default;
            foreach ($codes['prefixes'] as $prefix => $code) {
                if (str_starts_with($region, $prefix)) {
                    $generic = $code;
                }
            }
            $code = $this->resolveFipsServiceCode($rules, $metadata, $region);
            if (null !== $code && $code !== $generic) {
                $codes['regions'][$region] = $code;
            }
        }
        ksort($codes['regions']);

        return $codes;
    }

    /**
     * @param array<string, mixed> $metadata
     */
    private function resolveFipsServiceCode(EndpointRuleSet $rules, array $metadata, string $region): ?string
    {
        $endpoint = $this->resolveRegion($rules, $metadata, $region, true);
        $pattern = '#^https://([^%]+)\.%region%\.' . preg_quote(Partitions::resolve($region)['dnsSuffix'], '#') . '$#';

        return null !== $endpoint && null === $endpoint['signRegion'] && preg_match($pattern, $endpoint['endpoint'], $matches) ? $matches[1] : null;
    }

    /**
     * @param array<string, mixed> $metadata
     *
     * @return Endpoint|null
     */
    private function resolveRegion(EndpointRuleSet $rules, array $metadata, string $region, bool $fips = false): ?array
    {
        $endpoint = $rules->resolve(['Region' => $region, 'UseFIPS' => $fips]);
        if (null === $endpoint) {
            return null;
        }

        $signRegion = $endpoint['signRegion'];
        if (null === $signRegion && str_ends_with($region, '-global')) {
            $signRegion = Partitions::resolve($region)['implicitGlobalRegion'];
        }

        return [
            'endpoint' => (string) preg_replace('/(?<![\w-])' . preg_quote($region, '/') . '(?![\w-])/', '%region%', $endpoint['url']),
            'signRegion' => $region === $signRegion ? null : $signRegion,
            'signService' => $endpoint['signService'] ?? $metadata['signingName'],
            'signVersions' => ['s3' === $metadata['signatureVersion'] ? 's3v4' : $metadata['signatureVersion']],
        ];
    }

    /**
     * @param Endpoints $endpoints
     *
     * @return Endpoint|null
     */
    private static function getGenericEndpoint(array $endpoints, string $region): ?array
    {
        foreach ($endpoints['prefixes'] as $prefix => $endpoint) {
            if (str_starts_with($region, $prefix)) {
                return $endpoint;
            }
        }

        return $endpoints['default'];
    }

    /**
     * @param Endpoint|null $a
     * @param Endpoint|null $b
     */
    private static function isSame(?array $a, ?array $b, string $region): bool
    {
        $normalize = static fn (?array $endpoint): ?array => null === $endpoint ? null : [
            'endpoint' => strtr($endpoint['endpoint'], [
                '%region%' => $region,
                '%dnsSuffix%' => Partitions::resolve($region)['dnsSuffix'],
            ]),
            'signRegion' => $endpoint['signRegion'] ?? $region,
        ] + $endpoint;

        return $normalize($a) === $normalize($b);
    }
}
