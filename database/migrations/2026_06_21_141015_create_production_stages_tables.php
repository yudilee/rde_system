<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. production_stages
        Schema::create('production_stages', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 100);
            $table->integer('sequence')->default(0);
            $table->string('color', 7)->default('#3B82F6'); // HEX color (e.g. #3B82F6)
            $table->string('department', 50)->nullable();
            $table->boolean('is_start')->default(false);
            $table->boolean('is_terminal')->default(false);
            $table->enum('stage_type', ['in_progress', 'qc', 'waiting', 'completed'])->default('in_progress');
            $table->integer('planned_days')->default(0); // SLA days
            $table->json('notify_roles')->nullable();
            $table->timestamps();
        });

        // 2. production_stage_transitions
        Schema::create('production_stage_transitions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('from_stage_id');
            $table->unsignedBigInteger('to_stage_id');
            $table->string('transition_name', 100);
            $table->string('required_role', 50)->nullable();
            $table->boolean('requires_checklist')->default(false);
            $table->timestamps();

            $table->foreign('from_stage_id')->references('id')->on('production_stages')->onDelete('cascade');
            $table->foreign('to_stage_id')->references('id')->on('production_stages')->onDelete('cascade');
        });

        // 3. stage_checklists
        Schema::create('stage_checklists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transition_id');
            $table->string('item_text', 200);
            $table->boolean('is_mandatory')->default(true);
            $table->integer('sequence')->default(0);
            $table->timestamps();

            $table->foreign('transition_id')->references('id')->on('production_stage_transitions')->onDelete('cascade');
        });

        // 4. Modify job_units
        Schema::table('job_units', function (Blueprint $table) {
            $table->unsignedBigInteger('stage_id')->nullable()->after('status');
            $table->timestamp('stage_entered_at')->nullable()->after('stage_id');
            $table->date('planned_completion_date')->nullable()->after('stage_entered_at');
            $table->decimal('actual_hours_in_stage', 6, 2)->default(0)->after('planned_completion_date');

            $table->foreign('stage_id')->references('id')->on('production_stages')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('job_units', function (Blueprint $table) {
            $table->dropForeign(['stage_id']);
            $table->dropColumn(['stage_id', 'stage_entered_at', 'planned_completion_date', 'actual_hours_in_stage']);
        });

        Schema::dropIfExists('stage_checklists');
        Schema::dropIfExists('production_stage_transitions');
        Schema::dropIfExists('production_stages');
    }
};
