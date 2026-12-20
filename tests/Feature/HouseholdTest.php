<?php

use App\Models\Category;
use App\Models\Colocation;
use App\Models\User;
use App\Services\Ledger;

it('keeps historical shares and only lets creditors acknowledge repayments', function () {
    [$owner,$mate,$new] = User::factory()->count(3)->create();
    $this->actingAs($owner)->post('/colocations', ['name' => 'Jasmin'])->assertRedirect();
    $home = Colocation::sole();
    $home->members()->attach($mate);
    $data = ['title' => 'Épicerie', 'amount' => '10.01', 'date' => today()->toDateString(),
        'category_id' => Category::first()->id, 'user_id' => $owner->id, 'colocation_id' => $home->id];
    $this->post('/expenses', $data)->assertRedirect('/expenses');
    $this->get('/dashboard')->assertOk()->assertSee('Épicerie');
    $this->get('/expenses/create')->assertOk();
    $this->actingAs($new)->post('/expenses', $data)->assertNotFound();
    $this->get('/expenses')->assertDontSee('Épicerie');
    $this->get('/dashboard?home='.$home->id)->assertNotFound();
    $home->members()->attach($new);
    expect(app(Ledger::class)->balances($home))->toBe([$owner->id => 500, $mate->id => -500, $new->id => 0]);
    $path = '/foyers/'.$home->id.'/remboursements';
    $payment = ['sender' => $mate->id, 'amount' => 500];
    $this->post($path, $payment)->assertUnprocessable();
    $this->actingAs($owner)->post($path, $payment)->assertRedirect();
    $this->post($path, $payment)->assertUnprocessable();
    expect(array_sum(array_map('abs', app(Ledger::class)->balances($home))))->toBe(0);
});

it('limits invitations to the right mailbox for seven days', function () {
    [$owner,$mate,$other] = User::factory()->count(3)->create();
    $this->actingAs($owner)->post('/colocations', ['name' => 'Jasmin']);
    $path = '/foyers/'.Colocation::sole()->id.'/invitations';
    $this->post($path, ['email' => $mate->email])->assertSessionHas('invitation');
    $link = session('invitation');
    $this->actingAs($other)->post($link)->assertForbidden();
    $this->actingAs($mate)->get($link)->assertOk();
    $this->post($link)->assertRedirect();
    $this->post($link)->assertNotFound();
    $this->post($path, ['email' => $other->email])->assertForbidden();
    $this->actingAs($owner)->post($path, ['email' => $other->email]);
    $link = session('invitation');
    $this->travel(8)->days();
    $this->actingAs($other)->post($link)->assertNotFound();
});
