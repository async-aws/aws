<?php

namespace AsyncAws\Athena\Tests\Unit\Input;

use AsyncAws\Athena\Input\GetSessionRequest;
use AsyncAws\Core\Test\TestCase;

class GetSessionRequestTest extends TestCase
{
    public function testRequest(): void
    {
        $input = new GetSessionRequest([
            'SessionId' => 'iad-aws-Athena23669',
        ]);

        // see https://docs.aws.amazon.com/athena/latest/APIReference/API_GetSession.html
        $expected = '
            GET /sessions/iad-aws-Athena23669 HTTP/1.0
            Content-Type: application/json
            Accept: application/json
                ';

        self::assertRequestEqualsHttpRequest($expected, $input->request());
    }
}
