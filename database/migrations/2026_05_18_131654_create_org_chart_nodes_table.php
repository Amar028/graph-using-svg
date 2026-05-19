<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('org_chart_nodes', function (Blueprint $table) {
            $table->id();
            // Parent ID relationship (self-referential)
            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('org_chart_nodes')
                  ->onDelete('cascade');
            
            // Node Type relationship (styles)
            $table->foreignId('node_type_id')
                  ->nullable()
                  ->constrained('org_chart_node_types')
                  ->onDelete('set null');

            $table->string('name');
            $table->string('slug');
            $table->string('side')->nullable(); // "left" or "right"
            $table->string('direction')->default('vertical'); // "horizontal" or "vertical"
            $table->boolean('is_leaf')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('org_chart_nodes');
    }
};
