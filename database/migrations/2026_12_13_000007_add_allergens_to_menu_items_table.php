<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('menu_items') && ! Schema::hasColumn('menu_items', 'allergens')) {
            Schema::table('menu_items', function (Blueprint $table) {
                $table->string('allergens')->nullable()->after('badge');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('menu_items') && Schema::hasColumn('menu_items', 'allergens')) {
            Schema::table('menu_items', function (Blueprint $table) {
                $table->dropColumn('allergens');
            });
        }
    }
};
