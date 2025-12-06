@extends('admin.layout.layout')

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
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Conges</li>
            </ol>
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
                <h3 class="card-title">Conges</h3>
                <a style="max-width: 200px; float:right; display: inline-block;" href="{{route('admin.liste-conges')}}" class="btn btn-block btn-primary"    > liste des congés traités </a>

              </div>
              <div class="card-body">
                <table id="demandeConge" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>Type de Congé</th>
                      <th>nombre de jours</th>
                      <th>demandeur</th>
                      <th>Date Début</th>
                      <th>Date Fin</th>
                      <th>Statut</th>
                      <th>Actions</th>

                    </tr>
                  </thead>
                  <tbody>
                    @foreach($demandes_EnAttentes as $EnAttente)
                    <tr id="conge_{{ $EnAttente->id }}">
                      <td>{{ $EnAttente->typeConge->nom_conge }}</td>
                      <td>{{ $EnAttente->nbr_jours }}</td>
                      <td>{{ $EnAttente->employe->nom }}</td>
                      <td>{{ $EnAttente->date_debut }}</td>
                      <td>{{ $EnAttente->date_fin }}</td>
                      <td>{{ $EnAttente->statut }}</td>

                      <td>
                        <!-- accepter -->                        
                        <a href="javascript:void(0)" class="btn btn-sm btn-warning mr-1 AccepterCongeStatut" conge_id="{{ $EnAttente->id }}" conge_status="approuve"> Accepter </a>  
                        &nbsp; &nbsp;

                           <!-- refuser -->                        
                           <!-- !!!! ici si record cha,ge alors recordid change aussi concernant sweetAlert confirm delete !!! -->
                        <a href="javascript:void(0)" class="btn btn-sm btn-danger mr-1 RefuserCongeStatut"   conge_id="{{ $EnAttente->id }}" conge_status="refuse" ></i> Refuser </a>
                      



                          
                         
                      </td>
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
