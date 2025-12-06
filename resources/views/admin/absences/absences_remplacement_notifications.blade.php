@extends('admin.layout.layout')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
          </div>
          <div class="col-sm-6">
          <a style="background-color: #4CAF50; color: white; max-width: 180px; float:right; display: inline-block;" href="{{route('employe.liste-absences')}}" class="btn btn-block btn-primary"   > Liste des absences </a>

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
                <h3 class="card-title">Demandes des remplacements des absences</h3>
                

              </div>
              <div class="card-body">
                <table id="cmspages" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                    <th>nom de remplaceur</th>
                    <th>prenom de remplaceur</th>

                    <th>nom de demandeur</th>
                    <th>nombre de jours</th>
                    <th>période d'absence</th>
                    <th>Actions</th>

                    
                    </tr>
                  </thead>
                  <tbody>
                  @foreach($absencesDisponibles as $absencesDisponible)
                  @foreach($notifications as $notification)

                    <tr>
                      <td>{{ $notification->data['remplaceur_nom'] }}</td>
                      <td>{{ $notification->data['remplaceur_prenom']}} </td>
                      <td>{{ $absencesDisponible->employe->nom  }}</td>
                      <td>{{ $absencesDisponible->nbr_jours_absence }}</td>
                      <td>{{ $absencesDisponible->periode_absence }}</td>


                     
                      <td>
                       
                               
                      <a href="javascript:void(0)" class="btn btn-sm btn-success mr-1 AccepterRemplacementAbsenceStatut" absence_id="{{ $absencesDisponible->id}}" absence_status="approuvé" > Accepter </a>  
        &nbsp;  &nbsp;   

        <a href="javascript:void(0)" class="btn btn-sm btn-danger mr-1 RefuserRemplacementAbsenceStatut" absence_id="{{ $absencesDisponible->id}}" absence_status="refusé" > Refuser </a>  

        








                      </td>
                    </tr>
                    @endforeach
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
