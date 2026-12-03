<?php

namespace AsyncAws\Athena\Tests\Unit\Input;

use AsyncAws\Athena\Input\GetQueryResultsInput;
use AsyncAws\Core\Test\TestCase;

class GetQueryResultsInputTest extends TestCase
{
    public function testRequest(): void
    {
        $input = new GetQueryResultsInput([
            'QueryExecutionId' => 'iad-145r55t-11446',
            'NextToken' => 'iad-next-2563',
            'MaxResults' => 1337,
        ]);

        // see https://docs.aws.amazon.com/athena/latest/APIReference/API_GetQueryResults.html
        $expected = '
            GET /query-executions/iad-145r55t-11446/results?NextToken=iad-next-2563&MaxResults=1337 HTTP/1.0
            Content-Type: application/json
            Accept: application/json
                ';

        self::assertRequestEqualsHttpRequest($expected, $input->request());
    }
}
