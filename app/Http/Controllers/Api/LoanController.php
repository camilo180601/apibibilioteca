<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoanCreateRequest;
use App\Http\Requests\LoanReturnRequest;
use App\Http\Resources\LoanResource;
use App\Services\LoanService;
use App\Models\Loan;

class LoanController extends Controller {
    public function __construct(private LoanService $service){}

    public function index() {
        return LoanResource::collection(
            Loan::with(['book.author','member'])->latest()->paginate(10)
        );
    }

    public function store(LoanCreateRequest $req) {
        $loan = $this->service->createLoan(
            $req->book_id, $req->member_id, $req->days
        );
        return new LoanResource($loan);
    }

    public function return(LoanReturnRequest $req) {
        $loan = Loan::with('book')->findOrFail($req->loan_id);
        $loan = $this->service->returnLoan($loan);
        return new LoanResource($loan);
    }
}