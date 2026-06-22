<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('giro_out', function (Blueprint $table) {
            $table->id();
            $table->string('buku_code', 10)->nullable();
            $table->string('nomor_urut', 20)->nullable();
            $table->string('account1', 10)->nullable();
            $table->string('account2', 10)->nullable();
            $table->date('entry_date')->nullable();
            $table->decimal('amount', 14, 2)->default(0);
            $table->text('description')->nullable();
            $table->boolean('is_debet')->default(false);
            $table->string('cancel_code', 1)->nullable();
            $table->date('cancel_date')->nullable();
            $table->integer('print_count')->default(0);
            $table->decimal('memo1', 14, 2)->default(0);
            $table->decimal('memo2', 14, 2)->default(0);
            $table->decimal('memo3', 14, 2)->default(0);
            $table->decimal('memo4', 14, 2)->default(0);
            $table->decimal('memo5', 14, 2)->default(0);
            $table->decimal('memo6', 14, 2)->default(0);
            $table->decimal('memo7', 14, 2)->default(0);
            $table->string('cmemo1', 50)->nullable();
            $table->string('cmemo2', 50)->nullable();
            $table->string('cmemo3', 50)->nullable();
            $table->string('cmemo4', 50)->nullable();
            $table->string('cmemo5', 50)->nullable();
            $table->string('cmemo6', 50)->nullable();
            $table->string('cmemo7', 50)->nullable();
            $table->text('notes')->nullable();
            $table->string('last_flag', 1)->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('giro_out'); }
};
