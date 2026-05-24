<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        if (!isset($_ENV['CIPHERSWEET_KEY'])) {
            $_ENV['CIPHERSWEET_KEY'] = bin2hex(random_bytes(32));
        }

        parent::setUp();
    }
}
