<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class ClientFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $user = Auth::user();

        if ($user->user_type == "SUPERADMIN" ) {
            return true;
        }
        
        if ($user->user_type == "ADMIN" ) {
            $client_id = $this->route('id');
            if ($user->clients->contains($client_id)) {
                return true;
            } else {
                return false;
            }
        } 

        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|string',
            'logo' => 'mimes:jpg,jpeg,png|max:2048'
        ];
    }
}
