<?php

declare(strict_types=1);

namespace App\Docs;

/** Injects the admin back-link into Scribe's generated Blade after each docs build. */
final class InjectBackLinkIntoScribe
{
    /** @param  array{blade?: string}  $paths */
    public function __invoke(array $paths): void
    {
        if (!isset($paths['blade']) || !file_exists($paths['blade'])) {
            return;
        }

        $snippet = view('components.admin.back-link', ['variant' => 'sidebar'])->render();
        $blade = (string) file_get_contents($paths['blade']);

        file_put_contents($paths['blade'], str_replace(
            '<div class="tocify-wrapper">',
            '<div class="tocify-wrapper">' . $snippet,
            $blade,
        ));
    }
}
