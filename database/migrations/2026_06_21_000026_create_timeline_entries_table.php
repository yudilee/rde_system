<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('timeline_entries', function (Blueprint $table) {
            $table->id();
            $table->morphs('timelineable');
            $table->foreignId('user_id')->constrained();
            $table->string('type'); // comment, note, system_log, status_change, attachment
            $table->text('content')->nullable();
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->string('file_mime', 100)->nullable();
            $table->integer('file_size')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('timeline_entries'); }
};
