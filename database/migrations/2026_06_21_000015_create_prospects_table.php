<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('prospects', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code', 10)->unique();
            $table->string('name1', 40)->nullable();
            $table->string('address1_line1', 40)->nullable();
            $table->string('address1_line2', 40)->nullable();
            $table->string('city1', 25)->nullable();
            $table->string('zip1', 8)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('name2', 40)->nullable();
            $table->string('address2_line1', 40)->nullable();
            $table->string('address2_line2', 40)->nullable();
            $table->string('city2', 25)->nullable();
            $table->string('zip2', 8)->nullable();
            $table->string('contact_person1', 20)->nullable();
            $table->string('position1', 15)->nullable();
            $table->string('contact_person2', 20)->nullable();
            $table->string('position2', 15)->nullable();
            $table->string('contact_person3', 20)->nullable();
            $table->string('position3', 15)->nullable();
            $table->string('sales_code', 10)->nullable();
            $table->string('npwp', 16)->nullable();
            $table->string('product1', 10)->nullable();
            $table->string('product2', 10)->nullable();
            $table->string('product3', 10)->nullable();
            $table->date('last_visit_date')->nullable();
            $table->date('registration_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('prospects'); }
};
