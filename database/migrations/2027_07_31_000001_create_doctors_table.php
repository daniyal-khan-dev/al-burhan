<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('specialization');
            $table->string('image')->nullable();
            $table->string('tone', 20)->default('red');
            $table->decimal('rating', 3, 1)->default(5.0);
            $table->text('schedule')->nullable();
            $table->string('availability')->default('Available Today');
            $table->enum('status', ['1', '2'])->default('1');
            $table->string('added_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
