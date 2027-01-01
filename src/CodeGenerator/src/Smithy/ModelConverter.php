<?php

declare(strict_types=1);

namespace AsyncAws\CodeGenerator\Smithy;

use Swaggest\JsonDiff\JsonPatch;

/**
 * Converts a Smithy model into the arrays expected by the ServiceDefinition.
 *
 * @see https://github.com/aws/api-models-aws
 * @see https://smithy.io/2.0/spec/json-ast.html
 *
 * @internal
 */
final class ModelConverter
{
    private const PRELUDE = 'smithy.api#';
    private const UNIT = 'smithy.api#Unit';

    /**
     * Supported protocols, by order of preference.
     */
    private const PROTOCOLS = [
        'aws.protocols#awsJson1_0' => 'json',
        'aws.protocols#awsJson1_1' => 'json',
        'aws.protocols#restJson1' => 'rest-json',
        'aws.protocols#restXml' => 'rest-xml',
        'aws.protocols#awsQuery' => 'query',
        'aws.protocols#ec2Query' => 'ec2',
    ];

    private const XML_PROTOCOLS = ['rest-xml', 'query', 'ec2'];

    private const TIMESTAMP_FORMATS = [
        'date-time' => 'iso8601',
        'http-date' => 'rfc822',
        'epoch-seconds' => 'unixTimestamp',
    ];

    private const WAITER_MATCHERS = [
        'stringEquals' => 'path',
        'booleanEquals' => 'path',
    ];

    /**
     * Traits that bind a member to something else than the body.
     */
    private const LOCATION_TRAITS = ['httpHeader', 'httpQuery', 'httpQueryParams', 'httpLabel', 'httpPrefixHeaders', 'httpResponseCode'];

    /**
     * @var array<string, array<string, mixed>>
     */
    private $model = [];

    /**
     * @var string
     */
    private $serviceId = '';

    /**
     * @var string
     */
    private $protocol = '';

    /**
     * @var bool
     */
    private $hasErrorDetails = true;

    /**
     * @var string|null
     */
    private $xmlNamespace;

    /**
     * @var array<string, array<string, mixed>>
     */
    private $shapes = [];

    /**
     * @var array<string, array{base?: string, refs?: array<string, string>}>
     */
    private $shapesDocumentation = [];

