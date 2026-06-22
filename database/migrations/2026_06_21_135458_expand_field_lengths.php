<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // --- Parts ---
        Schema::table('parts', function (Blueprint $table) {
            $table->string('description', 100)->change();          // was 25
            $table->string('description_long')->nullable()->change(); // was TEXT, ensure nullable
            $table->string('part_number', 20)->change();           // was 10
            $table->string('location', 20)->nullable()->change();  // was 8
            $table->string('unit', 10)->nullable()->change();      // was 3
        });

        // --- Customers ---
        Schema::table('customers', function (Blueprint $table) {
            $table->string('name1', 80)->nullable()->change();             // was 40
            $table->string('name2', 80)->nullable()->change();
            $table->string('name3', 80)->nullable()->change();
            $table->string('address1_line1', 120)->nullable()->change();   // was 40
            $table->string('address1_line2', 120)->nullable()->change();
            $table->string('address2_line1', 120)->nullable()->change();
            $table->string('address2_line2', 120)->nullable()->change();
            $table->string('city1', 50)->nullable()->change();             // was 25
            $table->string('city2', 50)->nullable()->change();
            $table->string('contact_person1', 50)->nullable()->change();   // was 20
            $table->string('contact_person2', 50)->nullable()->change();
            $table->string('contact_person3', 50)->nullable()->change();
            $table->string('position1', 30)->nullable()->change();         // was 15
            $table->string('position2', 30)->nullable()->change();
            $table->string('position3', 30)->nullable()->change();
        });

        // --- Vendors ---
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('name', 80)->nullable()->change();              // was 25
            $table->string('address', 120)->nullable()->change();          // was 30
            $table->string('city', 50)->nullable()->change();              // was 20
        });

        // --- Job Orders ---
        Schema::table('job_orders', function (Blueprint $table) {
            $table->string('job_number', 15)->change();                    // was 5 — critical!
            $table->string('customer_name', 80)->nullable()->change();     // was 25
            $table->string('customer_name2', 80)->nullable()->change();
            $table->string('customer_address', 120)->nullable()->change(); // was 30
            $table->string('customer_address2', 120)->nullable()->change();
            $table->string('customer_city', 50)->nullable()->change();     // was 20
            $table->string('customer_city2', 50)->nullable()->change();
            $table->string('chassis', 50)->nullable()->change();           // was 25
        });

        // --- Contracts ---
        Schema::table('contracts', function (Blueprint $table) {
            $table->string('contract_name', 80)->nullable()->change();     // was 30
            $table->string('customer_name', 80)->nullable()->change();     // was 25
            $table->string('customer_name2', 80)->nullable()->change();
            $table->string('customer_address', 120)->nullable()->change();
            $table->string('customer_address2', 120)->nullable()->change();
            $table->string('customer_city', 50)->nullable()->change();
            $table->string('customer_city2', 50)->nullable()->change();
        });

        // --- Transaction Details ---
        Schema::table('transaction_details', function (Blueprint $table) {
            $table->string('description', 100)->nullable()->change();      // was 25
            $table->string('job_number', 15)->nullable()->change();        // was 5
            $table->string('part_number', 20)->nullable()->change();       // was 10
        });

        // --- Transaction Headers ---
        Schema::table('transaction_headers', function (Blueprint $table) {
            $table->string('voucher_number', 20)->change();                // was 10
        });

        // --- Purchase Requisitions ---
        Schema::table('purchase_requisitions', function (Blueprint $table) {
            $table->string('job_number', 15)->nullable()->change();
            $table->string('part_number', 20)->nullable()->change();
            $table->string('description', 100)->nullable()->change();      // was 25
        });

        // --- Job Descriptions ---
        Schema::table('job_descriptions', function (Blueprint $table) {
            $table->string('description', 100)->nullable()->change();      // was 25
        });

        // --- Employees ---
        Schema::table('employees', function (Blueprint $table) {
            $table->string('name', 80)->nullable()->change();              // was 25
            $table->string('job_title', 80)->nullable()->change();         // was 25
        });
    }

    public function down(): void
    {
        // Reverting field lengths would truncate data — intentionally left as no-op.
        // To revert, restore from backup before running this migration.
    }
};
