<?php

namespace App\Http\Requests\Back\Relation;

use Illuminate\Foundation\Http\FormRequest;

class NewsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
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
            'title'     => 'required|min:10',
            'content'   => 'required',
            'tags'      => 'required',
            'photo'     => 'mimes:jpeg,bmp,png|min:100|max:500'
        ];
    }

    public function messages()
    {
        return [
            'title.required'    => 'Tidak boleh kosong',
            'title.min'         => 'Minimal harus 10 karakter',
            'content.required'  => 'Tidak boleh kosong',
            'tags.required'     => 'Tidak boleh kosong',
            'photo.mimes'       => 'Gunakan format jpeg,bmp,png',
            'photo.min'         => 'Minimal 100 KB',
            'photo.max'         => 'Maksimal 500 KB'
        ];
    }
}
