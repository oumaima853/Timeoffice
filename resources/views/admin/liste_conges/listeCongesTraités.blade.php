@extends('admin.layout.layout')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"> Conges traités</h1>
          </div>
          <div class="col-sm-6">
            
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
                @if(session('success_message'))
                   <script>
                       Swal.fire({
                           icon: 'success',
                           title: 'Success!',
                           text: '{{ session('success_message') }}',
                           showConfirmButton: false,
                           timer: 3000 // Ferme automatiquement l'alerte après 3 secondes
                                  });
                     </script>
                 @endif

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Conges traités</h3>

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
                    @foreach($demandes as $demande)
                    <tr>
                      <td>{{ $demande->typeConge->nom_conge }}</td>
                      <td>{{ $demande->nbr_jours }}</td>
                      <td>{{ $demande->employe->nom }}</td>
                      <td>{{ $demande->date_debut }}</td>
                      <td>{{ $demande->date_fin }}</td>
                     <!-- <td>{{ $demande->statut }}</td>-->
                     @if(  $demande->statut === 'approuve')
                      <td> <a href="javascript:void(0)" class="btn btn-sm btn-success">Accepté</a></td> 


                      @elseif( $demande->statut === 'refuse' )

                      <td> <a href="javascript:void(0)" class="btn btn-sm btn-danger">Refusé</a></td> 

                     @endif
                     


                      <td>
                             <!-- certificat -->                        
                      <a href="{{ route('telecharger.certificat', ['id' => $demande->id]) }}" class="btn btn-sm btn-info  telechargerCertificatBtn" conge_id="{{$demande->id}}">  télécharger certificat</a>
                      &nbsp;
                      <!-- détailler -->                        
                      <a href="javascript:void(0)" class="btn btn-sm btn-info " data-toggle="modal" data-target="#ModalDetail{{$demande->id}}"> Détailler</a>


                      @include('admin.liste_conges.modalDetail' , ['demande' => $demande])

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
