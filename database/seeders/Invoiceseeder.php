<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
Use Illuminate\Support\Facades\DB;

class Invoiceseeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       $invoice_data = [
            [
                'invoice_number' => 'IN001',
                'invoice_amount' => 100,
                'accepted_amount' => 80,
                'accepted_pp_amount' => 72,
                'invoice_due_date' => '2025-06-16',
            ],
            [
                'invoice_number' => 'IN002',
                'invoice_amount' => 200,
                'accepted_amount' => 150,
                'accepted_pp_amount' => 135,
                'invoice_due_date' => '2025-07-02',
            ],
            [
                'invoice_number' => 'IN003',
                'invoice_amount' => 500,
                'accepted_amount' => 500,
                'accepted_pp_amount' => 450,
                'invoice_due_date' => '2025-06-15',
            ],
            [
                'invoice_number' => 'IN004',
                'invoice_amount' => 100,
                'accepted_amount' => 70,
                'accepted_pp_amount' => 63,
                'invoice_due_date' => '2025-07-15',
            ],
            [
                'invoice_number' => 'IN005',
                'invoice_amount' => 100,
                'accepted_amount' => 100,
                'accepted_pp_amount' => 90,
                'invoice_due_date' => '2025-08-05',
            ],
            [
                'invoice_number' => 'IN006',
                'invoice_amount' => 200,
                'accepted_amount' => 180,
                'accepted_pp_amount' => 162,
                'invoice_due_date' => '2025-08-30',
            ],
            [
                'invoice_number' => 'IN007',
                'invoice_amount' => 100,
                'accepted_amount' => 50,
                'accepted_pp_amount' => 45,
                'invoice_due_date' => '2025-07-20',
            ],
            [
                'invoice_number' => 'IN008',
                'invoice_amount' => 500,
                'accepted_amount' => 400,
                'accepted_pp_amount' => 360,
                'invoice_due_date' => '2025-08-08',
            ],
            [
                'invoice_number' => 'IN009',
                'invoice_amount' => 500,
                'accepted_amount' => 500,
                'accepted_pp_amount' => 500,
                'invoice_due_date' => '2025-11-09',
            ],
            [
                'invoice_number' => 'IN010',
                'invoice_amount' => 300,
                'accepted_amount' => 300,
                'accepted_pp_amount' => 270,
                'invoice_due_date' => '2025-10-10',
            ],
        ];
        
  

        DB::table("invoices")->insert($invoice_data);
    }
}
