<?php

declare(strict_types=1);

namespace AsyncAws\Core\Tests\Unit;

use AsyncAws\Core\AbstractApi;
use AsyncAws\Core\Configuration;
use AsyncAws\Core\Credentials\NullProvider;
use AsyncAws\Core\EndpointDiscovery\EndpointInterface;
use AsyncAws\Core\Request;
use AsyncAws\Core\RequestContext;
use AsyncAws\Core\Response;
use AsyncAws\Core\Stream\ResponseBodyNonBufferedStream;
use AsyncAws\Core\Stream\StringStream;
use AsyncAws\Core\Test\Http\SimpleMockedResponse;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

class AbstractApiTest extends TestCase
{
    public function testGetEndpointRegion()
    {
        $api = new DummyApi();

        // Use default region
        $endpoint = $api->getEndpoint('/some/path', [], null);
        self::assertEquals('https://foobar.us-east-1.amazonaws.com/some/path', $endpoint);

        $endpoint = $api->getEndpoint('/some/path', [], 'eu-central-1');
        self::assertEquals('https://foobar.eu-central-1.amazonaws.com/some/path', $endpoint);

        // Use region from config
        $api = new DummyApi(['region' => 'eu-north-1']);
        $endpoint = $api->getEndpoint('/some/path', [], null);
        self::assertEquals('https://foobar.eu-north-1.amazonaws.com/some/path', $endpoint);

        $endpoint = $api->getEndpoint('/some/path', [], 'eu-central-1');
        self::assertEquals('https://foobar.eu-central-1.amazonaws.com/some/path', $endpoint);
    }

    public function testDiscoveredEndpoint()
    {
        $httpClient = $this->createMock(HttpClientInterface::class);
        $api = new DummyApi([
            'region' => 'eu-west-1',
            'accessKeyId' => 'key',
            'accessKeySecret' => 'secret',
        ], null, $httpClient);

        $response = $this->createMock(ResponseInterface::class);

        $httpClient->expects(self::once())
            ->method('request')
            ->with('GET', 'https://foobar.discovered.amazonaws.com/foo')
            ->willReturn($response)
        ;

        $response = $api->getResponseExposed(new Request('GET', '/foo', [], [], StringStream::create('')), new RequestContext(['requiresEndpointDiscovery' => true]));
        $response->cancel();
    }

    public function testGetResponseBuffersBodiesByDefault(): void
    {
        $httpClient = new MockHttpClient(static function (string $method, string $url, array $options): ResponseInterface {
            self::assertArrayNotHasKey('buffer', $options);

            return new SimpleMockedResponse('OK');
        });
        $api = new DummyApi([], new NullProvider(), $httpClient);

        $response = $api->getResponseExposed(new Request('GET', '/foo', [], [], StringStream::create('')));

        self::assertTrue($response->resolve());
    }

    public function testGetResponseBuffersBodiesUpToTheConfiguredSize(): void
    {
        $httpClient = new MockHttpClient(static function (string $method, string $url, array $options): ResponseInterface {
            self::assertInstanceOf(\Closure::class, $options['buffer']);
            self::assertTrue($options['buffer'](['content-length' => ['1048576']]));
            self::assertTrue($options['buffer']([]));
            self::assertFalse($options['buffer'](['content-length' => ['1048577']]));

            return new SimpleMockedResponse('OK');
        });
        $api = new DummyApi(['responseBufferMaxSize' => '1048576'], new NullProvider(), $httpClient);

        $response = $api->getResponseExposed(new Request('GET', '/foo', [], [], StringStream::create('')));

        self::assertTrue($response->resolve());
    }

    public function testGetResponseAlwaysBuffersBodiesUpTo64KiB(): void
    {
        $httpClient = new MockHttpClient(static function (string $method, string $url, array $options): ResponseInterface {
            self::assertTrue($options['buffer'](['content-length' => ['65536']]));
            self::assertFalse($options['buffer'](['content-length' => ['65537']]));

            return new SimpleMockedResponse('OK');
        });
        $api = new DummyApi(['responseBufferMaxSize' => '1024'], new NullProvider(), $httpClient);

        $response = $api->getResponseExposed(new Request('GET', '/foo', [], [], StringStream::create('')));

        self::assertTrue($response->resolve());
    }

