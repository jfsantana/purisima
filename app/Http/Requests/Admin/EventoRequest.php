<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\NormalizaDecimales;
use Illuminate\Foundation\Http\FormRequest;

class EventoRequest extends FormRequest
{
    use NormalizaDecimales;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->normalizarDecimal('tasa_cambio');
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:255'],
            'fecha_evento' => ['required', 'date_format:Y-m-d'],
            'tasa_cambio' => ['nullable', 'numeric', 'decimal:0,2', 'min:0.01', 'max:99999999.99'],
        ];
    }

    /** La tasa es opcional: vacía equivale a 1 (sin conversión). */
    public function validated($key = null, $default = null): mixed
    {
        $datos = parent::validated();
        $datos['tasa_cambio'] ??= 1;

        return data_get($datos, $key, $default);
    }
}
