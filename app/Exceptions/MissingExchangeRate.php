<?php

namespace App\Exceptions;

use Illuminate\Validation\ValidationException;

/**
 * A record in a foreign currency was saved without an exchange rate and the
 * Exchange Rates table has no active rate for that currency either
 * (App\Support\BaseCurrencyRate).
 *
 * A ValidationException so Livewire forms show it under the rate field and
 * controllers redirect back with it; the readable text is also the exception
 * message, for forms that catch \Exception and show getMessage().
 */
class MissingExchangeRate extends ValidationException
{
    public static function make(string $field, string $text): self
    {
        $e = static::withMessages([$field => $text]);
        $e->message = $text;

        return $e;
    }
}
