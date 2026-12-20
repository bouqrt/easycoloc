@extends('layouts.app')
@section('title', 'Vérifier votre adresse')
@section('content')
<div class="narrow"><h1>@yield('title')</h1>
<section><form class="grid" method="post" action="{{ route('verification.send') }}" >
@csrf

<p>Ouvrez le lien reçu par e-mail pour vérifier votre adresse.</p>
<button>Renvoyer le lien</button>
</form></section>
</div>
@endsection
