<?php

declare(strict_types=1);

namespace Demo;

/**
 * Liveness and readiness are separate on purpose: liveness only says the
 * process can answer, readiness also checks dependencies, so a database
 * blip takes the pod out of the load balancer instead of restarting it.
 */
final class Health
{
    /** @param array<string, callable(): bool> $checks */
    public function __construct(private readonly array $checks = [])
    {
    }

    /** @return array{status: string} */
    public function live(): array
    {
        return ['status' => 'ok'];
    }

    /** @return array{status: string, failed: list<string>} */
    public function ready(): array
    {
        $failed = [];
        foreach ($this->checks as $name => $check) {
            try {
                if (!$check()) {
                    $failed[] = $name;
                }
            } catch (\Throwable) {
                $failed[] = $name;
            }
        }

        return ['status' => $failed === [] ? 'ok' : 'fail', 'failed' => $failed];
    }
}
