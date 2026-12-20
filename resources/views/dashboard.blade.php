@extends('layouts.app')
@section('title','Mon foyer')
@section('content')
@if(!$home)
<section class="form"><h1>Bienvenue chez vous</h1><p>Créez votre foyer ou ouvrez le lien partagé par votre colocataire.</p><a class="button" href="{{ route('colocations.create') }}">Créer une colocation</a></section>
@else
<div class="line"><div><small>{{ $people->count() }} colocataires</small><h1>{{ $home->name }}</h1></div>
@if(!config('easy.demo'))<a class="button" href="{{ route('expenses.create',['home'=>$home->id]) }}">+ Ajouter une dépense</a>@endif
</div>
<form class="line controls">
<label>Foyer<select name="home">@foreach($homes as $house)<option value="{{ $house->id }}" @selected($home->is($house))>{{ $house->name }}</option>@endforeach</select></label>
<label>Mois<input type="month" name="month" value="{{ $month }}" required></label>
<button class="soft">Afficher</button>
@if(!config('easy.demo'))<a href="{{ route('colocations.create') }}">Nouveau foyer</a>@endif
</form>
<div class="columns">
<div>
<section class="summary"><small>Dépenses du mois</small><strong>{{ \App\Services\Ledger::format($categories->sum()) }}</strong>
<p>{{ $rows->count() }} dépenses · {{ $people->count() }} membres actuels</p>
@forelse($categories as $name=>$cents)
<div class="line"><span>{{ $name }}</span><b>{{ \App\Services\Ledger::format($cents) }}</b></div>
<meter min="0" max="{{ $categories->sum() }}" value="{{ $cents }}" aria-label="{{ $name }}"></meter>
@empty
<p>Aucune dépense sur cette période.</p>
@endforelse
</section>
<section><div class="line"><h2>Derniers achats</h2><a href="{{ route('expenses.index',['home'=>$home->id]) }}">Historique</a></div>
@foreach($rows->take(5) as $expense)
@include('expenses.row')
@endforeach
</section>
</div>
<div>
<section><h2>Soldes cumulés</h2><p>Tous les mois, remboursements inclus. Un solde positif indique une somme à recevoir.</p>
@foreach($balances as $id=>$balance)
<div class="row"><span class="initial">{{ mb_substr($people[$id]->name,0,1) }}</span><b>{{ $people[$id]->name }}</b><b class="{{ $balance<0?'negative':'positive' }}">{{ $balance>0?'+':'' }}{{ \App\Services\Ledger::format($balance) }}</b></div>
@endforeach
</section>
<section><h2>Qui rembourse qui ?</h2>
@forelse($suggestions as $transfer)
<div class="row"><span>{{ $people[$transfer['from']]->name }} verse à {{ $people[$transfer['to']]->name }}</span><b>{{ \App\Services\Ledger::format($transfer['amount']) }}</b></div>
@if(auth()->id()===$transfer['to'] && !config('easy.demo'))
<form method="post" action="{{ route('received',$home) }}" onsubmit="return confirm('Avez-vous reçu ce montant ?')">@csrf
<input type="hidden" name="sender" value="{{ $transfer['from'] }}"><input type="hidden" name="amount" value="{{ $transfer['amount'] }}">
<button class="soft">Confirmer la réception</button>
</form>
@endif
@empty<p>Tous les comptes sont à jour.</p>
@endforelse
<p>Les paiements se font en dehors d’easycoloc.</p>
@foreach($payments as $payment)
<p>{{ $people[$payment->recipient_id]->name }} a reçu {{ \App\Services\Ledger::format($payment->cents) }} de {{ $people[$payment->sender_id]->name }} le {{ substr($payment->created_at,0,10) }}.</p>
@endforeach
</section>
@if(auth()->id()===$home->owner_id && !config('easy.demo'))
<section><h2>Inviter un colocataire</h2>
<form class="grid" action="{{ route('invite',$home) }}" method="post">@csrf
<label>Adresse e-mail<input type="email" name="email" required></label><button>Créer un lien valable 7 jours</button>
</form>
@if(session('invitation'))<label>Lien privé à partager avec cette personne<input readonly value="{{ session('invitation') }}" onclick="this.select()"></label>@endif
</section>
@endif
</div></div>
@endif
@endsection
