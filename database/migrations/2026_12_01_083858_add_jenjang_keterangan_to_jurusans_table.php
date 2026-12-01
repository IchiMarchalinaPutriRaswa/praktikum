<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan kolom jenjang
        if (!Schema::hasColumn('jurusans', 'jenjang')) {
            Schema::table('jurusans', function (Blueprint $table) {
                $table->string('jenjang', 20)
                    ->nullable()
                    ->after('nama');
            });
        }

        // Menyesuaikan panjang kolom kode dan akreditasi
        Schema::table('jurusans', function (Blueprint $table) {
            $table->string('kode', 20)->change();

            $table->string('akreditasi', 20)
                ->nullable()
                ->change();
        });

        // Menambahkan kolom keterangan
        if (!Schema::hasColumn('jurusans', 'keterangan')) {
            Schema::table('jurusans', function (Blueprint $table) {
                $table->text('keterangan')
                    ->nullable()
                    ->after('akreditasi');
            });
        }
    }

    public function down(): void
    {
        $columns = [];

        if (Schema::hasColumn('jurusans', 'jenjang')) {
            $columns[] = 'jenjang';
        }

        if (Schema::hasColumn('jurusans', 'keterangan')) {
            $columns[] = 'keterangan';
        }

        if (!empty($columns)) {
            Schema::table('jurusans', function (Blueprint $table) use ($columns) {
                $table->dropColumn($columns);
            });
        }

        Schema::table('jurusans', function (Blueprint $table) {
            $table->string('kode', 5)->change();

            $table->string('akreditasi', 2)
                ->nullable()
                ->change();
        });
    }
};
