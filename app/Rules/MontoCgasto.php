<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Backend\Cuenta;

class MontoCgasto implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */

    private $cuenta_id;
    private $monto;

    public function __construct($cuenta_id, $monto)
    {
        $this->cuenta_id = $cuenta_id;
        $this->monto     = $monto;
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
        $cuenta = Cuenta::find($this->cuenta_id);
        if($this->monto > $cuenta->monto)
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
        return 'La cuenta seleccionada no tiene los fondos suficientes, por favor cambir el monto o seleccionar una cuenta diferente, gracias.';
    }
}
