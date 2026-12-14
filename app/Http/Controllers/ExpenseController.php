<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('user', 'category', 'colocation')
            ->whereIn('colocation_id', auth()->user()->colocations()->select('colocations.id'))
            ->get();

        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        $categories = Category::all();
        $colocations = auth()->user()->colocations()->get();
        $users = User::whereHas('colocations', function ($query) use ($colocations) {
            $query->whereIn('colocations.id', $colocations->modelKeys());
        })->get();

        return view('expenses.create', compact('categories','colocations','users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'amount' => 'required|numeric|gt:0',
            'date' => 'required|date',
            'category_id' => 'required|integer|exists:categories,id',
            'colocation_id' => 'required|integer',
            'user_id' => 'required|integer',
        ]);

        $colocation = $request->user()->colocations()->findOrFail($data['colocation_id']);
        if (!$colocation->members()->whereKey($data['user_id'])->exists()) {
            return back()->withInput()->withErrors([
                'user_id' => 'Le payeur doit appartenir à cette colocation.',
            ]);
        }

        $colocation->expenses()->create($data);

        return redirect()->route('expenses.index');
    }
}
