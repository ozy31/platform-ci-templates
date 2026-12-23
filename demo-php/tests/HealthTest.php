<?php

declare(strict_types=1);

namespace Demo\Tests;

use Demo\Health;
use PHPUnit\Framework\TestCase;

final class HealthTest extends TestCase
{
    public function testLiveIgnoresDependencies(): void
    {
        $health = new Health(['db' => static fn (): bool => false]);
        self::assertSame(['status' => 'ok'], $health->live());
    }

    public function testReadyReportsEveryFailedCheck(): void
    {
        $health = new Health([
            'db' => static fn (): bool => false,
            'cache' => static fn (): bool => throw new \RuntimeException('down'),
            'config' => static fn (): bool => true,
        ]);
        self::assertSame(['status' => 'fail', 'failed' => ['db', 'cache']], $health->ready());
    }

    public function testReadyWithoutChecksIsOk(): void
    {
        self::assertSame(['status' => 'ok', 'failed' => []], (new Health())->ready());
    }
}
