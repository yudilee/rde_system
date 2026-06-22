<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('time_records', function (Blueprint $table) {
            $table->unsignedBigInteger('employee_id')->nullable()->after('employee_code');
            $table->decimal('rate_at_time', 10, 2)->default(0)->after('stop_time');
            $table->decimal('labor_cost', 13, 2)->default(0)->after('rate_at_time');

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('time_records', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
            $table->dropColumn(['employee_id', 'rate_at_time', 'labor_cost']);
        });
    }
};
