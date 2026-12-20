<?php

namespace App\Services;

use App\Models\Colocation;
use Illuminate\Support\Facades\DB;

class Ledger
{
    public static function format(int $cents): string
    {
        return number_format($cents / 100, 2, ',', ' ').' DH';
    }

    public static function cents(string $value): int
    {
        if (! preg_match('/^\d{1,8}(\.\d{1,2})?$/D', $value)) {
            throw new \InvalidArgumentException('Montant incorrect');
        }
        [$units,$decimal] = array_pad(explode('.', $value), 2, '');

        return (int) $units * 100 + (int) str_pad($decimal, 2, '0');
    }

    public static function split(int $amount, array $members): array
    {
        $members = array_values(array_unique($members));
        sort($members, SORT_NUMERIC);
        $size = count($members);
        if (! $size || $amount < 1) {
            throw new \InvalidArgumentException('Dépense ou participants invalides');
        }
        $shares = [];
        foreach ($members as $i => $member) {
            $shares[$member] = intdiv($amount, $size) + (int) ($i < $amount % $size);
        }

        return $shares;
    }

    public function record(Colocation $home, array $fields)
    {
        return DB::transaction(function () use ($home, $fields) {
            $members = $home->members()->pluck('users.id')->all();
            abort_unless(in_array($fields['user_id'], $members), 422);
            $expense = $home->expenses()->create($fields);
            foreach (self::split(self::cents($fields['amount']), $members) as $id => $amount) {
                DB::table('expense_shares')->insert(['expense_id' => $expense->id, 'user_id' => $id, 'cents' => $amount]);
            }

            return $expense;
        });
    }

    public function balances(Colocation $home): array
    {
        $balances = array_fill_keys($home->members->modelKeys(), 0);
        foreach ($home->expenses()->select('user_id', 'amount')->cursor() as $expense) {
            $balances[$expense->user_id] += self::cents($expense->amount);
        }
        $shares = DB::table('expense_shares')->join('expenses', 'expenses.id', '=', 'expense_shares.expense_id')
            ->where('colocation_id', $home->id)->groupBy('expense_shares.user_id')
            ->selectRaw('expense_shares.user_id as member, SUM(cents) as owed')->get();
        foreach ($shares as $share) {
            $balances[$share->member] -= $share->owed;
        }
        foreach (DB::table('repayments')->where('colocation_id', $home->id)->cursor() as $payment) {
            $balances[$payment->sender_id] += $payment->cents;
            $balances[$payment->recipient_id] -= $payment->cents;
        }

        return $balances;
    }

    public static function suggestions(array $balances): array
    {
        if (array_sum($balances) !== 0) {
            throw new \LogicException('Soldes incohérents');
        }
        $result = [];
        while ($balances && max($balances) > 0) {
            $from = array_search(min($balances), $balances);
            $to = array_search(max($balances), $balances);
            $amount = min(-$balances[$from], $balances[$to]);
            $balances[$from] += $amount;
            $balances[$to] -= $amount;
            $result[] = compact('from','to','amount');
        }

        return $result;
    }
}
