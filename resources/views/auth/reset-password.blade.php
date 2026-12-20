@extends('layouts.app')
@section('title', 'Nouveau mot de passe')
@section('content')
<div class="narrow"><h1>@yield('title')</h1>
<section><form class="grid" method="post" action="{{ route('password.store') }}" >
@csrf

<input type="hidden" name="token" value="{{ $request->route('token') }}"><label>Adresse e-mail<input name="email" type="email" required value="{{ old('email',$request->email) }}">@error('email')<span class="error">{{ $message }}</span>@enderror</label><label>Mot de passe<input name="password" type="password" required >@error('password')<span class="error">{{ $message }}</span>@enderror</label><label>Confirmer le mot de passe<input name="password_confirmation" type="password" required >@error('password_confirmation')<span class="error">{{ $message }}</span>@enderror</label>
<button>Enregistrer</button>
</form></section>
</div>
@endsection