    /**
     * @param array<string, mixed>                      $model
     * @param array<string, list<array<string, mixed>>> $patches JSON patches by type of definition
     *
     * @return array{
     *     source: array{metadata: array<string, mixed>, operations: array<string, mixed>, shapes: array<string, mixed>},
     *     documentation: array{operations: array<string, string|null>, shapes: array<string, mixed>},
     *     pagination: array{pagination: array<string, mixed>},
     *     waiter: array{waiters: array<string, mixed>},
     *     example: array{examples: array<string, mixed>},
     *     endpoint-rules: array<string, mixed>,
     * }
     */
    public function convert(array $model, array $patches = []): array
    {
        if (!str_starts_with((string) ($model['smithy'] ?? ''), '2.')) {
            throw new \InvalidArgumentException('The model is not a Smithy 2.x model.');
        }

        $this->model = $model['shapes'];
        $this->shapes = [];
        $this->shapesDocumentation = [];
        $this->serviceId = $this->findServiceId();
        $serviceTraits = $this->model[$this->serviceId]['traits'] ?? [];
        $this->protocol = $this->findProtocol($serviceTraits);
        if (empty($serviceTraits['smithy.rules#endpointRuleSet'])) {
            throw new \InvalidArgumentException(\sprintf('The model of the service "%s" has no endpoint rules (trait "smithy.rules#endpointRuleSet").', $this->serviceId));
        }
        // JSON RPC errors only have a name: with a status, waiters would match unrelated errors
        $this->hasErrorDetails = 'json' !== $this->protocol || isset($serviceTraits['smithy.protocols#rpcv2Cbor']);
        $this->xmlNamespace = $serviceTraits[self::PRELUDE . 'xmlNamespace']['uri'] ?? null;

        $names = $operations = $operationsDocumentation = $pagination = $waiters = $examples = [];
        foreach ($this->model as $id => $shape) {
            $name = self::shortName($id);
            if (\in_array($shape['type'], ['service', 'resource'], true)) {
                continue;
            }
            $kind = 'operation' === $shape['type'] ? 'operation' : 'shape';
            if (isset($names[$kind][$name])) {
                throw new \InvalidArgumentException(\sprintf('The model contains several shapes named "%s".', $name));
            }
            $names[$kind][$name] = true;
            if ('operation' !== $shape['type']) {
                $this->shapes[$name] = $this->convertShape($name, $shape);
                $this->documentShape($name, $shape);

                continue;
            }

            $traits = $shape['traits'] ?? [];
            $operations[$name] = $this->convertOperation($id, $shape);
            $operationsDocumentation[$name] = self::normalizeDocumentation($traits[self::PRELUDE . 'documentation'] ?? null);
            if (isset($traits[self::PRELUDE . 'paginated'])) {
                $pagination[$name] = self::convertPagination($traits[self::PRELUDE . 'paginated'] + ($serviceTraits[self::PRELUDE . 'paginated'] ?? []));
            }
            foreach ($traits['smithy.waiters#waitable'] ?? [] as $waiterName => $waiter) {
                $waiters[$waiterName] = self::convertWaiter($name, $waiter);
            }
            foreach ($traits[self::PRELUDE . 'examples'] ?? [] as $example) {
                $examples[$name][] = array_intersect_key($example, ['input' => true, 'output' => true, 'title' => true]);
            }
        }

        ksort($operations);
        $this->moveFlattenedToShapes();

        $definitions = [
            'source' => [
                'metadata' => $this->convertMetadata($serviceTraits),
                'operations' => $operations,
                'shapes' => $this->shapes,
            ],
            'documentation' => [
                'operations' => $operationsDocumentation,
                'shapes' => $this->shapesDocumentation,
            ],
            'pagination' => ['pagination' => $pagination],
            'waiter' => ['waiters' => $waiters],
            'example' => ['examples' => $examples],
            'endpoint-rules' => $serviceTraits['smithy.rules#endpointRuleSet'],
        ];
        foreach ($patches as $type => $patch) {
            if (!isset($definitions[$type])) {
                throw new \InvalidArgumentException(\sprintf('Unknown type of patch "%s" for the service "%s".', $type, $this->serviceId));
            }
            $definitions[$type] = self::applyPatch($definitions[$type], $patch);
        }

        return $definitions;
    }

    /**
     * @param array<string, mixed>       $definition
     * @param list<array<string, mixed>> $patch
     *
     * @return array<string, mixed>
     */
    private static function applyPatch(array $definition, array $patch): array
    {
        // patches can not add a key to an empty array
        $content = array_map(static fn ($value) => [] === $value ? new \stdClass() : $value, $definition);
        $content = json_decode(json_encode($content), false);
        JsonPatch::import($patch)->apply($content);

        return json_decode(json_encode($content), true);
    }

    private function findServiceId(): string
    {
        $serviceIds = array_keys(array_filter($this->model, static fn (array $shape): bool => 'service' === $shape['type']));
        if (1 !== \count($serviceIds)) {
            throw new \InvalidArgumentException(\sprintf('The model should contain one service, %d found.', \count($serviceIds)));
        }

        return $serviceIds[0];
    }

    /**
     * @param array<string, mixed> $serviceTraits
     */
    private function findProtocol(array $serviceTraits): string
    {
        foreach (self::PROTOCOLS as $trait => $protocol) {
            if (isset($serviceTraits[$trait])) {
                return $protocol;
            }
        }

        throw new \InvalidArgumentException(\sprintf('None of the protocols of the service "%s" is supported.', $this->serviceId));
    }

