<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use Carbon\Carbon;
class InvoiceController extends Controller
{
    //
     public function index()
    {
        return view('invoices.input-form');
    }
    public function showInvoices()
    {
        // Show all invoices with current allocation status
        $invoices = Invoice::orderBy('invoice_due_date', 'asc')->get();
        
        return view('invoices.index', [
            'invoices' => $invoices,
        ]);
    }

     public function allocate(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'unallocated_amount' => 'required|numeric|min:0',
        ]);

        $unallocatedAmount = $validated['unallocated_amount'];
        
        // Get invoices sorted by due date
        $invoices = Invoice::orderBy('invoice_due_date')->get();
        
        // Perform allocation
        $result = $this->performAllocation($invoices, $unallocatedAmount);
        
        return view('invoices.allocation-result', $result);
    }

     private function performAllocation($invoices, $unallocatedAmount)
    {
        $remainingAmount = $unallocatedAmount;
        $allocatedInvoices = [];
        $totalAllocated = 0;
        $totalAdjusted = 0;

        foreach ($invoices as $invoice) {
            $allocatedAmount = 0;
            $adjustedAmount = 0;
            $invoiceBalance = 0;
            $finalPay = '✗';

            if ($remainingAmount >= $invoice->accepted_amount) {
               
                $allocatedAmount = $invoice->accepted_amount;
                $adjustedAmount = $invoice->invoice_amount - $invoice->accepted_amount;
                $invoiceBalance = 0;
                $finalPay = '✓';
                $remainingAmount -= $allocatedAmount;
            } elseif ($remainingAmount > 0) {
                // Unallocated Amount < Accepted Amount
                $allocatedAmount = $remainingAmount;
                $adjustedAmount = 0;
                $invoiceBalance = $invoice->invoice_amount - $allocatedAmount;
                $finalPay = '✗';
                $remainingAmount = 0;
            } else {
                // No remaining amount
                $allocatedAmount = 0;
                $adjustedAmount = 0;
                $invoiceBalance = $invoice->invoice_amount;
                $finalPay = '✗';
            }

            $totalAllocated += $allocatedAmount;
            $totalAdjusted += $adjustedAmount;

            $allocatedInvoices[] = [
                'invoice_number' => $invoice->invoice_number,
                'invoice_amount' => $invoice->invoice_amount,
                'accepted_amount' => $invoice->accepted_amount,
                'invoice_due_date' => Carbon::parse($invoice->invoice_due_date)->format('d-m-Y'),
                'allocated_amount' => $allocatedAmount,
                'adjusted_amount' => $adjustedAmount,
                'invoice_balance' => $invoiceBalance,
                'final_pay' => $finalPay,
            ];
        }

        return [
            'invoices' => $allocatedInvoices,
            'initial_amount' => $unallocatedAmount,
            'remaining_amount' => $remainingAmount,
            'total_allocated' => $totalAllocated,
            'total_adjusted' => $totalAdjusted,
            'total_invoices' => count($invoices),
            'fully_paid' => count(array_filter($allocatedInvoices, fn($inv) => $inv['final_pay'] === '✓')),
            'partially_paid' => count(array_filter($allocatedInvoices, fn($inv) => 
                $inv['final_pay'] === '✗' && $inv['allocated_amount'] > 0
            )),
        ];
    }
}
