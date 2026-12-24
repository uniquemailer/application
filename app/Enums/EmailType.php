<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum EmailType: string implements HasLabel
{
    case Html = 'HTML';
    case Text = 'TEXT';

    public function getLabel(): string
    {
        return match ($this) {
            self::Html => 'HTML',
            self::Text => 'TEXT',
        };
    }
}
