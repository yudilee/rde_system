<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('ledgers', function (Blueprint $table) {
            $table->id();
            $table->string('account_code', 10)->nullable();
            $table->string('description', 100)->nullable();
            $table->string('reference', 20)->nullable();
            $table->string('reference_date', 10)->nullable();
            $table->decimal('amount', 14, 2)->default(0);
            $table->integer('transaction_id')->nullable();
            $table->string('area', 10)->nullable();
            $table->string('fact', 10)->nullable();
            $table->boolean('corrected')->default(false);
            $table->string('flag', 1)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('ledgers'); }
};
