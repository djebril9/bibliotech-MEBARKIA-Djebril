@extends('layouts.app', ['title' => 'Nouvel éditeur', 'breadcrumbs' => [['label' => 'Éditeurs', 'url' => route('editeurs.index')], ['label' => 'Nouvel éditeur', 'url' => null]]])

@section('content')
<div class="container">
    <div class="card"><div class="card-body">
        <h1 class="h3 mb-4">Créer un éditeur</h1>
        @include('editeurs._form')
    </div></div>
</div>
@endsection
