@extends('employe.layout.layout')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"> Conges</h1>
          </div>
          <div class="col-sm-6">
          <a style="background-color: #4CAF50; color: white; max-width: 180px; float:right; display: inline-block;" href="{{route('employe.liste-conges')}}" class="btn btn-block btn-primary"   > Liste des congés </a>

          </div>
        </div>
      </div>
    </div>
    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">

                <!-- pour le success message de formulaire -->
                @if (Session::has('success_message'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                       <strong>Success:</strong> {{(Session::get('success_message'))}}
                       <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                       <span aria-hidden="true">&times;</span>
                       </button>
                       </div>
                   @endif

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Suivre l'état des Conges</h3>

              </div>
              <div class="card-body">
                <table id="demandeConge" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>Type de Congé</th>
                      <th>nombre de jours</th>
                      <th>Date Début</th>
                      <th>Date Fin</th>
                      <th>Statut</th>

                    </tr>
                  </thead>
                  <tbody>
                    @foreach($conges as $conge)
                    <tr>
                      <td>{{ $conge->typeConge->nom_conge }}</td>
                      <td>{{ $conge->nbr_jours }}</td>
                      <td>{{ $conge->date_debut }}</td>
                      <td>{{ $conge->date_fin }}</td>
                      <td> <a href="javascript:void(0)" class="btn btn-sm btn-warning"> En attente</a></td>

                     
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
</div>










@endsection
