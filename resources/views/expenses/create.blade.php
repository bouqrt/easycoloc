@extends('layouts.app')
@section('title','Nouvelle dépense')
@section('content')
<section class="form"><h1>Nouvelle dépense</h1>
@if($colocations->isEmpty())
<a href="{{ route('colocations.create') }}">Créer une colocation</a>
@else
@php($selected=$colocations->find(request('home')) ?? $colocations->first())
<form class="line controls"><label>Foyer<select name="home">@foreach($colocations as $house)<option value="{{ $house->id }}" @selected($house->is($selected))>{{ $house->name }}</option>@endforeach</select></label><button class="soft">Changer</button></form>
<form class="grid" method="post" action="{{ route('expenses.store') }}">@csrf
<input type="hidden" name="colocation_id" value="{{ $selected->id }}">
<label>Libellé<input name="title" required value="{{ old('title') }}"></label>
<label>Montant en DH<input name="amount" type="number" min=".01" step=".01" required value="{{ old('amount') }}"></label>
<label>Date<input name="date" type="date" required value="{{ old('date',now()->toDateString()) }}"></label>
<label>Catégorie<select name="category_id">@foreach($categories as $item)<option value="{{ $item->id }}" @selected(old('category_id')==$item->id)>{{ $item->name }}</option>@endforeach</select></label>
<label>Payé par<select name="user_id">@foreach($selected->members as $person)<option value="{{ $person->id }}" @selected(old('user_id',auth()->id())==$person->id)>{{ $person->name }}</option>@endforeach</select></label>
<p>Répartition à parts égales entre les {{ $selected->members->count() }} membres actuels de {{ $selected->name }}.</p>
<button>Enregistrer la dépense</button>
</form>
@endif</section>
@endsection
