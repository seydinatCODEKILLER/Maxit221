<?php

namespace App\Core;

use App\Core\Abstract\Singleton;

class Validator extends Singleton
{
    private array $errors = [];
    private array $rules = [];
    private array $validatedData = [];

    public function __construct()
    {
        $this->registerDefaultRules();
    }


    private function registerDefaultRules(): void
    {
        $this->addRule('required', function ($value, $field, $message = null) {
            if (empty(trim($value))) {
                $this->addError($field, $message ?? "Ce champ est obligatoire");
                return false;
            }
            return true;
        });

        $this->addRule('email', function ($value, $field, $message = null) {
            if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $this->addError($field, $message ?? "Email invalide");
                return false;
            }
            return true;
        });

        $this->addRule('min', function ($value, $field, $min, $message = null) {
            if (strlen($value) < $min) {
                $this->addError($field, $message ?? "Doit contenir au moins $min caractères");
                return false;
            }
            return true;
        });

        $this->addRule('max', function ($value, $field, $max, $message = null) {
            if (strlen($value) > $max) {
                $this->addError($field, $message ?? "Ne doit pas dépasser $max caractères");
                return false;
            }
            return true;
        });

        $this->addRule('numeric', function ($value, $field, $message = null) {
            if (!is_numeric($value)) {
                $this->addError($field, $message ?? "Doit être un nombre");
                return false;
            }
            return true;
        });
    }

    public function addRule(string $name, callable $callback): void
    {
        $this->rules[$name] = $callback;
    }

    public function addError(string $key, string $message): void
    {
        $this->errors[$key] = $message;
    }

    public function validate(array $data, array $rules): bool
    {
        $this->errors = [];
        $this->validatedData = [];

        foreach ($rules as $field => $fieldRules) {
            $value = $data[$field] ?? null;

            foreach ($fieldRules as $rule => $message) {
                if (is_int($rule)) {
                    $rule = $message;
                    $message = null;
                }

                $this->applyValidationRule($field, $value, $rule, $message);

                // Si une erreur est trouvée, passer au champ suivant
                if (isset($this->errors[$field])) {
                    break;
                }
            }

            // Si pas d'erreur pour ce champ, ajouter aux données validées
            if (!isset($this->errors[$field])) {
                $this->validatedData[$field] = $value;
            }
        }

        return $this->passes();
    }

    private function applyValidationRule(string $field, $value, string $rule, ?string $message): void
    {
        $ruleParts = explode(':', $rule);
        $ruleName = $ruleParts[0];
        $ruleParam = $ruleParts[1] ?? null;

        if (!isset($this->rules[$ruleName])) {
            throw new \InvalidArgumentException("La règle de validation '$ruleName' n'existe pas.");
        }

        $params = [$value, $field];

        if ($ruleParam !== null) {
            $params[] = $ruleParam;
        }

        if ($message !== null) {
            $params[] = $message;
        }

        call_user_func_array($this->rules[$ruleName], $params);
    }

    public function passes(): bool
    {
        return empty($this->errors);
    }

    public function fails(): bool
    {
        return !$this->passes();
    }

    public function errors(): array
    {
        return $this->errors;
    }
public function firstError(): ?string
    {
        return $this->errors[array_key_first($this->errors)] ?? null;
    }

    public function validated(): array
    {
        if ($this->fails()) {
            throw new \RuntimeException('Cannot get validated data when validation fails');
        }

        return $this->validatedData;
    }

    public function clear(): void
    {
        $this->errors = [];
        $this->validatedData = [];
    }
}