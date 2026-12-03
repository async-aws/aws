<?php

namespace AsyncAws\Athena\Tests\Unit\Input;

use AsyncAws\Athena\Input\ListTableMetadataInput;
use AsyncAws\Core\Test\TestCase;

class ListTableMetadataInputTest extends TestCase
{
    public function testRequest(): void
    {
        $input = new ListTableMetadataInput([
            'CatalogName' => 'iadCatalog',
            'DatabaseName' => 'iadDb',
            'Expression' => 'iad international',
            'NextToken' => 'iad-4582',
            'MaxResults' => 1337,
        ]);

        // see https://docs.aws.amazon.com/athena/latest/APIReference/API_ListTableMetadata.html
        $expected = '
            GET /data-catalogs/iadCatalog/databases/iadDb/tables?Expression=iad%20international&NextToken=iad-4582&MaxResults=1337 HTTP/1.0
            Content-Type: application/json
            Accept: application/json
                ';

        self::assertRequestEqualsHttpRequest($expected, $input->request());
    }
}
