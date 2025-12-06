@extends('employe.layout.layout')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"> remplacer un employé</h1>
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
                <h3 class="card-title">remplacer un employé</h3>

              </div>
              <div class="card-body">
                <table id="cmspages" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                       <th>Demandeur</th>
                      <th>nombre de jours</th>
                      <th>période d'absence</th>
                      <th>date debut</th>
                      <th>date fin</th>

                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($absences as $absence)
                    <tr>
                      <td>{{ $absence->employe->nom }}</td>
                      <td>{{ $absence->nbr_jours_absence}}</td>
                      <td>{{ $absence->periode_absence }}</td>
                      <td>{{ $absence->date_debut }}</td>
                      
                      <td>@if (isset($absence->date_fin))
            {{ $absence->date_fin}}
        @else
            - (Non fournie) - 
        @endif</td>
                      <td>
                       
                               <!--ajax avec alert et url vers une methode dans controller pour envoyer la notification , , et le absence_id pour le récupérer dans ajax et l'utiliser dans la méthode controller ( url de ajax) -->
                      <a href="#" class="btn btn-sm btn-warning mr-1 DemandeRemplacer" absence_id="{{$absence->id}}" ><i class="fas fa-edit"></i> Remplacer </a>  
        &nbsp; 
       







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
