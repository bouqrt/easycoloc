<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Colocation;
use App\Models\User;
use App\Services\Ledger;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        throw_unless(config('easy.demo') && DB::getDefaultConnection() === 'demo', 'Base démo requise');
        if (User::exists()) {
            throw_unless(User::count() === 4, 'Base non vide');

            return;
        }
        DB::transaction(function () {
            $people = [];
            foreach (['Inès', 'Youssef', 'Nora', 'Amir'] as $i => $name) {
                $people[] = User::create(['name' => $name, 'email' => "room$i@example.invalid", 'password' => Str::random(45)]);
            }
            $house = Colocation::create(['name' => 'Maison Jasmin', 'status' => 'active', 'owner_id' => $people[0]->id]);
            foreach ($people as $i => $person) {
                $house->members()->attach($person->id, ['role' => $i ? 'member' : 'owner']);
            }
            $categories = Category::pluck('id', 'name');
            foreach ([0, 1, 2] as $offset) {
                foreach ([
                    ['Loyer de la maison', 'Loyer', '4200.00', 0],
                    ['Fruits et légumes', 'Courses', '183.50', 2],
                    ['Abonnement fibre', 'Internet', '249.00', 1],
                    ['Électricité et eau', 'Énergie', '326.70', 3],
                    ['Produits ménagers', 'Entretien', '93.20', 1],
                    ['Épicerie du quartier', 'Courses', '318.75', 2],
                    ['Ampoules du salon', 'Autres', '45.90', 3],
                ] as $i => [$title,$category,$amount,$payer]) {
                    app(Ledger::class)->record($house, [
                        'title' => $title, 'category_id' => $categories[$category],
                        'amount' => $i === 3 ? (string) (326 + $offset * 37) : $amount,
                        'date' => now()->subMonthsNoOverflow($offset)->startOfMonth()->addDays(min(now()->day - 1, $i * 3))->toDateString(),
                        'user_id' => $people[($payer + $offset) % 4]->id,
                    ]);
                }
            }
        });
    }
}
