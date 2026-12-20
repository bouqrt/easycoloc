<?php

use Illuminate\Support\Facades\DB;
use Database\Seeders\DemoSeeder;

it('isolates the demo from profile and ledger writes',function(){
    config(['database.connections.demo.database'=>':memory:', 'easy.demo'=>true]);
    DB::setDefaultConnection('demo');
    try {
        $this->artisan('migrate',['--database'=>'demo','--force'=>true])->assertSuccessful();
        $this->seed(DemoSeeder::class);
        $this->assertDatabaseCount('expenses',21,'demo');
        $this->post('/demo')->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk()->assertSee('Maison Jasmin');
        $this->post('/expenses')->assertForbidden();
        $this->post('/foyers/1/invitations')->assertForbidden();
        $this->delete('/profile')->assertForbidden();
        $this->post('/logout')->assertRedirect('/');
    } finally {
        DB::setDefaultConnection('sqlite');
    }
});
