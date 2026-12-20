@extends('layouts.app')
@section('title','Nouvelle colocation')
@section('content')
<section class="form"><h1>Nouveau foyer</h1>
<form method="post" action="{{ route('colocations.store') }}" class="grid">@csrf
<label>Nom de la colocation<input name="name" required maxlength="255" value="{{ old('name') }}"></label>
<button>Créer le foyer</button></form></section>
@endsection
