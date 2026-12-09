<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const RENAMES = [
        'Secretariado' => 'Secretariado Ejecutivo',
        'Diseño Gráfico' => 'Diseño Publicitario',
    ];

    public function up(): void
    {
        foreach (self::RENAMES as $old => $new) {
            DB::table('users')->where('specialty', $old)->update(['specialty' => $new]);
            DB::table('offers')->where('specialty', $old)->update(['specialty' => $new]);
        }
    }

    public function down(): void
    {
        foreach (self::RENAMES as $old => $new) {
            DB::table('users')->where('specialty', $new)->update(['specialty' => $old]);
            DB::table('offers')->where('specialty', $new)->update(['specialty' => $old]);
        }
    }
};