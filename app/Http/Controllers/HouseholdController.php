<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Services\Ledger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HouseholdController extends Controller
{
    public function invite(Request $request, int $home)
    {
        $house = $request->user()->colocations()->where('status', 'active')->findOrFail($home);
        abort_unless($house->owner_id === $request->user()->id, 403);
        $email = strtolower($request->validate(['email' => 'required|email|max:255'])['email']);
        if ($house->members()->where('email', $email)->exists()) {
            return back()->withErrors(['email' => 'Cette personne fait déjà partie du foyer.']);
        }
        $key = Str::random(48);
        Invitation::updateOrCreate(['email' => $email, 'colocation_id' => $home], [
            'token' => hash('sha256', $key), 'accepted' => false,
        ]);

        return back()->with('invitation', route('join.show', $key));
    }

    public function join(Request $request, string $token)
    {
        return DB::transaction(function () use ($token, $request) {
            $invite = Invitation::where('token', hash('sha256', $token))->where('accepted', false)
                ->where('updated_at', '>', now()->subDays(7))->lockForUpdate()->firstOrFail();
            abort_unless(strtolower($request->user()->email) === $invite->email, 403);
            $home = $invite->colocation;
            abort_unless($home->status === 'active', 403);
            if ($request->isMethod('get')) {
                return view('join', compact('home', 'token'));
            }
            $home->members()->syncWithoutDetaching([$request->user()->id]);
            $invite->update(['accepted' => true]);

            return redirect()->route('dashboard', ['home' => $home->id]);
        });
    }

    public function received(Request $request, int $home, Ledger $ledger)
    {
        $data = $request->validate(['sender' => 'required|integer', 'amount' => 'required|integer|min:1']);

        return DB::transaction(function () use ($home, $request, $data, $ledger) {
            $house = $request->user()->colocations()->where('status', 'active')->lockForUpdate()->findOrFail($home);
            $balances = $ledger->balances($house);
            $recipient = $request->user()->id;
            $sender = (int) $data['sender'];
            $amount = (int) $data['amount'];
            abort_unless(collect(Ledger::suggestions($balances))->contains(
                fn ($s) => $s['from'] === $sender && $s['to'] === $recipient && $s['amount'] === $amount
            ), 422);
            DB::table('repayments')->insert([
                'colocation_id' => $home, 'sender_id' => $sender, 'recipient_id' => $recipient,
                'cents' => $amount, 'created_at' => now(), 'updated_at' => now(),
            ]);

            return back()->with('message','Remboursement enregistré.');
        });
    }
}
