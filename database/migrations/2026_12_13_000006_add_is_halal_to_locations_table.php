<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('locations') && ! Schema::hasColumn('locations', 'is_halal')) {
            Schema::table('locations', function (Blueprint $table) {
                $table->boolean('is_halal')->default(false)->after('is_flagship');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('locations') && Schema::hasColumn('locations', 'is_halal')) {
            Schema::table('locations', function (Blueprint $table) {
                $table->dropColumn('is_halal');
            });
        }
    }
};
