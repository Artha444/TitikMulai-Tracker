<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('habits', function (Blueprint $table) {
            // Menyimpan hari sebagai JSON Array (misal: '["Mon", "Wed", "Fri"]')
            $table->json('recurrence_days')->nullable()->after('description');
        });
    }

    public function down()
    {
        Schema::table('habits', function (Blueprint $table) {
            $table->dropColumn('recurrence_days');
        });
    }
};