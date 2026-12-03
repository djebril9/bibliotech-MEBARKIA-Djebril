@extends('layouts.app', [
    'title' => 'La médiathèque',
    'breadcrumbs' => [['label' => 'La médiathèque', 'url' => null]],
])

@section('content')
<div class="container">
    <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h1 class="h3 mb-0"><i class="fas fa-landmark me-2"></i>La médiathèque BiblioTech</h1>
            </div>
            <div class="card-body">
                <h2 class="h5"><i class="fas fa-location-dot text-primary me-2"></i>Adresse</h2>
                <address class="mb-4">
                    12 rue des Livres<br>
                    75000 Paris
                </address>

                <h2 class="h5"><i class="fas fa-clock text-primary me-2"></i>Horaires d'ouverture</h2>
                <dl class="row mb-0">
                    <dt class="col-sm-5">Du lundi au vendredi</dt>
                    <dd class="col-sm-7">10h00 – 18h30</dd>
                    <dt class="col-sm-5">Samedi</dt>
                    <dd class="col-sm-7">9h30 – 17h00</dd>
                    <dt class="col-sm-5">Dimanche</dt>
                    <dd class="col-sm-7">Fermé</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
