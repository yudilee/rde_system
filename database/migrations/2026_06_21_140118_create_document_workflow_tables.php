<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // -------------------------------------------------------
        // document_transitions — full audit trail of every state change
        // -------------------------------------------------------
        Schema::create('document_transitions', function (Blueprint $table) {
            $table->id();
            $table->string('document_type', 80);     // e.g. App\Models\JobOrder
            $table->unsignedBigInteger('document_id');
            $table->string('from_state', 30)->nullable();
            $table->string('to_state', 30);
            $table->string('transition_name', 60)->nullable(); // e.g. "Confirm Order"
            $table->unsignedBigInteger('transitioned_by')->nullable(); // user_id
            $table->text('reason')->nullable();
            $table->json('metadata')->nullable();     // any extra context
            $table->timestamps();

            $table->index(['document_type', 'document_id']);
            $table->index('document_type');
        });

        // -------------------------------------------------------
        // document_links — directed graph of related documents
        // -------------------------------------------------------
        Schema::create('document_links', function (Blueprint $table) {
            $table->id();
            $table->string('from_type', 80);
            $table->unsignedBigInteger('from_id');
            $table->string('to_type', 80);
            $table->unsignedBigInteger('to_id');
            // link_type: 'source'=from created to, 'child'=parent-child, 'reference'=loose ref
            $table->string('link_type', 20)->default('source');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['from_type', 'from_id']);
            $table->index(['to_type', 'to_id']);
            // Prevent duplicate links
            $table->unique(['from_type', 'from_id', 'to_type', 'to_id', 'link_type'], 'doc_links_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_links');
        Schema::dropIfExists('document_transitions');
    }
};
