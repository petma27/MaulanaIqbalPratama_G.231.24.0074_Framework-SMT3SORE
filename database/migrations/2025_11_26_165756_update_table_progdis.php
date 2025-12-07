<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('progdis', function (Blueprint $table) {
            // Mengubah nama kolom 'id' menjadi 'id_progdi'
            $table->renameColumn('id', 'id_progdi');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('progdis', function (Blueprint $table) {
            // Membalikkan perubahan: Mengubah 'id_progdi' kembali menjadi 'id'
            $table->renameColumn('id_progdi', 'id');
        });
    }
};