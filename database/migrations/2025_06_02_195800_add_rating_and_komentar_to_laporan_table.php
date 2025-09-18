<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRatingAndKomentarToLaporanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
{
    Schema::table('laporan', function (Blueprint $table) {
        $table->tinyInteger('rating')->nullable()->after('status');
        $table->text('komentar')->nullable()->after('rating');
    });
}

public function down()
{
    Schema::table('laporan', function (Blueprint $table) {
        $table->dropColumn(['rating', 'komentar']);
    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    
}
