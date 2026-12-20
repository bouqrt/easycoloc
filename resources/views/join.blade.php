@extends('layouts.app')
@section('title','Invitation')
@section('content')
<section class="form"><h1>{{ $home->name }}</h1><p>Votre participation aux prochaines dépenses commence dès votre arrivée.</p>
<form method="post">@csrf<button>Rejoindre le foyer</button></form></section>
@endsection
