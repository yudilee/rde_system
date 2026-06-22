<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. routings
        Schema::create('routings', function (Blueprint $table) {
            $table->id();
            $table->string('routing_code', 20)->unique();
            $table->string('routing_name', 100);
            $table->string('job_code', 20)->nullable();
            $table->timestamps();
        });

        // 2. routing_operations
        Schema::create('routing_operations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('routing_id');
            $table->integer('sequence_no');
            $table->string('stage_code', 20); // links to production_stages
            $table->string('operation_name', 100);
            $table->decimal('planned_hours', 6, 2)->default(0);
            $table->string('department', 50)->nullable();
            $table->timestamps();

            $table->foreign('routing_id')->references('id')->on('routings')->onDelete('cascade');
        });

        // 3. bom_headers
        Schema::create('bom_headers', function (Blueprint $table) {
            $table->id();
            $table->string('bom_code', 30)->unique();
            $table->string('bom_name', 100);
            $table->enum('bom_type', ['manufactured', 'semi_finished', 'phantom', 'purchased'])->default('manufactured');
            $table->string('job_code', 20)->nullable(); // links to job_descriptions.job_code
            $table->string('vehicle_type', 50)->nullable();
            $table->string('body_variant', 50)->nullable();
            $table->integer('revision')->default(1);
            $table->enum('status', ['draft', 'active', 'obsolete'])->default('draft');
            $table->date('effective_from')->nullable();
            $table->date('effective_to')->nullable();
            $table->unsignedBigInteger('routing_id')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('routing_id')->references('id')->on('routings')->onDelete('set null');
        });

        // 4. bom_lines
        Schema::create('bom_lines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bom_id');
            $table->unsignedBigInteger('parent_line_id')->nullable();
            $table->unsignedBigInteger('child_bom_id')->nullable();
            $table->integer('line_number');
            $table->enum('component_type', ['part', 'sub_bom', 'phantom'])->default('part');
            $table->string('part_number', 20)->nullable();
            $table->string('description', 100)->nullable();
            $table->decimal('quantity', 10, 4);
            $table->string('unit', 10)->nullable();
            $table->string('stage_code', 20)->nullable();
            $table->string('material_group', 10)->nullable();
            $table->decimal('scrap_factor', 5, 4)->default(0);
            $table->boolean('is_optional')->default(false);
            $table->boolean('is_configurable')->default(false);
            $table->unsignedBigInteger('substitute_for_id')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('bom_id')->references('id')->on('bom_headers')->onDelete('cascade');
            $table->foreign('parent_line_id')->references('id')->on('bom_lines')->onDelete('cascade');
            $table->foreign('child_bom_id')->references('id')->on('bom_headers')->onDelete('set null');
            $table->foreign('substitute_for_id')->references('id')->on('bom_lines')->onDelete('set null');
        });

        // 5. bom_revisions
        Schema::create('bom_revisions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bom_id');
            $table->integer('revision_number');
            $table->unsignedBigInteger('changed_by')->nullable();
            $table->string('change_summary', 255);
            $table->json('changes_json')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->foreign('bom_id')->references('id')->on('bom_headers')->onDelete('cascade');
        });

        // 6. stock_reservations
        Schema::create('stock_reservations', function (Blueprint $table) {
            $table->id();
            $table->string('part_number', 20);
            $table->string('job_number', 10);
            $table->integer('job_unit')->default(1);
            $table->decimal('quantity_reserved', 10, 4);
            $table->decimal('quantity_issued', 10, 4)->default(0);
            $table->enum('status', ['reserved', 'partially_issued', 'issued', 'cancelled'])->default('reserved');
            $table->timestamp('reserved_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['part_number', 'job_number', 'job_unit']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_reservations');
        Schema::dropIfExists('bom_revisions');
        Schema::dropIfExists('bom_lines');
        Schema::dropIfExists('bom_headers');
        Schema::dropIfExists('routing_operations');
        Schema::dropIfExists('routings');
    }
};
