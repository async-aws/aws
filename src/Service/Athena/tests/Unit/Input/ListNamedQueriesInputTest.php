<?php

namespace AsyncAws\Athena\Tests\Unit\Input;

use AsyncAws\Athena\Input\ListNamedQueriesInput;
use AsyncAws\Core\Test\TestCase;

class ListNamedQueriesInputTest extends TestCase
{
    public function testRequest(): void
    {
        $input = new ListNamedQueriesInput([
            'NextToken' => 'iad-9633',
            'MaxResults' => 1337,
            'WorkGroup' => 'iadinternatiaonal',
        ]);

        // see https://docs.aws.amazon.com/athena/latest/APIReference/API_ListNamedQueries.html
        $expected = '
            GET /named-queries?NextToken=iad-9633&MaxResults=1337&WorkGroup=iadinternatiaonal HTTP/1.0
            Content-Type: application/json
            Accept: application/json
                ';

        self::assertRequestEqualsHttpRequest($expected, $input->request());
    }
}
