<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('average_cost_snapshots', function (Blueprint $table) {
            $table->id();
            $table->string('period', 6);          // YYYYMM
            $table->string('part_number', 20);
            $table->decimal('quantity', 10, 4)->default(0);
            $table->decimal('unit_cost', 13, 2)->default(0);
            $table->timestamps();

            $table->unique(['period', 'part_number']);
            $table->index('period');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('average_cost_snapshots');
    }
};
