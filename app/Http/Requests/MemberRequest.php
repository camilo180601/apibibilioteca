<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MemberRequest extends FormRequest {
    public function rules(){
        return [
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email,' . $this->route('member'),
            'document' => 'nullable|string|max:50|unique:members,document,' . $this->route('member'),
        ];
    }
}

