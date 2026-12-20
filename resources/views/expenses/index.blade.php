@extends('layouts.app')
@section('title','Historique')
@section('content')
<h1>Historique</h1>
<form class="line controls"><label>Libellé<input name="q" type="search" value="{{ request('q') }}"></label>
@if(request('home'))<input type="hidden" name="home" value="{{ request('home') }}">@endif
<button>Rechercher</button><a href="{{ route('expenses.index') }}">Tout afficher</a></form>
<section>
@forelse($expenses as $expense)
<small>{{ $expense->colocation->name }}</small>
@include('expenses.row')
@empty<p>Aucune dépense trouvée.</p>
@endforelse
<div class="line">
@if($expenses->previousPageUrl())<a href="{{ $expenses->previousPageUrl() }}">Précédente</a>@endif
@if($expenses->nextPageUrl())<a href="{{ $expenses->nextPageUrl() }}">Suivante</a>@endif
</div></section>
@endsection
