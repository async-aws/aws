<?php

declare(strict_types=1);

namespace AsyncAws\Test\Unit\CodeGenerator;

use AsyncAws\CodeGenerator\Definition\Waiter;
use PHPUnit\Framework\TestCase;

class WaiterTest extends TestCase
{
    public function testTimeout(): void
    {
        $waiter = static fn (array $data): Waiter => new Waiter($data, static fn () => null, static fn () => null);

        self::assertSame(300.0, $waiter(['delay' => 60])->getTimeout());
        self::assertSame(500.0, $waiter(['delay' => 20, 'maxAttempts' => 25])->getTimeout());
    }
}
