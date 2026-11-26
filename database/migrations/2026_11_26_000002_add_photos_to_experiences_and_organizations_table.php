<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('experiences', function (Blueprint $table) {
            if (!Schema::hasColumn('experiences', 'photo_path')) {
                $table->string('photo_path')->nullable()->after('description');
            }
            if (!Schema::hasColumn('experiences', 'documentation_photos')) {
                $table->json('documentation_photos')->nullable()->after('photo_path');
            }
        });

        Schema::table('organizations', function (Blueprint $table) {
            if (!Schema::hasColumn('organizations', 'photo_path')) {
                $table->string('photo_path')->nullable()->after('description');
            }
            if (!Schema::hasColumn('organizations', 'documentation_photos')) {
                $table->json('documentation_photos')->nullable()->after('photo_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('experiences', function (Blueprint $table) {
            $table->dropColumn(['photo_path', 'documentation_photos']);
        });

        Schema::table('organizations', function (Blueprint $table) {
            $table->dropColumn(['photo_path', 'documentation_photos']);
        });
    }
};
