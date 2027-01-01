<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Tambahkan nomor peserta.
        Schema::table('match_participants', function (Blueprint $table) {
            $table->unsignedSmallInteger('participant_number')
                ->nullable()
                ->after('corner');
        });

        // 2. Buat index pengganti sebelum menghapus index lama.
        // Index ini juga dapat mendukung foreign key match_id.
        Schema::table('match_participants', function (Blueprint $table) {
            $table->unique(
                ['match_id', 'participant_number'],
                'match_participants_match_participant_unique'
            );
        });

        // 3. Berikan nomor kepada peserta lama.
        DB::table('match_participants')
            ->where('corner', 'red')
            ->update(['participant_number' => 1]);

        DB::table('match_participants')
            ->where('corner', 'blue')
            ->update(['participant_number' => 2]);

        // 4. Hapus index lama setelah index pengganti tersedia.
        Schema::table('match_participants', function (Blueprint $table) {
            $table->dropUnique(
                'match_participants_match_id_corner_unique'
            );
        });
    }

    public function down(): void
    {
        // Pulihkan index lama terlebih dahulu.
        Schema::table('match_participants', function (Blueprint $table) {
            $table->unique(
                ['match_id', 'corner'],
                'match_participants_match_id_corner_unique'
            );
        });

        Schema::table('match_participants', function (Blueprint $table) {
            $table->dropUnique(
                'match_participants_match_participant_unique'
            );

            $table->dropColumn('participant_number');
        });
    }
};
