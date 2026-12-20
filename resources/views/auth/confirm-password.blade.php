@extends('layouts.app')
@section('title', 'Confirmer votre identité')
@section('content')
<div class="narrow"><h1>@yield('title')</h1>
<section><form class="grid" method="post" action="{{ route('password.confirm') }}" >
@csrf

<label>Mot de passe<input name="password" type="password" required >@error('password')<span class="error">{{ $message }}</span>@enderror</label>
<button>Continuer</button>
</form></section>
</div>
@endsection
