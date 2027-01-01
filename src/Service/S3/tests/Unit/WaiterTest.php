<?php

declare(strict_types=1);

namespace AsyncAws\S3\Tests\Unit;

use AsyncAws\Core\Credentials\NullProvider;
use AsyncAws\S3\S3Client;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

class WaiterTest extends TestCase
{
    #[DataProvider('provideStates')]
    public function testState(string $waiter, int $statusCode, string $state): void
    {
        $client = new S3Client([], new NullProvider(), new MockHttpClient(new MockResponse('', ['http_code' => $statusCode])));
        $input = ['Bucket' => 'my-bucket'];
        if (str_starts_with($waiter, 'object')) {
            $input['Key'] = 'my-key';
        }
        $result = $client->{$waiter}($input);

        self::assertSame($state, $result->getState());
    }

    public static function provideStates(): iterable
    {
        foreach (['bucketExists', 'objectExists'] as $waiter) {
            yield [$waiter, 200, 'success'];
            yield [$waiter, 404, 'pending'];
            yield [$waiter, 403, 'failure'];
        }
        foreach (['bucketNotExists', 'objectNotExists'] as $waiter) {
            yield [$waiter, 200, 'pending'];
            yield [$waiter, 404, 'success'];
            yield [$waiter, 403, 'failure'];
        }
    }
}
