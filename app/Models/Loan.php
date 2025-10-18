<?php

namespace App\Models;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Loan extends Model {
    use HasFactory;
    protected $fillable = ['book_id','member_id','loaned_at','due_at','returned_at','status'];
    protected $casts = [
        'loaned_at' => 'datetime',
        'due_at' => 'datetime',
        'returned_at' => 'datetime',
    ];
    public function book(){ return $this->belongsTo(Book::class); }
    public function member(){ return $this->belongsTo(Member::class); }
}
