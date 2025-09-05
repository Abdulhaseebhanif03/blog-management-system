<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('articles', function (Blueprint $table) {
        // Agar user_id already hai, dobara add mat karo
        if (!Schema::hasColumn('articles', 'status')) {
            $table->enum('status', ['draft', 'pending', 'published'])->default('draft');
        }
    });
}

public function down()
{
    Schema::table('articles', function (Blueprint $table) {
        $table->dropColumn('status');
    });
}

};
