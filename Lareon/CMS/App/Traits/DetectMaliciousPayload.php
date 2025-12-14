<?php

namespace Lareon\CMS\App\Traits;

use Illuminate\Validation\Validator;

trait DetectMaliciousPayload
{
    /**
     * Hook into Laravel FormRequest after validation.
     */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $this->scanRecursive($validator->validated(), $validator
                );
            },
            fn(Validator $validator)=>$this->moreRules($validator),
        ];
    }

    /**
     * Recursively scan validated input values.
     */
    protected function scanRecursive(array $data, Validator $validator, string $path = ''): void
    {
        foreach ($data as $key => $value) {

            $currentPath = $path === '' ? $key : "{$path}.{$key}";

            if (is_array($value)) {
                $this->scanRecursive($value, $validator, $currentPath);
                continue;
            }

            if (! is_string($value)) {
                continue;
            }

            if ($this->containsMaliciousContent($value)) {
                $validator->errors()->add(
                    $currentPath,
                    __('not valid input')
                );
            }
        }
    }

    /**
     * Detect XSS / JS / SQL injection patterns.
     */
    protected function containsMaliciousContent(string $value): bool
    {
        $value = trim($value);

        $patterns = [

            // 🔴 XSS
            '/<\s*script\b/i',
            '/<\s*iframe\b/i',
            '/<\s*object\b/i',
            '/<\s*embed\b/i',
            '/on\w+\s*=/i',
            '/javascript\s*:/i',
            '/data\s*:\s*text\/html/i',

            // 🔴 SQL Injection
            '/union\s+select/i',
            '/select\s+.+\s+from/i',
            '/insert\s+into/i',
            '/update\s+.+\s+set/i',
            '/delete\s+from/i',
            '/drop\s+table/i',
            '/truncate\s+table/i',
            '/--/',
            '/\/\*/',
            '/\*\//',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $value)) {
                return true;
            }
        }

        return false;
    }
    protected function moreRules(Validator $validator): void
    {
        if ($validator->errors()->isNotEmpty()) return;
    }

}
