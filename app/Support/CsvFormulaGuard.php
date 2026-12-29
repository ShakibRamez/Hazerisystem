<?php

namespace App\Support;

class CsvFormulaGuard
{
    public static function sanitize(mixed $value): mixed
    {
        if (is_string($value) && (
            preg_match('/^[\x00-\x20]*[=+\-@]/', $value)
            || preg_match('/^[\t\r\n]/', $value)
        )) {
            return "'".$value;
        }

        return $value;
    }
}
