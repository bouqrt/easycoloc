@extends('layouts.app')
@section('title', 'Mot de passe oublié')
@section('content')
<div class="narrow"><h1>@yield('title')</h1>
<section><form class="grid" method="post" action="{{ route('password.email') }}" >
@csrf

<p>Recevez un lien de réinitialisation par e-mail.</p><label>Adresse e-mail<input name="email" type="email" required value="{{ old('email') }}">@error('email')<span class="error">{{ $message }}</span>@enderror</label>
<button>Recevoir le lien</button>
</form></section><a href="{{ route('login') }}">Retour à la connexion</a>
</div>
@endsection
