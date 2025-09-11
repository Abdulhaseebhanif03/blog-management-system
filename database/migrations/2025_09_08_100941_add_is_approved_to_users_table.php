<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // agar purani column hai to pehle drop karo
            if (Schema::hasColumn('users', 'is_approved')) {
                $table->dropColumn('is_approved');
            }

            // 0 = Pending, 1 = Approved, 2 = Disapproved
            $table->tinyInteger('is_approved')->default(0)->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_approved');
        });
    }
};
