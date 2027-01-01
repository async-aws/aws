<?php

declare(strict_types=1);

namespace AsyncAws\CodeGenerator\Generator;

use AsyncAws\CodeGenerator\Definition\ServiceDefinition;
use AsyncAws\CodeGenerator\Generator\Composer\RequirementsRegistry;
use AsyncAws\CodeGenerator\Generator\Naming\ClassName;
use AsyncAws\CodeGenerator\Generator\Naming\NamespaceRegistry;
use AsyncAws\CodeGenerator\Generator\PhpGenerator\ClassRegistry;
use AsyncAws\Core\AwsError\AwsErrorFactoryInterface;
use AsyncAws\Core\AwsError\JsonRestAwsErrorFactory;
use AsyncAws\Core\AwsError\JsonRpcAwsErrorFactory;
use AsyncAws\Core\AwsError\XmlAwsErrorFactory;
use AsyncAws\Core\Configuration;
use AsyncAws\Core\Exception\UnsupportedRegion;
use Nette\PhpGenerator\Visibility;

/**
 * Generate API client.
 *
 * @author Jérémy Derussé <jeremy@derusse.com>
 *
 * @internal
 */
class ClientGenerator
{
    /**
     * @var ClassRegistry
     */
    private $classRegistry;

    /**
     * @var NamespaceRegistry
     */
    private $namespaceRegistry;

    /**
     * @var RequirementsRegistry
     */
    private $requirementsRegistry;

    public function __construct(ClassRegistry $classRegistry, NamespaceRegistry $namespaceRegistry, RequirementsRegistry $requirementsRegistry)
    {
        $this->classRegistry = $classRegistry;
        $this->namespaceRegistry = $namespaceRegistry;
        $this->requirementsRegistry = $requirementsRegistry;
    }

    /**
     * Update the API client with a constants function call.
     */
    public function generate(ServiceDefinition $definition, ?string $customErrorFactory): ClassName
    {
        $className = $this->namespaceRegistry->getClient($definition);
        if (0 !== strpos($className->getFqdn(), 'AsyncAws\Core\\')) {
            $this->requirementsRegistry->addRequirement('async-aws/core', '^1.9');
        }
        $classBuilder = $this->classRegistry->register($className->getFqdn(), true);

        $supportedVersions = eval(\sprintf('class A%s extends %s {
            public function __construct() {}
            public function getVersion() {
                return array_keys($this->getSignerFactories());
            }
        } return (new A%1$s)->getVersion();', sha1(uniqid('', true)), $className->getFqdn()));

        $methods = (new EndpointGenerator())->generate($definition->getName(), $definition->getEndpoints(), $supportedVersions);
        foreach ([Configuration::class, UnsupportedRegion::class] as $class) {
            if (preg_match('/\b' . basename(str_replace('\\', '/', $class)) . '\b/', (string) $methods['getEndpointMetadata'])) {
                $classBuilder->addUse($class);
            }
        }
        if (null !== $methods['getServiceCode'] && 0 !== strpos($className->getFqdn(), 'AsyncAws\Core\\')) {
            $this->requirementsRegistry->addRequirement('async-aws/core', '^1.31');
        }

        foreach ($methods as $name => $body) {
            if (null === $body) {
                $classBuilder->removeMethod($name);

                continue;
            }

            $method = $classBuilder->addMethod($name)
                ->setReturnType('getEndpointMetadata' === $name ? 'array' : 'string')
                ->setVisibility(Visibility::Protected)
                ->setBody(strtr($body, ['"$region"' => '$region']))
            ;
            if (\in_array($name, ['getEndpointMetadata', 'getFipsServiceCode'], true)) {
                $method->addParameter('region')
                    ->setType('string')
                    ->setNullable('getEndpointMetadata' === $name)
                ;
            }
        }

        if (null !== $customErrorFactory) {
            $errorFactory = $customErrorFactory;
        } else {
            switch ($definition->getProtocol()) {
                case 'ec2':
                case 'query':
                case 'rest-xml':
                    $errorFactory = XmlAwsErrorFactory::class;

                    break;
                case 'rest-json':
                    $errorFactory = JsonRestAwsErrorFactory::class;

                    break;
                case 'json':
                    $errorFactory = JsonRpcAwsErrorFactory::class;

                    break;
                default:
                    throw new \LogicException(\sprintf('Parser for "%s" is not implemented yet', $definition->getProtocol()));
            }
        }

        $classBuilder->addUse(AwsErrorFactoryInterface::class);
        $classBuilder->addUse($errorFactory);

        $errorFactoryBase = basename(str_replace('\\', '/', $errorFactory));
        $classBuilder->addMethod('getAwsErrorFactory')
            ->setReturnType(AwsErrorFactoryInterface::class)
            ->setVisibility(Visibility::Protected)
            ->setBody("return new $errorFactoryBase();")
        ;

        return $className;
    }
}
