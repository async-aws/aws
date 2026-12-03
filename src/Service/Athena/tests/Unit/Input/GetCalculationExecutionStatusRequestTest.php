<?php

namespace AsyncAws\Athena\Tests\Unit\Input;

use AsyncAws\Athena\Input\GetCalculationExecutionStatusRequest;
use AsyncAws\Core\Test\TestCase;

class GetCalculationExecutionStatusRequestTest extends TestCase
{
    public function testRequest(): void
    {
        $input = new GetCalculationExecutionStatusRequest([
            'CalculationExecutionId' => '125-5rte41',
        ]);

        // see https://docs.aws.amazon.com/athena/latest/APIReference/API_GetCalculationExecutionStatus.html
        $expected = '
            GET /calculations/125-5rte41/status HTTP/1.0
            Content-Type: application/json
            Accept: application/json
                ';

        self::assertRequestEqualsHttpRequest($expected, $input->request());
    }
}
