<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('schedule_templates', function (Blueprint $table) {
            $table->id();
            $table->string('sequence_code', 4)->nullable();
            $table->integer('sequence_number')->nullable();
            $table->string('job_number', 10)->nullable();
            $table->string('job_type', 1)->nullable();
            $table->integer('job_unit')->nullable();
            $table->string('operation_code', 10)->nullable();
            $table->date('work_date')->nullable();
            $table->decimal('work_hours', 6, 2)->default(0);
            $table->time('start_time')->nullable();
            $table->time('stop_time')->nullable();
            $table->string('status', 1)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('schedule_templates'); }
};
