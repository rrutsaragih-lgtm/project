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
    Schema::table('detail_laporans', function (Blueprint $table) {
        $table->integer('jumlah_terlambat')->default(0)->after('jumlah_sakit');
    });
}
};
