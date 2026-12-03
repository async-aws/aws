<?php

namespace AsyncAws\Athena\Tests\Unit\Input;

use AsyncAws\Athena\Input\ListDatabasesInput;
use AsyncAws\Core\Test\TestCase;

class ListDatabasesInputTest extends TestCase
{
    public function testRequest(): void
    {
        $input = new ListDatabasesInput([
            'CatalogName' => 'IadCatalog',
            'NextToken' => 'iad-002',
            'MaxResults' => 1337,
        ]);

        // see https://docs.aws.amazon.com/athena/latest/APIReference/API_ListDatabases.html
        $expected = '
            GET /data-catalogs/IadCatalog/databases?NextToken=iad-002&MaxResults=1337 HTTP/1.0
            Content-Type: application/json
            Accept: application/json
                ';

        self::assertRequestEqualsHttpRequest($expected, $input->request());
    }
}
