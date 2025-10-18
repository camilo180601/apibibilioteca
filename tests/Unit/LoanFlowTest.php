<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\LoanService;
use App\Models\Book;
use App\Models\Member;

class LoanFlowTest extends TestCase
{
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        $this->assertTrue(true);
    }

    public function test_create_and_return_loan(): void {
        $book = Book::factory()->create(['stock'=>2,'available'=>2]);
        $member = Member::factory()->create();

        $svc = app(LoanService::class);
        $loan = $svc->createLoan($book->id, $member->id, 7);

        $this->assertEquals('active', $loan->status);
        $this->assertEquals(1, $loan->book->fresh()->available);

        $returned = $svc->returnLoan($loan);
        $this->assertTrue(in_array($returned->status, ['returned','overdue']));
        $this->assertEquals(2, $returned->book->fresh()->available);
    }

}
