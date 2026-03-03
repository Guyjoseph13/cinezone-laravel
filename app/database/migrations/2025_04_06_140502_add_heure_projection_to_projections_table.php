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
        Schema::table('projections', function (Blueprint $table) {
            if (!Schema::hasColumn('projections', 'heure_projection')) {
                Schema::table('projections', function (Blueprint $table) {
                    $table->time('heure_projection')->after('date_projection');
                });
            }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projections', function (Blueprint $table) {
            $table->dropColumn('heure_projection');
        });
    }
};
