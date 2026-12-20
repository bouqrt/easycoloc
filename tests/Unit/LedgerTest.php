<?php

use App\Services\Ledger;

it('allocates every cent in stable member order', function () {
    expect(Ledger::split(1000, [3, 1, 2]))->toBe([1 => 334, 2 => 333, 3 => 333]);
    expect(Ledger::cents('19.9'))->toBe(1990);
    expect(Ledger::split(1, [2, 1]))->toBe([1 => 1, 2 => 0]);
});

it('settles all balances with at most n minus one transfers', function () {
    foreach ([[500, -110, -390], [10, 0, -20, 10], [0, 0], [750, -550, -550, 350]] as $balances) {
        $suggestions = Ledger::suggestions($balances);
        expect(count($suggestions))->toBeLessThan(count($balances));
        foreach ($suggestions as $item) {
            $balances[$item['from']] += $item['amount'];
            $balances[$item['to']] -= $item['amount'];
        }
        expect(array_sum(array_map('abs', $balances)))->toBe(0);
    }
});