    public function testGetResponseDoesNotBufferBodiesAboveTheConfiguredSize(): void
    {
        $httpClient = new MockHttpClient(new MockResponse(str_repeat('a', 65537), ['response_headers' => ['Content-Length' => '65537']]));
        $api = new DummyApi(['responseBufferMaxSize' => '1024'], new NullProvider(), $httpClient);

        $response = $api->getResponseExposed(new Request('GET', '/foo', [], [], StringStream::create('')));

        self::assertInstanceOf(ResponseBodyNonBufferedStream::class, $response->toStream());
    }

    #[DataProvider('provideRegions')]
    public function testDefaultEndpointMetadata(?string $region, string $endpoint, string $signRegion): void
    {
        $client = new class([], new NullProvider()) extends AbstractApi {
            public function getEndpointMetadata(?string $region): array
            {
                return parent::getEndpointMetadata($region);
            }

            protected function getServiceCode(): string
            {
                return 'foobar';
            }
        };

        self::assertSame([
            'endpoint' => $endpoint,
            'signRegion' => $signRegion,
            'signService' => 'foobar',
            'signVersions' => ['v4'],
        ], $client->getEndpointMetadata($region));
    }

    public static function provideRegions(): iterable
    {
        yield 'default region' => [null, 'https://foobar.us-east-1.amazonaws.com', 'us-east-1'];
        yield ['eu-west-1', 'https://foobar.eu-west-1.amazonaws.com', 'eu-west-1'];
        yield ['us-gov-west-1', 'https://foobar.us-gov-west-1.amazonaws.com', 'us-gov-west-1'];
        yield ['cn-north-1', 'https://foobar.cn-north-1.amazonaws.com.cn', 'cn-north-1'];
        yield ['eusc-de-east-1', 'https://foobar.eusc-de-east-1.amazonaws.eu', 'eusc-de-east-1'];
        yield ['us-iso-east-1', 'https://foobar.us-iso-east-1.c2s.ic.gov', 'us-iso-east-1'];
        yield ['us-isob-east-1', 'https://foobar.us-isob-east-1.sc2s.sgov.gov', 'us-isob-east-1'];
        yield ['eu-isoe-west-1', 'https://foobar.eu-isoe-west-1.cloud.adc-e.uk', 'eu-isoe-west-1'];
        yield ['fips-us-east-2', 'https://foobar-fips.us-east-2.amazonaws.com', 'us-east-2'];
        yield ['us-gov-west-1-fips', 'https://foobar-fips.us-gov-west-1.amazonaws.com', 'us-gov-west-1'];
        yield ['us-isof-south-1', 'https://foobar.us-isof-south-1.csp.hci.ic.gov', 'us-isof-south-1'];
    }
}

class DummyApi extends AbstractApi
{
    public function getEndpoint(string $uri, array $query, ?string $region): string
    {
        return parent::getEndpoint($uri, $query, $region);
    }

    public function getResponseExposed(Request $request, ?RequestContext $context = null): Response
    {
        return parent::getResponse($request, $context);
    }

    protected function getEndpointMetadata(?string $region): array
    {
        if (null === $region) {
            $region = Configuration::DEFAULT_REGION;
        }

        return [
            'endpoint' => "https://foobar.$region.amazonaws.com",
            'signRegion' => $region,
            'signService' => 'foobar',
            'signVersions' => ['v4'],
        ];
    }

    protected function discoverEndpoints(?string $region): array
    {
        return [new class implements EndpointInterface {
            public function getAddress(): string
            {
                return 'https://foobar.discovered.amazonaws.com';
            }

            public function getCachePeriodInMinutes(): int
            {
                return 3600;
            }
        }];
    }
}
