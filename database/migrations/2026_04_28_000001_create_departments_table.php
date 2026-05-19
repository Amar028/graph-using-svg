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
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->foreignId('parent_id')->nullable()->constrained('departments')->onDelete('cascade');
            $table->string('permission_path');
            $table->string('type')->default('Services/Others');
            $table->boolean('is_leaf')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamp('hidden_at')->nullable();
            $table->timestamps();

            $table->index('permission_path');
            $table->index(['parent_id', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};