<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('part_uom_conversions', function (Blueprint $table) {
            $table->id();
            $table->string('part_number', 20);
            $table->string('uom', 10);
            $table->decimal('conversion_factor', 12, 4);
            $table->timestamps();

            $table->unique(['part_number', 'uom']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('part_uom_conversions');
    }
};
