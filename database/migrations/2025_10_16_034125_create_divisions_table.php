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
        Schema::create('divisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('weight_class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('belt_group_id')->constrained()->cascadeOnDelete();
            $table->enum('gender', ['male', 'female']);
            $table->timestamps();

            $table->unique(['weight_class_id', 'belt_group_id', 'gender'], 'unique_division');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('divisions');
    }
};
