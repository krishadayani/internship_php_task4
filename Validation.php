<?php
class Validation {
    public static function required(string $value): bool { return trim($value) !== ''; }
    public static function email(string $value): bool { return filter_var($value, FILTER_VALIDATE_EMAIL) !== false; }
    public static function minLen(string $value, int $len): bool { return mb_strlen($value) >= $len; }
    public static function maxLen(string $value, int $len): bool { return mb_strlen($value) <= $len; }

    public static function validate(array $data, array $rules): array {
        $errors = [];
        foreach ($rules as $field => $checks) {
            $value = $data[$field] ?? '';
            foreach ($checks as $check => $param) {
                switch ($check) {
                    case 'required': if ($param && !self::required($value)) $errors[$field][] = 'Required'; break;
                    case 'email': if ($param && !self::email($value)) $errors[$field][] = 'Invalid email'; break;
                    case 'min': if (!self::minLen($value, (int)$param)) $errors[$field][] = "Min length $param"; break;
                    case 'max': if (!self::maxLen($value, (int)$param)) $errors[$field][] = "Max length $param"; break;
                    case 'matches': if ($value !== ($data[$param] ?? '')) $errors[$field][] = 'Must match ' . $param; break;
                }
            }
        }
        return $errors;
    }
}
