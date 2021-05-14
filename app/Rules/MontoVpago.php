<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Backend\Venta;
use App\Models\Backend\Vpago;

class MontoVpago implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    private $venta_id;
    private $monto;
    public function __construct($venta_id, $monto)
    {
        $this->venta_id = $venta_id;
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
        $venta = Venta::find($this->venta_id);
        $app_id = \Auth::User()->app_id;
        $vpago = Vpago::where('app_id', '=', $app_id)->where('venta_id', '=', $venta->id)->get();
        $v_abonado =  $vpago->sum('monto');
        $deuda = abs($v_abonado - $venta->total);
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
