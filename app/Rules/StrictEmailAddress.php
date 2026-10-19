<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StrictEmailAddress implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $fail('Enter a valid email address.');

            return;
        }

        $domain = substr(strrchr($value, '@') ?: '', 1);
        $labels = explode('.', $domain);
        $validDomain = count($labels) >= 2 && strlen($domain) <= 253;
        foreach ($labels as $label) {
            $validDomain = $validDomain
                && strlen($label) >= 1
                && strlen($label) <= 63
                && preg_match('/^[a-z0-9](?:[a-z0-9-]*[a-z0-9])?$/i', $label) === 1;
        }

        $topLevelDomain = end($labels);
        $validTopLevelDomain = is_string($topLevelDomain)
            && (preg_match('/^[a-z]{2,63}$/i', $topLevelDomain) === 1
                || preg_match('/^xn--[a-z0-9-]{2,59}$/i', $topLevelDomain) === 1);

        if (! $validDomain || ! $validTopLevelDomain) {
            $fail('Enter an email address with a valid domain, such as name@example.com.');
        }
    }
}