    /**
     * @param array<string, mixed> $traits
     *
     * @return array<string, mixed>
     */
    private function convertMetadata(array $traits): array
    {
        $service = $traits['aws.api#service'];
        $endpointPrefix = $service['endpointPrefix'] ?? $service['arnNamespace'] ?? strtolower(self::shortName($this->serviceId));

        return [
            'apiVersion' => $this->model[$this->serviceId]['version'],
            'endpointPrefix' => $endpointPrefix,
            'jsonVersion' => isset($traits['aws.protocols#awsJson1_0']) ? '1.0' : '1.1',
            'protocol' => $this->protocol,
            'serviceId' => $service['sdkId'],
            // the S3 variant is not described in the model
            'signatureVersion' => 'S3' === $service['sdkId'] ? 's3' : 'v4',
            'signingName' => $traits['aws.auth#sigv4']['name'] ?? $endpointPrefix,
            'targetPrefix' => self::shortName($this->serviceId),
        ];
    }

    /**
     * @param array<string, mixed> $operation
     *
     * @return array<string, mixed>
     */
    private function convertOperation(string $id, array $operation): array
    {
        $name = self::shortName($id);
        $traits = $operation['traits'] ?? [];
        $service = $this->model[$this->serviceId];

        $data = ['name' => $name, 'http' => ['method' => 'POST', 'requestUri' => '/']];
        if (\in_array($this->protocol, ['rest-json', 'rest-xml'], true)) {
            $http = $traits[self::PRELUDE . 'http'];
            $data['http'] = [
                'method' => $http['method'],
                // servers ignore `x-id`
                'requestUri' => preg_replace(['/\?x-id=\w+$/', '/\?x-id=\w+&/', '/&x-id=\w+/'], ['', '?', ''], $http['uri']),
            ];
        }

        $input = $operation['input']['target'] ?? self::UNIT;
        if (self::UNIT !== $input) {
            $data['input'] = ['shape' => self::shortName($input)];
            if ('rest-xml' === $this->protocol && null !== $this->xmlNamespace && $this->hasXmlBody($this->model[$input])) {
                $data['input']['locationName'] = $this->model[$input]['traits'][self::PRELUDE . 'xmlName'] ?? self::shortName($input);
                $data['input']['xmlNamespace'] = ['uri' => $this->xmlNamespace];
            }
        }

        $output = $operation['output']['target'] ?? self::UNIT;
        if (self::UNIT !== $output) {
            $data['output'] = ['shape' => self::shortName($output)];
            if ('query' === $this->protocol) {
                $data['output']['resultWrapper'] = $name . 'Result';
            }
        }

        foreach (array_merge($operation['errors'] ?? [], $service['errors'] ?? []) as $error) {
            $data['errors'][] = ['shape' => self::shortName($error['target'])];
        }

        if (isset($traits[self::PRELUDE . 'deprecated'])) {
            $data['deprecated'] = true;
        }
        if (isset($traits[self::PRELUDE . 'endpoint'])) {
            $data['endpoint'] = ['hostPrefix' => $traits[self::PRELUDE . 'endpoint']['hostPrefix']];
        }
        if (isset($traits['aws.api#clientDiscoveredEndpoint'])) {
            $data['endpointdiscovery'] = $traits['aws.api#clientDiscoveredEndpoint']['required'] ? ['required' => true] : [];
        }
        if ($id === ($service['traits']['aws.api#clientEndpointDiscovery']['operation'] ?? null)) {
            $data['endpointoperation'] = true;
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $shape
     */
    private function hasXmlBody(array $shape): bool
    {
        $hasBody = false;
        foreach ($shape['members'] ?? [] as $member) {
            $traits = $member['traits'] ?? [];
            if (isset($traits[self::PRELUDE . 'httpPayload'])) {
                return false;
            }
            foreach (self::LOCATION_TRAITS as $trait) {
                if (isset($traits[self::PRELUDE . $trait])) {
                    continue 2;
                }
            }
            $hasBody = true;
        }

        return $hasBody;
    }

    /**
     * @param array<string, mixed> $shape
     *
     * @return array<string, mixed>
     */
    private function convertShape(string $name, array $shape): array
    {
        $traits = $shape['traits'] ?? [];
        switch ($shape['type']) {
            case 'structure':
            case 'union':
                return $this->convertStructure($name, $shape);
            case 'document':
                return ['type' => 'structure', 'members' => [], 'document' => true];
            case 'list':
            case 'set':
                $data = ['type' => 'list', 'member' => $this->convertMember($name, 'member', $shape['member'])];

                break;
            case 'map':
                $data = [
                    'type' => 'map',
                    'key' => $this->convertMember($name, 'key', $shape['key']),
                    'value' => $this->convertMember($name, 'value', $shape['value']),
                ];

                break;
            case 'enum':
                $data = ['type' => 'string', 'enum' => []];
                foreach ($shape['members'] as $memberName => $member) {
                    $data['enum'][] = $member['traits'][self::PRELUDE . 'enumValue'] ?? $memberName;
                }

                break;
            case 'intEnum':
                $data = ['type' => 'integer'];

                break;
            default:
                $data = ['type' => $shape['type']];
                if (isset($traits[self::PRELUDE . 'enum'])) {
                    $data['enum'] = array_column($traits[self::PRELUDE . 'enum'], 'value');
                }
        }

        if (isset($traits[self::PRELUDE . 'xmlFlattened'])) {
            $data['flattened'] = true;
        }
        if (isset($traits[self::PRELUDE . 'timestampFormat'])) {
            $data['timestampFormat'] = self::TIMESTAMP_FORMATS[$traits[self::PRELUDE . 'timestampFormat']];
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $shape
     *
     * @return array<string, mixed>
     */
    private function convertStructure(string $name, array $shape): array
    {
        $traits = $shape['traits'] ?? [];
        $isException = isset($traits[self::PRELUDE . 'error']);

        $data = ['type' => 'structure', 'required' => [], 'members' => []];
        foreach ($shape['members'] ?? [] as $memberName => $member) {
            if ($isException && 'logref' === strtolower($memberName)) {
                // internal to AWS
                continue;
            }

            $data['members'][$memberName] = $this->convertMember($name, $memberName, $member);
            if (isset($member['traits'][self::PRELUDE . 'required'])) {
                $data['required'][] = $memberName;
            }
            if (isset($member['traits'][self::PRELUDE . 'httpPayload'])) {
                $data['payload'] = $memberName;
            }
        }

        if ('union' === $shape['type']) {
            $data['union'] = true;
        }
        if (isset($traits[self::PRELUDE . 'xmlNamespace'])) {
            $data['xmlNamespace'] = $traits[self::PRELUDE . 'xmlNamespace'];
        }
        if ($isException) {
            $data['exception'] = true;
            if ($this->hasErrorDetails && (isset($traits[self::PRELUDE . 'httpError']) || isset($traits['aws.protocols#awsQueryError']))) {
                $data['error'] = self::convertError($traits);
            }
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $traits
     *
     * @return array<string, mixed>
     */
    private static function convertError(array $traits): array
    {
        $error = ['senderFault' => 'client' === $traits[self::PRELUDE . 'error']];
        if (isset($traits[self::PRELUDE . 'httpError'])) {
            $error['httpStatusCode'] = $traits[self::PRELUDE . 'httpError'];
        }
        if (isset($traits['aws.protocols#awsQueryError'])) {
            $error['code'] = $traits['aws.protocols#awsQueryError']['code'];
            $error['httpStatusCode'] = $traits['aws.protocols#awsQueryError']['httpResponseCode'];
        }

        return $error;
    }

    /**
     * @param array<string, mixed> $member
     *
     * @return array<string, mixed>
     */
    private function convertMember(string $ownerName, string $memberName, array $member): array
    {
        $traits = $member['traits'] ?? [];
        $targetName = $this->resolveTarget($member['target'], $traits[self::PRELUDE . 'timestampFormat'] ?? null);
        $target = $this->model[$member['target']] ?? [];
        $isXml = \in_array($this->protocol, self::XML_PROTOCOLS, true);
        $isXmlPayload = $isXml && isset($traits[self::PRELUDE . 'httpPayload']) && \in_array($target['type'] ?? null, ['structure', 'union'], true);

        $data = ['shape' => $targetName] + $this->convertLocation($memberName, $traits);
        if (!isset($data['location'])) {
            if ($isXml && isset($traits[self::PRELUDE . 'xmlName'])) {
                $data['locationName'] = $traits[self::PRELUDE . 'xmlName'];
            } elseif ('rest-json' === $this->protocol && isset($traits[self::PRELUDE . 'jsonName'])) {
                $data['locationName'] = $traits[self::PRELUDE . 'jsonName'];
            } elseif ($isXmlPayload) {
                $data['locationName'] = $target['traits'][self::PRELUDE . 'xmlName'] ?? $targetName;
            }
        }

        if ('ec2' === $this->protocol && isset($traits['aws.protocols#ec2QueryName'])) {
            $queryName = $traits['aws.protocols#ec2QueryName'];
            if (ucfirst($data['locationName'] ?? '') !== $queryName) {
                $data['queryName'] = $queryName;
            }
        }

        if (isset($traits[self::PRELUDE . 'xmlNamespace'])) {
            $data['xmlNamespace'] = $traits[self::PRELUDE . 'xmlNamespace'];
        } elseif ($isXmlPayload && null !== $this->xmlNamespace) {
            $data['xmlNamespace'] = ['uri' => $this->xmlNamespace];
        }

        if (isset($traits[self::PRELUDE . 'httpPayload'], $target['traits'][self::PRELUDE . 'streaming'])) {
            $data['streaming'] = true;
        }
        foreach (['xmlAttribute' => 'xmlAttribute', 'xmlFlattened' => 'flattened', 'idempotencyToken' => 'idempotencyToken', 'deprecated' => 'deprecated'] as $trait => $key) {
            if (isset($traits[self::PRELUDE . $trait])) {
                $data[$key] = true;
            }
        }

        $documentation = self::normalizeDocumentation($traits[self::PRELUDE . 'documentation'] ?? null);
        if (null !== $documentation) {
            $this->shapesDocumentation[$targetName]['refs'][$ownerName . '$' . $memberName] = $documentation;
        }

        return $data;
    }

    /**
     * @param array<string, mixed> $traits
     *
     * @return array{location?: string, locationName?: string}
     */
    private function convertLocation(string $memberName, array $traits): array
    {
        if (isset($traits[self::PRELUDE . 'httpHeader'])) {
            return ['location' => 'header', 'locationName' => $traits[self::PRELUDE . 'httpHeader']];
        }
        if (isset($traits[self::PRELUDE . 'httpPrefixHeaders'])) {
            return ['location' => 'headers', 'locationName' => $traits[self::PRELUDE . 'httpPrefixHeaders']];
        }
        if (isset($traits[self::PRELUDE . 'httpQuery'])) {
            return ['location' => 'querystring', 'locationName' => $traits[self::PRELUDE . 'httpQuery']];
        }
        if (isset($traits[self::PRELUDE . 'httpQueryParams'])) {
            return ['location' => 'querystring'];
        }
        if (isset($traits[self::PRELUDE . 'httpLabel'])) {
            return ['location' => 'uri', 'locationName' => $memberName];
        }
        if (isset($traits[self::PRELUDE . 'httpResponseCode'])) {
            return ['location' => 'statusCode'];
        }

        return [];
    }

    /**
     * Returns the name of the targeted shape, and registers it when it comes from the Smithy prelude.
     */
    private function resolveTarget(string $target, ?string $timestampFormat): string
    {
        if (null !== $timestampFormat) {
            // the generator only reads the format on shapes
            $format = self::TIMESTAMP_FORMATS[$timestampFormat];
            $name = '__timestamp_' . $format;
            $this->shapes[$name] = ['type' => 'timestamp', 'timestampFormat' => $format];

            return $name;
        }

        $name = self::shortName($target);
        if (str_starts_with($target, self::PRELUDE) && !isset($this->model[substr($this->serviceId, 0, (int) strpos($this->serviceId, '#') + 1) . $name])) {
            $this->shapes[$name] = 'Document' === $name
                ? ['type' => 'structure', 'members' => [], 'document' => true]
                : ['type' => strtolower(str_replace('Primitive', '', $name))];
        }

        return $name;
    }

    /**
     * Smithy flattens members, the generator expects it on the targeted shape.
     */
    private function moveFlattenedToShapes(): void
    {
        $flattened = [];
        foreach ($this->shapes as $shape) {
            foreach ($shape['members'] ?? [] as $member) {
                $flattened[$member['shape']] = ($flattened[$member['shape']] ?? true) && ($member['flattened'] ?? false);
            }
        }
        $flattened = array_filter($flattened);

        foreach ($this->shapes as $name => $shape) {
            if (isset($flattened[$name])) {
                $this->shapes[$name]['flattened'] = true;
            }
            foreach ($shape['members'] ?? [] as $memberName => $member) {
                if (isset($flattened[$member['shape']])) {
                    unset($this->shapes[$name]['members'][$memberName]['flattened']);
                }
            }
        }
    }

    /**
     * @param array<string, mixed> $paginated
     *
     * @return array<string, string>
     */
    private static function convertPagination(array $paginated): array
    {
        $pagination = [];
        foreach (['inputToken' => 'input_token', 'outputToken' => 'output_token', 'pageSize' => 'limit_key', 'items' => 'result_key'] as $from => $to) {
            if (isset($paginated[$from])) {
                $pagination[$to] = $paginated[$from];
            }
        }

        return $pagination;
    }

    /**
     * @param array<string, mixed> $waiter
     *
     * @return array<string, mixed>
     */
    private static function convertWaiter(string $operationName, array $waiter): array
    {
        $acceptors = [];
        foreach ($waiter['acceptors'] as $acceptor) {
            $matcher = $acceptor['matcher'];
            if (isset($matcher['errorType'])) {
                $data = ['matcher' => 'error', 'expected' => str_contains($matcher['errorType'], '#') ? self::shortName($matcher['errorType']) : $matcher['errorType']];
            } elseif (isset($matcher['output'])) {
                $output = $matcher['output'];
                $data = [
                    'matcher' => self::WAITER_MATCHERS[$output['comparator']] ?? $output['comparator'],
                    'argument' => $output['path'],
                    'expected' => 'booleanEquals' === $output['comparator'] ? 'true' === $output['expected'] : $output['expected'],
                ];
            } elseif (true === ($matcher['success'] ?? null)) {
                $data = ['matcher' => 'status', 'expected' => 200];
            } else {
                // not supported by the WaiterGenerator
                $data = ['matcher' => (string) key($matcher), 'expected' => ''];
            }
            $acceptors[] = $data + ['state' => $acceptor['state']];
        }

        return ['operation' => $operationName, 'delay' => $waiter['minDelay'] ?? 2, 'acceptors' => $acceptors];
    }

    /**
     * @param array<string, mixed> $shape
     */
    private function documentShape(string $name, array $shape): void
    {
        $documentation = self::normalizeDocumentation($shape['traits'][self::PRELUDE . 'documentation'] ?? null);
        if (null !== $documentation) {
            $this->shapesDocumentation[$name]['base'] = $documentation;
        }
    }

    private static function normalizeDocumentation(?string $documentation): ?string
    {
        return null === $documentation ? null : trim((string) preg_replace('/\s+/', ' ', $documentation));
    }

    private static function shortName(string $id): string
    {
        return substr($id, (int) strpos($id, '#') + 1);
    }
}
