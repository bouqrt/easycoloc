@extends('layouts.app')
@section('title', 'Connexion')
@section('content')
<div class="narrow"><h1>@yield('title')</h1>
<section><form class="grid" method="post" action="{{ route('login') }}" >
@csrf

<label>Adresse e-mail<input name="email" type="email" required value="{{ old('email') }}">@error('email')<span class="error">{{ $message }}</span>@enderror</label>
<label>Mot de passe<input name="password" type="password" required >@error('password')<span class="error">{{ $message }}</span>@enderror</label>
<label style="display:block"><input type="checkbox" name="remember"> Rester connecté</label><a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
<button>Se connecter</button>
</form></section><a href="{{ route('register') }}">Créer un compte</a>
</div>
@endsection
