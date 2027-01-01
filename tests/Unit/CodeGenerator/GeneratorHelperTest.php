<?php

declare(strict_types=1);

namespace AsyncAws\Test\Unit\CodeGenerator;

use AsyncAws\CodeGenerator\Generator\GeneratorHelper;
use PHPUnit\Framework\TestCase;

class GeneratorHelperTest extends TestCase
{
    public function testEmptyParagraphs(): void
    {
        $documentation = '<ul><li><p>First</p>%s</li><li><p>Second</p></li></ul>';

        $expected = GeneratorHelper::parseDocumentation(\sprintf($documentation, ''));

        self::assertSame("- First\n- Second\n", $expected);
        self::assertSame($expected, GeneratorHelper::parseDocumentation(\sprintf($documentation, '<p/>')));
        self::assertSame($expected, GeneratorHelper::parseDocumentation(\sprintf($documentation, "\n <p> </p>\n")));
    }
}
