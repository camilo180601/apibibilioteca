<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoanReturnRequest extends FormRequest {
    public function rules(){
        return ['loan_id' => 'required|exists:loans,id'];
    }
}

