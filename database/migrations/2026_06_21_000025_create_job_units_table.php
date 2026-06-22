<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('job_units', function (Blueprint $table) {
            $table->id();
            $table->string('job_number', 10);
            $table->string('job_type', 1)->nullable();
            $table->integer('unit_number');
            $table->string('status', 1)->default('W');
            $table->string('operation_code', 10)->nullable();
            $table->string('operation_description', 100)->nullable();
            $table->date('last_operation_date')->nullable();
            $table->time('last_operation_time')->nullable();
            $table->date('finish_date')->nullable();
            $table->date('actual_delivery_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['job_number', 'job_type', 'unit_number']);
        });
    }
    public function down(): void { Schema::dropIfExists('job_units'); }
};
