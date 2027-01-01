<?php

declare(strict_types=1);

namespace AsyncAws\CodeGenerator\Smithy;

use AsyncAws\Core\AbstractApi;

/**
 * Groups of AWS regions sharing the same domain name.
 *
 * AWS only publishes them in its SDKs. Keep them in sync with {@see AbstractApi}.
 *
 * @internal
 */
final class Partitions
{
    private const DEFAULT = 'aws';

    /**
     * The default partition has no dedicated prefix.
     */
    private const DEFAULT_PATTERN = '/^(?:us|eu|ap|sa|ca|me|af|il|mx)-[a-z]+-\d+$/';

    private const PARTITIONS = [
        'aws' => ['prefix' => '', 'dnsSuffix' => 'amazonaws.com', 'dualStackDnsSuffix' => 'api.aws', 'implicitGlobalRegion' => 'us-east-1'],
        'aws-cn' => ['prefix' => 'cn-', 'dnsSuffix' => 'amazonaws.com.cn', 'dualStackDnsSuffix' => 'api.amazonwebservices.com.cn', 'implicitGlobalRegion' => 'cn-northwest-1'],
        'aws-eusc' => ['prefix' => 'eusc-', 'dnsSuffix' => 'amazonaws.eu', 'dualStackDnsSuffix' => 'api.amazonwebservices.eu', 'implicitGlobalRegion' => 'eusc-de-east-1'],
        'aws-iso' => ['prefix' => 'us-iso-', 'dnsSuffix' => 'c2s.ic.gov', 'dualStackDnsSuffix' => 'api.aws.ic.gov', 'implicitGlobalRegion' => 'us-iso-east-1'],
        'aws-iso-b' => ['prefix' => 'us-isob-', 'dnsSuffix' => 'sc2s.sgov.gov', 'dualStackDnsSuffix' => 'api.aws.scloud', 'implicitGlobalRegion' => 'us-isob-east-1'],
        'aws-iso-e' => ['prefix' => 'eu-isoe-', 'dnsSuffix' => 'cloud.adc-e.uk', 'dualStackDnsSuffix' => 'api.cloud-aws.adc-e.uk', 'implicitGlobalRegion' => 'eu-isoe-west-1'],
        'aws-iso-f' => ['prefix' => 'us-isof-', 'dnsSuffix' => 'csp.hci.ic.gov', 'dualStackDnsSuffix' => 'api.aws.hci.ic.gov', 'implicitGlobalRegion' => 'us-isof-south-1'],
        'aws-us-gov' => ['prefix' => 'us-gov-', 'dnsSuffix' => 'amazonaws.com', 'dualStackDnsSuffix' => 'api.aws', 'implicitGlobalRegion' => 'us-gov-west-1'],
    ];

    /**
     * @return array<string, string> prefix of the regions, indexed by partition
     */
    public static function getPrefixes(): array
    {
        return array_map(static fn (array $partition): string => $partition['prefix'], self::PARTITIONS);
    }

    /**
     * Implements the function `aws.partition` of the endpoint rules.
     *
     * @return array{name: string, dnsSuffix: string, dualStackDnsSuffix: string, implicitGlobalRegion: string, supportsFIPS: bool, supportsDualStack: bool}
     */
    public static function resolve(string $region): array
    {
        $name = self::findName($region) ?? self::DEFAULT;
        $partition = self::PARTITIONS[$name];
        unset($partition['prefix']);

        return ['name' => $name] + $partition + ['supportsFIPS' => true, 'supportsDualStack' => true];
    }

    /**
     * @param string[] $regions
     */
    public static function assertKnown(array $regions): void
    {
        $unknown = array_filter($regions, static fn (string $region): bool => null === self::findName($region));
        if ([] !== $unknown) {
            throw new \RuntimeException(\sprintf('The partition of the region(s) "%s" is unknown. Add it to "%s" and "%s".', implode('", "', $unknown), self::class, AbstractApi::class));
        }
    }

    private static function findName(string $region): ?string
    {
        foreach (self::PARTITIONS as $name => $partition) {
            if ($region === $name . '-global' || ('' !== $partition['prefix'] && str_starts_with($region, $partition['prefix']))) {
                return $name;
            }
        }

        return preg_match(self::DEFAULT_PATTERN, $region) ? self::DEFAULT : null;
    }
}
