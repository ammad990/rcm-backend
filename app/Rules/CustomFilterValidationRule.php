<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class CustomFilterValidationRule implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param string $attribute
     * @param mixed $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return $this->validateRecursiveArray($value);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'The :attribute has invalid data.';
    }

    /**
     * @param $items
     * @return bool
     */
    protected function validateRecursiveArray($items, &$hasFilter = false): bool
    {
        foreach ($items as $item) {
            if ($item['type'] === 'group') {
                if (count($item['items']) == 0) {
                    return false;
                }
                if (!$this->validateRecursiveArray($item['items'], $hasFilter)) {
                    return false;
                }
            } elseif ($item['type'] === 'filter') {
                if (empty($item['column'])) {
                    return false;
                }
                if (is_array($item['value']) && count($item['value']) == 0) {
                    return false;
                }

                $hasFilter = true;
                // Add more validation rules based on your requirements
            } else {
                return false; // Invalid type
            }
        }
        return $hasFilter || empty($items);
    }
}
