<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('proforma_materials', function (Blueprint $table) {
            $table->id();
            $table->string('proforma_number', 10)->nullable();
            $table->string('part_number', 10)->nullable();
            $table->string('description', 100)->nullable();
            $table->decimal('quantity', 12, 2)->default(0);
            $table->decimal('unit_price', 14, 2)->default(0);
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('proforma_materials'); }
};
