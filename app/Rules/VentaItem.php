<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Backend\Tempventa;

class VentaItem implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    private $semilla;
    public function __construct($semilla)
    {
        $this->semilla = $semilla;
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
        $data = Tempventa::where('codigo', $this->semilla);
        if($data->count()>0)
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
        return 'Por favor, debe seleccionar al menos un ítem para realizar la venta, gracias.';
    }
}
