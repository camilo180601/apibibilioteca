<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoanCreateRequest extends FormRequest {
    public function rules(){
        return [
            'book_id'   => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'days'      => 'required|integer|min:1|max:30', // regla ejemplo
        ];
    }
}
