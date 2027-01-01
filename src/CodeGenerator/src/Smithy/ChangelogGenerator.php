<?php

declare(strict_types=1);

namespace AsyncAws\CodeGenerator\Smithy;

/**
 * Describes the differences between two versions of a model, for the generated operations.
 *
 * @phpstan-type Shape array<string, mixed>
 *
 * @internal
 */
final class ChangelogGenerator
{
    private const MAX_LINES = 8;
    private const MAX_NAMES = 4;
    private const MAX_PLACES = 3;

    /**
     * @param array<string, mixed>                      $oldModel
     * @param array<string, mixed>                      $newModel
     * @param string[]                                  $methods  operations and waiters generated for the service
     * @param array<string, list<array<string, mixed>>> $patches
     *
     * @return array<'### Added'|'### BC-BREAK'|'### Removed', non-empty-list<string>> lines by section
     */
    public function generate(array $oldModel, array $newModel, array $methods, array $patches = []): array
    {
        $old = (new ModelConverter())->convert($oldModel, $patches);
        $new = (new ModelConverter())->convert($newModel, $patches);
        [$oldOperations, $oldShapes] = self::getGeneratedDefinitions($old, $methods);
        [$newOperations, $newShapes] = self::getGeneratedDefinitions($new, $methods);

        $lines = array_merge(
            self::describeOperations($oldOperations, $newOperations),
            self::describeShapes($oldShapes, $newShapes, $old['source']['shapes'], $new['source']['shapes'], self::getReachableShapes(array_column($newOperations, 'input'), $new['source']['shapes'])),
            self::describeErrors($oldOperations, $newOperations)
        );

        $resolver = new EndpointResolver();
        if ($resolver->resolve($old['endpoint-rules'], $old['source']['metadata']) !== $resolver->resolve($new['endpoint-rules'], $new['source']['metadata'])) {
            $lines[] = 'Updated endpoints';
        }

        $sections = [];
        foreach ($lines as $line) {
            $section = match (true) {
                str_starts_with($line, 'Removed ') => '### Removed',
                str_starts_with($line, 'Changed type of '), str_starts_with($line, 'Added required '), str_ends_with($line, ' required') => '### BC-BREAK',
                default => '### Added',
            };
            $sections[$section][] = $line;
        }

        return array_map(self::limitLines(...), $sections);
    }

    /**
     * @param non-empty-list<string> $lines
     *
     * @return non-empty-list<string>
     */
    private static function limitLines(array $lines): array
    {
        if (\count($lines) > self::MAX_LINES) {
            $hidden = \count($lines) - self::MAX_LINES + 1;
            $lines = \array_slice($lines, 0, self::MAX_LINES - 1);
            $lines[] = \sprintf('%d other changes', $hidden);
        }

        return $lines;
    }

    /**
     * @param array<string, mixed> $definitions
     * @param string[]             $methods
     *
     * @return array{array<string, array<string, mixed>>, array<string, Shape>}
     */
    private static function getGeneratedDefinitions(array $definitions, array $methods): array
    {
        foreach ($definitions['waiter']['waiters'] as $name => $waiter) {
            if (\in_array($name, $methods, true)) {
                $methods[] = $waiter['operation'];
            }
        }
        $operations = array_intersect_key($definitions['source']['operations'], array_flip($methods));

        $references = [];
        foreach ($operations as $operation) {
            $references = [...$references, $operation['input'] ?? null, $operation['output'] ?? null, ...$operation['errors'] ?? []];
        }

        return [$operations, self::getReachableShapes($references, $definitions['source']['shapes'])];
    }

    /**
     * @param array<array{shape: string}|null> $references
     * @param array<string, Shape>             $allShapes
     *
     * @return array<string, Shape>
     */
    private static function getReachableShapes(array $references, array $allShapes): array
    {
        $queue = array_map(static fn (?array $reference): ?string => $reference['shape'] ?? null, $references);
        $shapes = [];
        while ([] !== $queue) {
            $name = array_pop($queue);
            if (null === $name || isset($shapes[$name])) {
                continue;
            }
            $shape = $shapes[$name] = $allShapes[$name];
            foreach ([...array_values($shape['members'] ?? []), $shape['member'] ?? null, $shape['key'] ?? null, $shape['value'] ?? null] as $reference) {
                $queue[] = $reference['shape'] ?? null;
            }
        }
        ksort($shapes);

        return $shapes;
    }

    /**
     * @param array<string, array<string, mixed>> $old
     * @param array<string, array<string, mixed>> $new
     *
     * @return string[]
     */
    private static function describeOperations(array $old, array $new): array
    {
        $lines = [];
        $deprecated = array_keys(array_filter($new, static fn (array $operation, string $name): bool => isset($operation['deprecated'], $old[$name]) && !isset($old[$name]['deprecated']), \ARRAY_FILTER_USE_BOTH));
        if ([] !== $deprecated) {
            $lines[] = \sprintf('Deprecated operation %s', self::enumerate($deprecated, self::MAX_NAMES));
        }

        return $lines;
    }

