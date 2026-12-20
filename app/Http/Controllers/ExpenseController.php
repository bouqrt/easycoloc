<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Expense;
use App\Services\Ledger;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        request()->validate(['home' => 'nullable|integer', 'q' => 'nullable|string|max:100']);
        $expenses = Expense::with('user', 'category', 'colocation')
            ->whereIn('colocation_id', auth()->user()->colocations()->select('colocations.id'))
            ->when(request('home'), fn ($q, $home) => $q->where('colocation_id', $home))
            ->when(request('q'), fn ($q, $term) => $q->where('title', 'like', '%'.$term.'%'))
            ->latest('date')->orderByDesc('id')->paginate(15)->withQueryString();

        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $categories = Category::all();
        $colocations = auth()->user()->colocations()->where('status', 'active')->get();

        return view('expenses.create', compact('categories', 'colocations'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => ['required', 'numeric', 'gt:0', 'regex:/^\d{1,8}(\.\d{1,2})?$/D'],
            'date' => 'required|date',
            'category_id' => 'required|integer|exists:categories,id',
            'colocation_id' => 'required|integer',
            'user_id' => 'required|integer',
        ]);

        $colocation = $request->user()->colocations()->findOrFail($data['colocation_id']);
        if (! $colocation->members()->whereKey($data['user_id'])->exists()) {
            return back()->withInput()->withErrors([
                'user_id' => 'Le payeur doit appartenir à cette colocation.',
            ]);
        }

        abort_unless($colocation->status === 'active', 403);
        app(Ledger::class)->record($colocation, $data);

        return redirect()->route('expenses.index');
    }
}
