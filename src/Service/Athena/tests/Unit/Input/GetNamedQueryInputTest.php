<?php

namespace AsyncAws\Athena\Tests\Unit\Input;

use AsyncAws\Athena\Input\GetNamedQueryInput;
use AsyncAws\Core\Test\TestCase;

class GetNamedQueryInputTest extends TestCase
{
    public function testRequest(): void
    {
        $input = new GetNamedQueryInput([
            'NamedQueryId' => 'test_query',
        ]);

        // see https://docs.aws.amazon.com/athena/latest/APIReference/API_GetNamedQuery.html
        $expected = '
            GET /named-queries/test_query HTTP/1.0
            Content-Type: application/json
            Accept: application/json
                ';

        self::assertRequestEqualsHttpRequest($expected, $input->request());
    }
}
