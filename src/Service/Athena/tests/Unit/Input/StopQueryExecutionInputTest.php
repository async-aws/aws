<?php

namespace AsyncAws\Athena\Tests\Unit\Input;

use AsyncAws\Athena\Input\StopQueryExecutionInput;
use AsyncAws\Core\Test\TestCase;

class StopQueryExecutionInputTest extends TestCase
{
    public function testRequest(): void
    {
        $input = new StopQueryExecutionInput([
            'QueryExecutionId' => 'my-query-id-24563',
        ]);

        // see https://docs.aws.amazon.com/athena/latest/APIReference/API_StopQueryExecution.html
        $expected = '
            POST /query-executions/my-query-id-24563/stop HTTP/1.0
            Content-Type: application/json
            Accept: application/json

{}
                ';

        self::assertRequestEqualsHttpRequest($expected, $input->request());
    }
}
