<?php

declare(strict_types=1);

namespace App\Core;

final class Validator
{
    /** @var array<string, string> */
    private array $errors = [];

    /** @param array<string, mixed> $data @param array<string, string> $rules */
    private function __construct(private readonly array $data, private readonly array $rules)
    {
        $this->validate();
    }

    /** @param array<string, mixed> $data @param array<string, string> $rules */
    public static function make(array $data, array $rules): self
    {
        return new self($data, $rules);
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    public function passes(): bool
    {
        return ! $this->fails();
    }

    /** @return array<string, string> */
    public function errors(): array
    {
        return $this->errors;
    }

    /** @return array<string, mixed> */
    public function validated(): array
    {
        $result = [];
        foreach (array_keys($this->rules) as $field) {
            $result[$field] = $this->data[$field] ?? null;
        }
        return $result;
    }

    private function validate(): void
    {
        foreach ($this->rules as $field => $ruleString) {
            $rules = explode('|', $ruleString);
            $value = $this->data[$field] ?? null;
            $nullable = in_array('nullable', $rules, true);
            $isBlank = $value === null || (is_string($value) && trim($value) === '');

            if ($isBlank) {
                if (in_array('required', $rules, true) && ! $nullable) {
                    $this->errors[$field] = $this->label($field) . ' is required.';
                }
                continue;
            }

            foreach ($rules as $rule) {
                if ($rule === 'nullable' || $rule === 'required') {
                    continue;
                }

                [$name, $parameter] = array_pad(explode(':', $rule, 2), 2, '');
                $message = $this->check($field, $name, (string) $parameter, $value);
                if ($message !== null) {
                    $this->errors[$field] = $message;
                    break;
                }
            }
        }
    }

    private function check(string $field, string $rule, string $parameter, mixed $value): ?string
    {
        $label = $this->label($field);

        return match ($rule) {
            'email' => filter_var((string) $value, FILTER_VALIDATE_EMAIL) === false ? $label . ' must be a valid email address.' : null,
            'min' => mb_strlen((string) $value) < (int) $parameter ? sprintf('%s must be at least %d characters.', $label, (int) $parameter) : null,
            'max' => mb_strlen((string) $value) > (int) $parameter ? sprintf('%s must be under %d characters.', $label, (int) $parameter) : null,
            'integer' => filter_var($value, FILTER_VALIDATE_INT) === false ? $label . ' must be a whole number.' : null,
            'numeric' => ! is_numeric($value) ? $label . ' must be a number.' : null,
            'boolean' => ! in_array((string) $value, ['0', '1', 'true', 'false'], true) ? $label . ' is invalid.' : null,
            'in' => ! in_array((string) $value, explode(',', $parameter), true) ? $label . ' is not a valid selection.' : null,
            'confirmed' => (string) $value !== (string) ($this->data[$field . '_confirmation'] ?? '') ? $label . ' confirmation does not match.' : null,
            'same' => (string) $value !== (string) ($this->data[$parameter] ?? '') ? $label . ' does not match.' : null,
            'date' => strtotime((string) $value) === false ? $label . ' must be a valid date.' : null,
            'slug' => preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', (string) $value) !== 1 ? $label . ' must contain only lowercase letters, numbers, and hyphens.' : null,
            default => null,
        };
    }

    private function label(string $field): string
    {
        return ucfirst(str_replace('_', ' ', $field));
    }
}