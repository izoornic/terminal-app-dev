<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Opcija ECR (povezivanje sa kasom): HALK tabela je u koloni "dodatna usluga" vodi uz
 * Cashback i CNP, a halk:uvoz od te kolone pravi opcije TID-a.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (DB::table('terminal_acq_opcijas')->where('naziv', 'ECR')->exists()) {
            return;
        }

        DB::table('terminal_acq_opcijas')->insert([
            'naziv' => 'ECR',
            'opis' => 'Povezivanje sa kasom',
            'redosled' => (int) DB::table('terminal_acq_opcijas')->max('redosled') + 1,
            'aktivna' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('terminal_acq_opcijas')
            ->where('naziv', 'ECR')
            ->whereNotExists(fn ($veza) => $veza->selectRaw('1')
                ->from('terminal_acq_opcija_tid')
                ->whereColumn('terminal_acq_opcija_tid.terminal_acq_opcijaId', 'terminal_acq_opcijas.id'))
            ->delete();
    }
};
