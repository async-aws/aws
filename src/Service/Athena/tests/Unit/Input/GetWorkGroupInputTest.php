<?php

namespace AsyncAws\Athena\Tests\Unit\Input;

use AsyncAws\Athena\Input\GetWorkGroupInput;
use AsyncAws\Core\Test\TestCase;

class GetWorkGroupInputTest extends TestCase
{
    public function testRequest(): void
    {
        $input = new GetWorkGroupInput([
            'WorkGroup' => 'iadinternational',
        ]);

        // see https://docs.aws.amazon.com/athena/latest/APIReference/API_GetWorkGroup.html
        $expected = '
            GET /workgroups/iadinternational HTTP/1.0
            Content-Type: application/json
            Accept: application/json
                ';

        self::assertRequestEqualsHttpRequest($expected, $input->request());
    }
}
