<?php

namespace App\Models;

use App\Models\Loan;
use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model {
    use HasFactory;
    protected $fillable = ['title','author_id','genre','stock','available'];
    public function author(){ return $this->belongsTo(Author::class); }
    public function loans(){ return $this->hasMany(Loan::class); }
}
