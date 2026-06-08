<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ColorRule implements Rule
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
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        return $this->isColor($value);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return __('validation.regex', ['attribute' => 'color']);
    }

    /**
     * Check if color is valid.
     *
     * @param string $color
     * @return bool
     */
    public function isColor($color)
    {
        return $this->isColorAsHex($color)
            || $this->isColorAsRGB($color)
            || $this->isColorAsRGBA($color);
    }

    /**
     * Check if color is in hexadecimal format.
     *
     * @param string $color
     * @return bool
     */
    public function isColorAsHex($color)
    {
        return $this->isColorAsLongHex($color) || $this->isColorAsShortHex($color);
    }

    /**
     * Check if color is in rgb format.
     *
     * @param string $color
     * @return bool
     */
    public function isColorAsRGB($color)
    {
        preg_match('/^(rgb)\(([01]?\d\d?|2[0-4]\d|25[0-5])(\W+)([01]?\d\d?|2[0-4]\d|25[0-5])\W+(([01]?\d\d?|2[0-4]\d|25[0-5])\))$/i',$color,$m);
        return count($m) > 0;
    }

    /**
     * Check if color is in rgba format.
     *
     * @param string $color
     * @return bool
     */
    public function isColorAsRGBA($color)
    {
        preg_match('/^(rgba)\(([01]?\d\d?|2[0-4]\d|25[0-5])\W+([01]?\d\d?|2[0-4]\d|25[0-5])\W+([01]?\d\d?|2[0-4]\d|25[0-5])\)?\W+([01](\.\d+)?)\)$/i',$color,$m);
        return count($m) > 0;
    }

    /**
     * Check if color is in short hexadecimal format.
     *
     * @param string $color
     * @return bool
     */
    public function isColorAsShortHex($color)
    {
        preg_match('/^#(\d|a|b|c|d|e|f){3}$/i', $color, $m);
        return count($m) > 0;
    }

    /**
     * Check if color is in long hexadecimal format.
     *
     * @param string $color
     * @return bool
     */
    public function isColorAsLongHex($color)
    {
        preg_match('/^#(\d|a|b|c|d|e|f){6}$/i', $color, $m);
        return count($m) > 0;
    }
}
