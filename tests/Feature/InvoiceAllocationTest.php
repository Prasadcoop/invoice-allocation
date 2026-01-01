<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\DB;

class InvoiceAllocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_allocation_with_2000_unallocated()
    {
        // seed invoices matching the specification
        $invoices = [
            ['invoice_number' => 'IN001', 'invoice_amt' => 100, 'accepted_amt' => 80, 'accepted_pp_amt' => 72, 'invoice_due_date' => '16-06-2025'],
            ['invoice_number' => 'IN002', 'invoice_amt' => 200, 'accepted_amt' => 150, 'accepted_pp_amt' => 135, 'invoice_due_date' => '02-07-2025'],
            ['invoice_number' => 'IN003', 'invoice_amt' => 500, 'accepted_amt' => 500, 'accepted_pp_amt' => 450, 'invoice_due_date' => '15-06-2025'],
            ['invoice_number' => 'IN004', 'invoice_amt' => 100, 'accepted_amt' => 70, 'accepted_pp_amt' => 63, 'invoice_due_date' => '15-07-2025'],
            ['invoice_number' => 'IN005', 'invoice_amt' => 100, 'accepted_amt' => 100, 'accepted_pp_amt' => 90, 'invoice_due_date' => '05-08-2025'],
            ['invoice_number' => 'IN006', 'invoice_amt' => 200, 'accepted_amt' => 180, 'accepted_pp_amt' => 162, 'invoice_due_date' => '30-08-2025'],
            ['invoice_number' => 'IN007', 'invoice_amt' => 100, 'accepted_amt' => 50, 'accepted_pp_amt' => 45, 'invoice_due_date' => '20-07-2025'],
            ['invoice_number' => 'IN008', 'invoice_amt' => 500, 'accepted_amt' => 400, 'accepted_pp_amt' => 360, 'invoice_due_date' => '08-08-2025'],
            ['invoice_number' => 'IN009', 'invoice_amt' => 500, 'accepted_amt' => 500, 'accepted_pp_amt' => 500, 'invoice_due_date' => '09-11-2025'],
            ['invoice_number' => 'IN010', 'invoice_amt' => 300, 'accepted_amt' => 300, 'accepted_pp_amt' => 270, 'invoice_due_date' => '10-10-2025'],
        ];

        DB::table('invoices')->insert($invoices);

        $response = $this->get('/invoices?unallocated_amt=2000');

        $response->assertStatus(200);

        // final remaining unallocated should be 0
        $response->assertSee('Remaining Unallocated: ₹0');

        // Check that IN003 got fully allocated (₹500)
        $response->assertSeeInOrder(['IN003', '₹500', '₹500']);

        // Check that IN009 got partially allocated (₹170 shown in allocated amount column)
        $response->assertSee('IN009');
        $response->assertSee('₹170');
    }
}
