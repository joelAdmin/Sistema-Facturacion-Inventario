<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use App\Models\Backend\Bodega;

class CodigoBodega implements Rule
{
    /**
     * Create a new rule instance.
     *
     * @return void
     */
    private $codigo;
    private $app_id;
    private $id;

    public function __construct($codigo, $app_id, $id)
    {
        $this->codigo = $codigo;
        $this->app_id = $app_id;
        $this->id     = $id;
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
        if(is_null($this->id))
        {
            $bodega = Bodega::where('codigo', $this->codigo)->where('app_id', $this->app_id)->first();
            if(!empty($bodega))
            {
                return false;
            }else
            {
                return true;
            }
        }else
        {
            $bodega = Bodega::where('codigo', $this->codigo)->where('app_id', $this->app_id)->where('id', '<>', $this->id)->first();
            if(!empty($bodega))
            {
                return false;
            }else
            {
                return true;
            } 
        }
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'El código de producto ya fue tomado.';
    }
}
