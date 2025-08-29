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
        Schema::create('google_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // Link with main users table

            // Google account details
            $table->string('google_id')->unique();
            $table->string('given_name')->nullable();
            $table->string('family_name')->nullable();
            $table->string('picture')->nullable();
            $table->boolean('email_verified')->default(false);
            $table->string('token')->nullable();
            $table->integer('expires_in')->nullable();
            $table->string('scopes')->nullable();

            $table->timestamps();

            // Foreign key relation with users table
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('google_users');
    }
};
