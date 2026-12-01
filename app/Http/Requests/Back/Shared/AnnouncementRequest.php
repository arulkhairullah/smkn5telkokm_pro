<?php

namespace App\Http\Requests\Back\Shared;

use Illuminate\Foundation\Http\FormRequest;

class AnnouncementRequest extends FormRequest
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
            'begin'     => 'required',
            'end'       => 'required',
            'content'   => 'required',
            'photo' => 'mimes:jpeg,bmp,png|min:100|max:500'
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Tidak boleh kosong',
            'title.min' => 'Minimal harus 10 karakter',
            'begin.required' => 'Tidak boleh kosong',
            'end.required' => 'Tidak boleh kosong',
            'content.required' => 'Tidak boleh kosong',
            'photo.mimes' => 'Gunakan format jpeg,bmp,png',
            'photo.min' => 'Minimal 100 KB',
            'photo.max' => 'Maksimal 500 KB'
        ];
    }
}
