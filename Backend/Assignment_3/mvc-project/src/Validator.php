<?php

namespace Abdullah\Mvc;

/**
 * Generic validation helper built around filter_input(), following the
 * "rules array + session errors + redirect back" pattern:
 *
 * $rules = [
 *   'email' => [
 *       'filter'     => FILTER_VALIDATE_EMAIL,
 *       'error'      => 'enter valid email',
 *   ],
 *   'age' => [
 *       'filter'     => FILTER_VALIDATE_INT,
 *       'my_options' => ['options' => ['min_range' => 15, 'max_range' => 50]],
 *       'error'      => 'enter valid age',
 *   ],
 * ];
 *
 * [$errors, $values] = Validator::validate($rules);
 */
class Validator
{
    public static function validate(array $rules): array
    {
        $errors = [];
        $values = [];

        foreach ($rules as $field => $rule) {
            $raw = $_POST[$field] ?? null;

            if ($raw === null || trim((string) $raw) === '') {
                $errors[$field] = 'You must fill ' . $field;
                continue;
            }

            // Guard against absurdly long input before it ever reaches the DB.
            if (is_string($raw) && strlen($raw) > 255) {
                $errors[$field] = $rule['error'] ?? ($field . ' is too long');
                continue;
            }

            $value = filter_input(
                INPUT_POST,
                $field,
                $rule['filter'],
                $rule['my_options'] ?? null
            );

            if ($value === false || $value === null) {
                $errors[$field] = $rule['error'] ?? ('enter valid ' . $field);
            } else {
                $values[$field] = $value;
            }
        }

        return [$errors, $values];
    }
}
