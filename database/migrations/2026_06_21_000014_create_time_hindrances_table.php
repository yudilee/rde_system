<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('time_hindrances', function (Blueprint $table) {
            $table->id();
            $table->string('job_number', 10)->nullable();
            $table->string('job_type', 1)->nullable();
            $table->integer('job_unit')->nullable();
            $table->string('hindrance_code', 20)->nullable();
            $table->string('hindrance_description', 100)->nullable();
            $table->date('work_date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('stop_time')->nullable();
            $table->decimal('work_hours', 6, 2)->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('time_hindrances'); }
};
