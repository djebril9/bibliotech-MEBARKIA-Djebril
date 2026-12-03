@extends('layouts.app', ['title' => 'Modifier '.$editeur->nom, 'breadcrumbs' => [['label' => 'Éditeurs', 'url' => route('editeurs.index')], ['label' => $editeur->nom, 'url' => null]]])

@section('content')
<div class="container">
    <div class="card"><div class="card-body">
        <h1 class="h3 mb-4">Modifier {{ $editeur->nom }}</h1>
        @include('editeurs._form')
    </div></div>
</div>
@endsection
