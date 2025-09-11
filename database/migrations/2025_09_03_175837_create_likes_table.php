<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Pehle agar column hai, to usko manually DB se drop karo
            // phir ye migration run karo

            if (!Schema::hasColumn('users', 'is_approved')) {
                // 0 = Pending, 1 = Approved, 2 = Disapproved
                $table->tinyInteger('is_approved')
                      ->default(0)
                      ->after('email')
                      ->comment('0 = Pending, 1 = Approved, 2 = Disapproved');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'is_approved')) {
                $table->dropColumn('is_approved');
            }
        });
    }
};
