<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NoUrl implements ValidationRule
{
    private const PATTERN = '~(?:[a-z][a-z0-9+.-]*://|\bwww\.|\bmailto:|\b[a-z0-9-]+(?:\.[a-z0-9-]+)*\.(?:com|it|net|org|eu|info|io|me|co|biz|xyz|app|dev|ly|gl|tv|ru|cn|de|fr|uk|us|shop|online|site|link|click)\b|\b[a-z0-9-]+(?:\.[a-z0-9-]+)+/)~iu';

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (is_string($value) && preg_match(self::PATTERN, $value)) {
            $fail(__('Non è possibile inserire link o indirizzi web.'));
        }
    }
}
