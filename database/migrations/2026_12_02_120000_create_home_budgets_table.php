<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_budgets', function (Blueprint $table) {
            $table->id();
            $table->string('month');
            $table->decimal('rent', 12, 2)->default(0);
            $table->decimal('food', 12, 2)->default(0);
            $table->decimal('left_over', 12, 2)->default(0);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_budgets');
    }
};
