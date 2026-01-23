<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('barbershop_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barbershop_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role')->default('manager');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['barbershop_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barbershop_users');
    }
};
