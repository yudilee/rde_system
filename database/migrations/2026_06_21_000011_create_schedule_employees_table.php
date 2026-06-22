<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('schedule_employees', function (Blueprint $table) {
            $table->id();
            $table->string('sequence_code', 4)->nullable();
            $table->integer('sequence_number')->nullable();
            $table->string('employee_code', 10)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('schedule_employees'); }
};