    /**
     * @param array<string, Shape> $old
     * @param array<string, Shape> $new
     * @param array<string, Shape> $allOld
     * @param array<string, Shape> $allNew
     * @param array<string, Shape> $inputs shapes provided by the user
     *
     * @return string[]
     */
    private static function describeShapes(array $old, array $new, array $allOld, array $allNew, array $inputs): array
    {
        $added = $addedRequired = $removed = $enumAdded = $enumRemoved = [];
        $required = $alwaysReturned = $optional = $retyped = $deprecated = $errors = [];
        // new and removed shapes are already described by the member using them
        foreach (array_intersect_key($new, $old) as $name => $newShape) {
            $oldShape = $old[$name];
            foreach (array_diff($newShape['enum'] ?? [], $oldShape['enum'] ?? []) as $value) {
                $enumAdded[$value][] = $name;
            }
            foreach (array_diff($oldShape['enum'] ?? [], $newShape['enum'] ?? []) as $value) {
                $enumRemoved[$value][] = $name;
            }

            $isClientError = $newShape['error']['senderFault'] ?? true;
            if ($isClientError !== ($oldShape['error']['senderFault'] ?? true)) {
                $errors[$isClientError ? 'ClientException' : 'ServerException'][] = $name;
            }

            $oldMembers = $oldShape['members'] ?? [];
            foreach (array_keys(array_diff_key($oldMembers, $newShape['members'] ?? [])) as $member) {
                $removed[$member][] = $name;
            }
            foreach ($newShape['members'] ?? [] as $member => $definition) {
                $isProvided = isset($inputs[$name]) && !($definition['idempotencyToken'] ?? false);
                $isRequired = \in_array($member, $newShape['required'] ?? [], true);
                if (!isset($oldMembers[$member])) {
                    if ($isRequired && $isProvided) {
                        $addedRequired[$member][] = $name;
                    } else {
                        $added[$member][] = $name;
                    }

                    continue;
                }

                $path = $name . '.' . $member;
                if ($isRequired !== \in_array($member, $oldShape['required'] ?? [], true)) {
                    if (!$isRequired) {
                        $optional[] = $path;
                    } elseif ($isProvided) {
                        $required[] = $path;
                    } else {
                        $alwaysReturned[] = $path;
                    }
                }
                if (isset($definition['deprecated']) && !isset($oldMembers[$member]['deprecated'])) {
                    $deprecated[] = $path;
                }
                if (self::getTypeName($allOld, $oldMembers[$member]['shape']) !== self::getTypeName($allNew, $definition['shape'])) {
                    $retyped[] = $path;
                }
            }
        }

        $lines = array_merge(
            self::describeGroups('Added required %s to %s', $addedRequired),
            self::describeGroups('Added %s to %s', $added),
            self::describeGroups('Removed %s from %s', $removed),
            self::describeGroups('Added %s to enum %s', $enumAdded),
            self::describeGroups('Removed %s from enum %s', $enumRemoved)
        );
        foreach (['Changed type of %s' => $retyped, 'Made %s required' => $required, 'Made %s always present' => $alwaysReturned, 'Made %s optional' => $optional, 'Deprecated %s' => $deprecated] as $format => $paths) {
            if ([] !== $paths) {
                $lines[] = \sprintf($format, self::enumerate($paths, self::MAX_PLACES));
            }
        }

        foreach ($errors as $parent => $names) {
            $lines[] = \sprintf('Changed parent class of %s to `%s`', self::enumerate($names, self::MAX_PLACES), $parent);
        }

        return $lines;
    }

    /**
     * @param array<string, array<string, mixed>> $old
     * @param array<string, array<string, mixed>> $new
     *
     * @return string[]
     */
    private static function describeErrors(array $old, array $new): array
    {
        $added = $removed = [];
        foreach (array_intersect_key($new, $old) as $name => $operation) {
            $oldErrors = array_column($old[$name]['errors'] ?? [], 'shape');
            $newErrors = array_column($operation['errors'] ?? [], 'shape');
            foreach (array_diff($newErrors, $oldErrors) as $error) {
                $added[$error][] = $name;
            }
            foreach (array_diff($oldErrors, $newErrors) as $error) {
                $removed[$error][] = $name;
            }
        }

        return array_merge(
            self::describeGroups('Added exception %s to %s', $added),
            self::describeGroups('Removed exception %s from %s', $removed)
        );
    }

    /**
     * Gives a single line to the names changed at the same places.
     *
     * @param array<array-key, string[]> $places places indexed by name
     *
     * @return string[]
     */
    private static function describeGroups(string $format, array $places): array
    {
        $groups = [];
        foreach ($places as $name => $names) {
            $groups[implode(',', $names)][] = (string) $name;
        }

        $lines = [];
        foreach ($groups as $key => $names) {
            $lines[] = \sprintf($format, self::enumerate($names, self::MAX_NAMES), self::enumerate(explode(',', $key), self::MAX_PLACES));
        }

        return $lines;
    }

    /**
     * Returns the type used in the generated code, where scalar shapes have no class.
     *
     * @param array<string, Shape> $shapes
     */
    private static function getTypeName(array $shapes, string $name): string
    {
        $shape = $shapes[$name];
        switch ($shape['type']) {
            case 'structure':
                return $name;
            case 'list':
                // lists may contain themselves
                $item = $shape['member']['shape'];

                return 'list<' . ('structure' === $shapes[$item]['type'] ? $item : self::getScalarName($shapes[$item]['type'])) . '>';
            case 'map':
                return 'map';
            default:
                return self::getScalarName($shape['type']);
        }
    }

    private static function getScalarName(string $type): string
    {
        return ['long' => 'integer', 'double' => 'float'][$type] ?? $type;
    }

    /**
     * @param string[] $names
     */
    private static function enumerate(array $names, int $max): string
    {
        $hidden = \count($names) - $max;
        $names = array_map(static fn (string $name): string => '`' . $name . '`', \array_slice($names, 0, $max));
        if ($hidden > 0) {
            return implode(', ', $names) . \sprintf(' and %d more', $hidden);
        }
        $last = array_pop($names);

        return [] === $names ? $last : implode(', ', $names) . ' and ' . $last;
    }
}
