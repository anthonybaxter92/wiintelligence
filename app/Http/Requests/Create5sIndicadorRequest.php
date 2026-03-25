<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Create5sIndicadorRequest extends FormRequest
{
      /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        //Indicando que todos estan autorizados a crear un indicador
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
       return [
           'titulo' => 'required'
        ];
    }
     public function messages(){
        return [
            'titulo.required' => 'La Auditoria necesita un título'
        ];
    }
}