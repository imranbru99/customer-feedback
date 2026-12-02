<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedback_notes', function (Blueprint $table) {
            $table->id();
            $table->string('customer');
            $table->text('said')->nullable();
            $table->unsignedInteger('score')->default(0);
            $table->boolean('replied')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback_notes');
    }
};
