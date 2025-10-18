<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class StatsController extends Controller {
    public function overview(){
        return [
            'books_total'     => \App\Models\Book::count(),
            'books_available' => \App\Models\Book::sum('available'),
            'members_total'   => \App\Models\Member::count(),
            'loans_active'    => \App\Models\Loan::where('status','active')->count(),
            'overdue_count'   => \App\Models\Loan::where('status','overdue')->count(),
        ];
    }

    public function topBooks(){
        $top = \App\Models\Loan::select('book_id', DB::raw('COUNT(*) as times'))
            ->groupBy('book_id')->orderByDesc('times')->with('book.author')->limit(5)->get();
        return $top->map(fn($r)=>[
            'book_id'=>$r->book_id,
            'title'=>$r->book->title,
            'author'=>$r->book->author->name,
            'times'=>$r->times
        ]);
    }

    public function overdues(){
        $today = now();
        $list = \App\Models\Loan::with(['book','member'])
            ->whereNull('returned_at')->where('due_at','<',$today)->get();
        return $list->map(fn($l)=>[
            'loan_id'=>$l->id,
            'book'=>$l->book->title,
            'member'=>$l->member->full_name,
            'days_late'=>$today->diffInDays($l->due_at),
        ]);
    }
}
