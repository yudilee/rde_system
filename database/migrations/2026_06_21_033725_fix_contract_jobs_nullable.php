<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contract_jobs', function (Blueprint $table) {
            $table->string('job_description_code', 9)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('contract_jobs', function (Blueprint $table) {
            $table->string('job_description_code', 9)->nullable(false)->change();
        });
    }
};
