<?php

namespace AsyncAws\Athena\Tests\Unit\Input;

use AsyncAws\Athena\Input\GetQueryExecutionInput;
use AsyncAws\Core\Test\TestCase;

class GetQueryExecutionInputTest extends TestCase
{
    public function testRequest(): void
    {
        $input = new GetQueryExecutionInput([
            'QueryExecutionId' => 'my_query_id25-96',
        ]);

        // see https://docs.aws.amazon.com/athena/latest/APIReference/API_GetQueryExecution.html
        $expected = '
            GET /query-executions/my_query_id25-96 HTTP/1.0
            Content-Type: application/json
            Accept: application/json
                ';

        self::assertRequestEqualsHttpRequest($expected, $input->request());
    }
}
