<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CancionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Permitir que cualquier usuario realice esta solicitud
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'titulo' => 'required|string|max:255',
            'artista' => 'required|string|max:255',
            'album' => 'required|string|max:255',
            'duracion' => 'required|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'titulo.required' => 'El título de la canción es obligatorio.',
            'artista.required' => 'El artista de la canción es obligatorio.',
            'album.required' => 'El álbum de la canción es obligatorio.',
            'duracion.required' => 'La duración de la canción es obligatoria.',
            'duracion.integer' => 'La duración debe ser un número entero.',
            'duracion.min' => 'La duración no puede ser negativa.',
        ];
    }
}