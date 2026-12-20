<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title') · easycoloc</title>
<link rel="stylesheet" href="/maison.css">
</head>
<body>
<header><nav>
<a class="logo" href="/">easy<span>coloc</span></a>
@auth
<a href="{{ route('dashboard') }}">Mon foyer</a>
<a href="{{ route('expenses.index') }}">Historique</a>
<a href="{{ route('profile.edit') }}">{{ auth()->user()->name }}</a>
<form action="{{ route('logout') }}" method="post">@csrf<button class="soft">Déconnexion</button></form>
@else
@if(!config('easy.demo'))
<a href="{{ route('login') }}">Connexion</a><a href="{{ route('register') }}">Inscription</a>
@endif
@endauth
</nav></header>
<main>
@auth
@if(config('easy.demo'))<p class="notice">Visite en lecture seule · Foyer et dépenses fictifs</p>@endif
@endauth
@if(session('message') || session('status'))<p class="notice" role="status">{{ session('message') ?? 'Demande enregistrée.' }}</p>@endif
@if($errors->any() || $errors->userDeletion->any() || $errors->updatePassword->any())<p class="warning" role="alert">{{ $errors->first() ?: 'Vérifiez le mot de passe.' }}</p>@endif
@yield('content')
</main>
</body></html>
