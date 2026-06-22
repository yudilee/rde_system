<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('material_lists', function (Blueprint $table) {
            $table->id();
            $table->string('job_number', 10)->nullable();
            $table->string('job_type', 1)->nullable();
            $table->string('part_number', 20)->nullable();
            $table->decimal('quantity', 8, 2)->default(0);
            $table->string('voucher_number', 20)->nullable();
            $table->date('voucher_date')->nullable();
            $table->string('group_code', 10)->nullable();
            $table->string('status', 1)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('material_lists');
    }
};
