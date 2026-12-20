<?php

namespace App\Http\Controllers;

use App\Models\Colocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ColocationController extends Controller
{
    public function create()
    {
        return view('colocations.create');
    }

    public function store(Request $request)
    {
        $name = $request->validate(['name' => 'required|string|max:255'])['name'];
        $home = DB::transaction(function () use ($name, $request) {
            $id = $request->user()->id;
            $home = Colocation::create(['name' => $name, 'owner_id' => $id, 'status' => 'active']);
            $home->members()->attach($id, ['role' => 'owner']);

            return $home;
        });

        return redirect()->route('dashboard', ['home' => $home->id]);
    }
}
