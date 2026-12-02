<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('note_stencils', function (Blueprint $table) {
            $table->id();
            $table->string('stencil');
            $table->text('prompts')->nullable();
            $table->boolean('default_on')->default(false);
            $table->string('used_for');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('note_stencils');
    }
};
