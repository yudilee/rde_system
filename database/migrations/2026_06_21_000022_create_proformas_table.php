<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('proformas', function (Blueprint $table) {
            $table->id();
            $table->string('proforma_number', 10)->unique();
            $table->string('job_description_code', 10)->nullable();
            $table->string('price_unit', 10)->nullable();
            $table->integer('num_units')->nullable();
            $table->string('status', 1)->nullable();
            $table->decimal('total_sparepart', 14, 2)->default(0);
            $table->decimal('total_labor', 14, 2)->default(0);
            $table->decimal('total_overhead', 14, 2)->default(0);
            $table->decimal('total_profit', 14, 2)->default(0);
            $table->decimal('grand_total', 14, 2)->default(0);
            $table->string('job_number', 10)->nullable();
            $table->string('job_type', 1)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('proformas'); }
};
