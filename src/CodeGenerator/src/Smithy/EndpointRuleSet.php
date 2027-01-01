<?php

declare(strict_types=1);

namespace AsyncAws\CodeGenerator\Smithy;

/**
 * Evaluates the endpoint rules of a Smithy model. Only the functions needed to resolve a region are implemented.
 *
 * @see https://smithy.io/2.0/additional-specs/rules-engine/specification.html
 *
 * @internal
 */
final class EndpointRuleSet
{
    /**
     * @var array<string, mixed>
     */
    private $ruleSet;

    /**
     * @param array<string, mixed> $ruleSet
     */
    public function __construct(array $ruleSet)
    {
        $this->ruleSet = $ruleSet;
    }

    /**
     * @param array<string, mixed> $parameters
     *
     * @return array{url: string, signRegion: string|null, signService: string|null}|null null when the rules reject the parameters
     */
    public function resolve(array $parameters): ?array
    {
        foreach ($this->ruleSet['parameters'] as $name => $definition) {
            $parameters[$name] ??= $definition['default'] ?? null;
        }

        $endpoint = $this->evaluateRules($this->ruleSet['rules'], $parameters);
        if (null === $endpoint) {
            return null;
        }

        $signature = [];
        foreach ($endpoint['properties']['authSchemes'] ?? [] as $authScheme) {
            if ('sigv4' === $authScheme['name']) {
                $signature = $authScheme;

                break;
            }
        }

        return [
            'url' => $endpoint['url'],
            'signRegion' => $signature['signingRegion'] ?? null,
            'signService' => $signature['signingName'] ?? null,
        ];
    }

    /**
     * Returns the regions having a dedicated rule.
     *
     * @return string[]
     */
    public function getSpecificRegions(): array
    {
        $regions = [];
        $visit = static function (array $node) use (&$visit, &$regions): void {
            if ('stringEquals' === ($node['fn'] ?? null) && \in_array(['ref' => 'Region'], $node['argv'], true)) {
                array_push($regions, ...array_filter($node['argv'], 'is_string'));
            }
            foreach ($node as $child) {
                if (\is_array($child)) {
                    $visit($child);
                }
            }
        };
        $visit($this->ruleSet['rules']);

        return array_values(array_unique($regions));
    }

    /**
     * @param list<array<string, mixed>> $rules
     * @param array<string, mixed>       $scope
     *
     * @return array<string, mixed>|null
     */
    private function evaluateRules(array $rules, array $scope): ?array
    {
        foreach ($rules as $rule) {
            $ruleScope = $scope;
            foreach ($rule['conditions'] as $condition) {
                $value = $this->callFunction($condition, $ruleScope);
                if (null === $value || false === $value) {
                    continue 2;
                }
                if (isset($condition['assign'])) {
                    $ruleScope[$condition['assign']] = $value;
                }
            }

            switch ($rule['type']) {
                case 'endpoint':
                    return $this->evaluate($rule['endpoint'], $ruleScope);
                case 'tree':
                    return $this->evaluateRules($rule['rules'], $ruleScope);
                case 'error':
                    return null;
                default:
                    throw new \RuntimeException(\sprintf('The type of endpoint rule "%s" is not supported.', $rule['type']));
            }
        }

        return null;
    }

    /**
     * @param mixed                $expression
     * @param array<string, mixed> $scope
     *
     * @return mixed
     */
    private function evaluate($expression, array $scope)
    {
        if (\is_string($expression)) {
            return preg_replace_callback('/\{([^{}#]+)(?:#([^{}]+))?\}/', function (array $matches) use ($scope): string {
                $value = $scope[$matches[1]] ?? null;

                return (string) (isset($matches[2]) ? $this->getAttribute($value, $matches[2]) : $value);
            }, $expression);
        }
        if (!\is_array($expression)) {
            return $expression;
        }
        if (isset($expression['ref'])) {
            return $scope[$expression['ref']] ?? null;
        }
        if (isset($expression['fn'])) {
            return $this->callFunction($expression, $scope);
        }

        return array_map(fn ($value) => $this->evaluate($value, $scope), $expression);
    }

    /**
     * @param array<string, mixed> $call
     * @param array<string, mixed> $scope
     *
     * @return mixed
     */
    private function callFunction(array $call, array $scope)
    {
        $arguments = array_map(fn ($argument) => $this->evaluate($argument, $scope), $call['argv']);
        switch ($call['fn']) {
            case 'isSet':
                return null !== $arguments[0];
            case 'not':
                return !$arguments[0];
            case 'booleanEquals':
            case 'stringEquals':
                return $arguments[0] === $arguments[1];
            case 'getAttr':
                return $this->getAttribute($arguments[0], $arguments[1]);
            case 'aws.partition':
                return Partitions::resolve($arguments[0]);
            case 'isValidHostLabel':
                return 1 === preg_match($arguments[1] ? '/^[a-z\d][a-z\d-]{0,62}(?:\.[a-z\d][a-z\d-]{0,62})*$/Di' : '/^[a-z\d][a-z\d-]{0,62}$/Di', $arguments[0]);
            default:
                throw new \RuntimeException(\sprintf('The function "%s" of endpoint rules is not supported.', $call['fn']));
        }
    }

    /**
     * @param mixed $value
     *
     * @return mixed
     */
    private function getAttribute($value, string $path)
    {
        foreach (preg_split('/[.\[\]]+/', $path, -1, \PREG_SPLIT_NO_EMPTY) ?: [] as $key) {
            $value = \is_array($value) ? $value[$key] ?? null : null;
        }

        return $value;
    }
}
