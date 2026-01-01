<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->decimal('invoice_amount', 10, 2);
            $table->decimal('accepted_amount', 10, 2);
            $table->decimal('accepted_pp_amount', 10, 2)->nullable();
            $table->date('invoice_due_date');
            $table->decimal('allocated_amount', 10, 2)->default(0);
            $table->decimal('adjusted_amount', 10, 2)->default(0);
            $table->decimal('invoice_balance', 10, 2)->default(0);
            $table->boolean('final_pay')->default(false);           
            $table->timestamp('allocated_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('invoices');
    }
};
