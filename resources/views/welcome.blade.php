@extends('layouts.app')
@section('title','Comptes entre colocataires')
@section('content')
<div class="hero">
<div><small>Le budget en colocation</small>
<h1>Une maison,<br>des comptes <em>clairs.</em></h1>
<p>Partagez les dépenses du quotidien, retrouvez qui a payé quoi et simplifiez les remboursements entre colocataires.</p>
@auth
<a class="button" href="{{ route('dashboard') }}">Voir mon foyer</a>
@else
@if(config('easy.demo'))
<form method="post" action="{{ route('demo') }}">@csrf<button>Découvrir la démo</button></form>
<p>Sans inscription · Données fictives</p>
@else
<a class="button" href="{{ route('register') }}">Créer mon compte</a>
@endif
@endauth
</div>
<figure><svg viewBox="0 0 440 390" role="img" aria-label="Illustration d’une maison aux fenêtres éclairées">
<circle cx="219" cy="194" r="178" fill="#d4efdc"/>
<circle cx="330" cy="85" r="38" fill="#ffc862"/>
<path fill="#fffdf6" d="M78 179 184 82l110 97v142H78z"/>
<path fill="#559f83" d="m184 82 113 0 94 97v142h-97V179z"/>
<path fill="#0d5948" d="m53 181 126-118h124l112 118H286L181 91 82 181z"/>
<path fill="#173b34" d="M160 321v-79q25-55 50 0v79z"/>
<path stroke="#134f42" stroke-width="7" fill="#ffd985" d="M113 193h28v45h-28zM226 193h28v45h-28zM325 207h32v54h-32z"/>
<path d="M30 322h380" stroke="#174a39" stroke-width="7" stroke-linecap="round"/>
<path fill="#239467" d="M70 320q-56-125-45-14 4 17 45 14m0 0q85-90 13-39zM365 320q3-121 32-79 32 52-32 79"/>
</svg></figure>
</div>
@endsection
