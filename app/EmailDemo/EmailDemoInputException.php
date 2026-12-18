<?php

declare(strict_types=1);

namespace App\EmailDemo;

/**
 * Bezpecna validacni chyba verejneho JSON kontraktu
 */
final class EmailDemoInputException extends \InvalidArgumentException
{
    public function __construct(public readonly string $field = 'document')
    {
        parent::__construct('Invalid email demo input.');
    }
}
