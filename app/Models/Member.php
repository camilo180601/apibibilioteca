<?php

namespace App\Models;

use App\Models\Loan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model {
    use HasFactory;
    protected $fillable = ['full_name','email','document'];
    public function loans(){ return $this->hasMany(Loan::class); }
}
