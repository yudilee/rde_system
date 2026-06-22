<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Add period_close_status column to track which periods are closed
        Schema::create('period_closings', function (Blueprint $table) {
            $table->id();
            $table->string('period', 6)->unique();          // YYYYMM
            $table->enum('status', ['open', 'calculating', 'calculated', 'closed'])->default('open');
            $table->json('calculation_errors')->nullable();  // errors from FIFO calc
            $table->integer('transactions_processed')->default(0);
            $table->timestamp('calculated_at')->nullable();
            $table->unsignedBigInteger('calculated_by')->nullable();
            $table->timestamp('closed_at')->nullable();
            $table->unsignedBigInteger('closed_by')->nullable();
            $table->timestamps();
        });

        // Seed the CLOSED_PERIOD constant if not already present
        $exists = DB::table('constants')
            ->where('type', 'SYS')
            ->where('code', 'CLOSED_PERIOD')
            ->exists();

        if (! $exists) {
            DB::table('constants')->insert([
                'type'        => 'SYS',
                'code'        => 'CLOSED_PERIOD',
                'char_value'  => '000000',   // means nothing is locked yet
                'description' => 'Last closed accounting period (YYYYMM)',
                'notes'       => 'Transactions on or before this period are locked. Set by Period Closing process.',
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('period_closings');
        DB::table('constants')
            ->where('type', 'SYS')
            ->where('code', 'CLOSED_PERIOD')
            ->delete();
    }
};
