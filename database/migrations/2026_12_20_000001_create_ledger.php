<?php

use App\Services\Ledger;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('colocation_user', fn (Blueprint $t) => $t->unique(['colocation_id', 'user_id']));
        Schema::create('expense_shares', function (Blueprint $t) {
            $t->foreignId('expense_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->unsignedBigInteger('cents');
            $t->primary(['expense_id', 'user_id']);
        });
        Schema::create('repayments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('colocation_id')->constrained()->cascadeOnDelete();
            $t->foreignId('sender_id')->constrained('users')->restrictOnDelete();
            $t->foreignId('recipient_id')->constrained('users')->restrictOnDelete();
            $t->unsignedBigInteger('cents');
            $t->timestamps();
        });
        foreach (DB::table('expenses')->lazyById() as $expense) {
            $people = DB::table('colocation_user')->where('colocation_id', $expense->colocation_id)
                ->where(fn ($q) => $q->whereNull('created_at')->orWhere('created_at', '<=', $expense->created_at)->orWhere('user_id', $expense->user_id))
                ->pluck('user_id')->all();
            foreach (Ledger::split(Ledger::cents($expense->amount), $people) as $id => $amount) {
                DB::table('expense_shares')->insert(['expense_id' => $expense->id, 'user_id' => $id, 'cents' => $amount]);
            }
        }
        foreach (['Courses', 'Loyer', 'Énergie', 'Internet', 'Entretien', 'Autres'] as $label) {
            if (! DB::table('categories')->where('name', $label)->exists()) {
                DB::table('categories')->insert(['name' => $label, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('repayments');
        Schema::dropIfExists('expense_shares');
        Schema::table('colocation_user', fn (Blueprint $t) => $t->dropUnique(['colocation_id', 'user_id']));
    }
};
