<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('account_mappings', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_type', 2);
            $table->string('account_code', 10)->nullable();
            $table->string('description', 100)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('account_mappings'); }
};
