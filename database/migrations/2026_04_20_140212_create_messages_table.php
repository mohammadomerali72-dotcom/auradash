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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            // User ID: Jis user ne chat ki hai (Auth)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Chat Content: User ka sawal aur AI ka jawab
            $table->text('user_message'); 
            $table->text('ai_response');
            
            $table->timestamps(); // Created_at aur Updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};