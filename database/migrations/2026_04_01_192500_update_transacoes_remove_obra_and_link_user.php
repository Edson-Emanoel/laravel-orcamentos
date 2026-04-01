<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transacoes', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('descricao')->constrained('users')->nullOnDelete();
        });

        $primeiroUsuarioId = DB::table('users')->min('id');

        if ($primeiroUsuarioId !== null) {
            DB::table('transacoes')
                ->whereNull('user_id')
                ->update(['user_id' => $primeiroUsuarioId]);
        }

        Schema::table('transacoes', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cliente_id');
            $table->dropConstrainedForeignId('obra_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transacoes', function (Blueprint $table) {
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->nullOnDelete();
            $table->foreignId('obra_id')->nullable()->constrained('obras')->nullOnDelete();
            $table->dropConstrainedForeignId('user_id');
        });
    }
};
