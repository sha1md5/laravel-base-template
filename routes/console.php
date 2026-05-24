<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Schedule;

Schedule::command('telescope:prune --hours=168')
    ->daily()
    ->withoutOverlapping();
