<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('loans', function (Blueprint $table) {
            if (!Schema::hasColumn('loans', 'tgl_kembali')) {
                $table->date('tgl_kembali')->nullable()->after('tgl_jatuh_tempo');
            }
            
            if (!Schema::hasColumn('loans', 'denda')) {
                $table->integer('denda')->default(0)->after('status');
            }
            
            if (!Schema::hasColumn('loans', 'status_denda')) {
                $table->enum('status_denda', ['lunas', 'belum_lunas'])->default('lunas')->after('denda');
            }
            
            if (!Schema::hasColumn('loans', 'petugas_id')) {
                $table->foreignId('petugas_id')->nullable()->constrained('users')->onDelete('set null')->after('user_id');
            }
        });
    }

    public function down()
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn(['tgl_kembali', 'denda', 'status_denda', 'petugas_id']);
        });
    }
};
