<?php

declare(strict_types=1);

namespace App\Examples;

use InvalidArgumentException;
use RuntimeException;

/**
 * Ukazky zustavaji textem i v pripade, ze obsahuji cely PHP soubor
 */
final readonly class ExampleCodeLoader
{
    private const string DIRECTORY = __DIR__ . '/Code/';

    public function load(string $name): string
    {
        if (preg_match('~^(documentation|ecosystem|examples|pages)/[a-z0-9-]+/[a-zA-Z0-9][a-zA-Z0-9_.-]*\.txt$~D', $name) !== 1) {
            throw new InvalidArgumentException("Invalid example path: $name");
        }

        $code = file_get_contents(self::DIRECTORY . $name);
        if ($code === false) {
            throw new RuntimeException("Unable to load example: $name");
        }

        return str_ends_with($code, "\n") ? substr($code, 0, -1) : $code;
    }
}
