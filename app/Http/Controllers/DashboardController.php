<?php

namespace App\Http\Controllers;

use App\Services\Ledger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request, Ledger $ledger)
    {
        $request->validate(['home' => 'nullable|integer', 'month' => 'nullable|date_format:Y-m']);
        $homes = $request->user()->colocations()->where('status', 'active')->get();
        $home = $request->filled('home') ? $homes->find($request->home) : $homes->first();
        if (! $home) {
            abort_if($request->filled('home'), 404);

            return view('dashboard', compact('homes', 'home'));
        }
        $people = $home->members->keyBy('id');
        $balances = $ledger->balances($home);
        $suggestions = $ledger->suggestions($balances);
        $month = $request->month ?: now()->format('Y-m');
        $start = now()->parse($month.'-01');
        $rows = $home->expenses()->with('category', 'user')->whereBetween('date', [$start->toDateString(), $start->endOfMonth()->toDateString()])->latest('date')->get();
        $categories = $rows->groupBy('category.name')->map(fn ($items) => $items->sum(fn ($e) => Ledger::cents($e->amount)))->sortDesc();
        $payments = DB::table('repayments')->where('colocation_id', $home->id)->latest()->limit(5)->get();

        return view('dashboard', compact('homes', 'home', 'people', 'balances', 'suggestions', 'month', 'rows', 'categories', 'payments'));
    }
}
