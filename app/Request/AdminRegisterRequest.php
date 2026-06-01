<?php

declare(strict_types=1);

namespace App\Request;

use Hyperf\Validation\Request\FormRequest;

class AdminRegisterRequest extends FormRequest
{

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'username' => 'required|min:2|max:10|alpha_num|not_in:admin|unique:admin,username',
            'password' => 'required|min:6|max:10|alpha_num'
        ];
    }

    /**
     * 获取已定义验证规则的错误消息
     */
    public function messages(): array
    {
        return [
            'username.required' => '用户名必须',
            'username.min' => '用户名不得少于2个字',
            'username.max' => '用户名不得多于10个字',
            'username.alpha_num' => '用户名仅支持数字和字母',
            'password.required'  => '密码必须',
        ];
    }

}
