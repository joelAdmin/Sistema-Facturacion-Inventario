<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class ComparaBodega implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    private $origen_id;
    public function __construct($origen_id)
    {
        $this->origen_id = $origen_id;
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
        if($value == $this->origen_id)
        {
            return false;
        }else
        {
            return true;
        }
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'La bodega origen debe ser diferente a la bodega destino';
    }
}
