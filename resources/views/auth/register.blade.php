@extends('layouts.app')
@section('title', 'Créer un compte')
@section('content')
<div class="narrow"><h1>@yield('title')</h1>
<section><form class="grid" method="post" action="{{ route('register') }}" >
@csrf

<label>Nom complet<input name="name" type="text" required value="{{ old('name') }}">@error('name')<span class="error">{{ $message }}</span>@enderror</label>
<label>Adresse e-mail<input name="email" type="email" required value="{{ old('email') }}">@error('email')<span class="error">{{ $message }}</span>@enderror</label>
<label>Mot de passe<input name="password" type="password" required >@error('password')<span class="error">{{ $message }}</span>@enderror</label><small>8 caractères minimum</small>
<label>Confirmer le mot de passe<input name="password_confirmation" type="password" required >@error('password_confirmation')<span class="error">{{ $message }}</span>@enderror</label>
<button>Créer mon compte</button>
</form></section><a href="{{ route('login') }}">J’ai déjà un compte</a>
</div>
@endsection
