<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterStep2Request extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize():bool
    {
        return session()->has('register_step1');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules():array
    {
        return [
            'weight' => ['required','numeric','regex:/^\d{1,4}(\.\d{0,1})?$/', 'not_regex:/\.\d{2,}$/'],
            'target_weight' => ['required','numeric','regex:/^\d{1,4}(\.\d{0,1})?$/', 'not_regex:/\.\d{2,}$/']
        ];
    }

        public function messages():array
    {
        return[
            'weight.required' => '現在の体重を入力してください',
            'weight.regex' => '４桁までの数字で入力してください',
            'weight.not_regex' => '小数点は１桁で入力してください',
            'target_weight.required' => '目標体重を入力してください',
            'target_weight.regex' => '４桁までの数字で入力してください',
            'target_weight.not_regex' => '小数点は１桁で入力してください',
        ];
    }

    protected function failedAuthorization()
    {
        throw new \Illuminate\Auth\Access\AuthorizationException(
            redirect()->route('register.step1')->with('error','不正なアクセスです。最初からやり直してください。')
        );
    }
}
