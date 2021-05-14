<?php

namespace App\Rules;
use App\Models\Backend\Compra;
use App\Models\Backend\Cpago;

use Illuminate\Contracts\Validation\Rule;

class MontoCpago implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    private $compra_id;
    private $monto;
    public function __construct($compra_id, $monto)
    {
        $this->compra_id = $compra_id;
        $this->monto    = $monto;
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
        $compra = Compra::find($this->compra_id);
        $app_id = \Auth::User()->app_id;
        $cpago = Cpago::where('app_id', '=', $app_id)->where('compra_id', '=', $compra->id)->get();
        $c_abonado =  $cpago->sum('monto');
        $deuda = abs($c_abonado - $compra->total);
        if($this->monto > $deuda)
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
        return 'El monto a ingresar es mayo a la deuda actual, gracias.';
    }
}
