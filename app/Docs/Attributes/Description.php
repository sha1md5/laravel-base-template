<?php

declare(strict_types=1);

namespace App\Docs\Attributes;

use Attribute;

/** Description-only metadata for Scribe — bypasses PHPDoc's title-from-first-line rule. */
#[Attribute(Attribute::TARGET_METHOD)]
final readonly class Description
{
    public function __construct(public string $text)
    {
    }
}
