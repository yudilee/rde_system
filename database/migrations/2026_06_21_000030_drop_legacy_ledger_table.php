<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('ledger');
    }

    public function down(): void
    {
        // Intentionally empty — singular 'ledger' table is legacy and unused
    }
};
