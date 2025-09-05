<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
      Schema::create('posts', function (Blueprint $table) {
    $table->id();

    // jis user (author) ne post create ki, uska id
    $table->foreignId('user_id')
          ->constrained()          // references `id` on `users` table
          ->onDelete('cascade');   // agar user delete hua to posts bhi delete

    $table->string('title');       // post ka title
    $table->text('content');       // post ka content / body

    $table->string('category')->nullable(); // category ka naam (optional)

    // featured ya non-featured post
    $table->enum('type', ['featured', 'nonfeatured'])
          ->default('nonfeatured');

    // jab tak admin approve na kare, false rahega
    $table->boolean('is_approved')->default(false);

    $table->timestamps();          // created_at, updated_at
});
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
