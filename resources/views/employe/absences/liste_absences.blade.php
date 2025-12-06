@extends('employe.layout.layout')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
          </div>
          <div class="col-sm-6">
          <a style="background-color: #4CAF50; color: white; max-width: 200px; float:right; display: inline-block;" href="{{route('employe.absences-notifications')}}" class="btn btn-block btn-primary"    > remplacer un employé </a>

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
                <h3 class="card-title">table de vos absences</h3>

              </div>
              <div class="card-body">
                <table id="cmspages" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>Raison</th>
                      <th>nombre de jours</th>
                      <th>période d'absence</th>
                      <th>date debut</th>
                      <th>date fin</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($absences as $absence)
                    <tr>
                      <td>{{ $absence->raison }}</td>
                      <td>{{ $absence->nbr_jours_absence }}</td>
                      <td>{{ $absence->periode_absence }}</td>
                      <td>{{ $absence->date_debut }}</td>
                      <td>{{ $absence->date_fin }}</td>
                     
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
                <h3 class="card-title">table de vos remplacements</h3>

              </div>
              <div class="card-body">
                <table id="cmspages" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                    <th>Nom de demandeur </th>
                    <th>Prenom de demandeur</th>
                      <th>Raison</th>
                      <th>nombre de jours</th>
                      <th>période d'absence</th>
                      <th>date debut</th>
                      <th>date fin</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($remplacements as $remplacement)
                    <tr>
                      <td>{{ $remplacement->employe->nom }}</td>
                      <td>{{ $remplacement->employe->prenom }}</td>
                      <td>{{ $remplacement->raison }}</td>
                      <td>{{ $remplacement->nbr_jours_absence }}</td>
                      <td>{{ $remplacement->periode_absence }}</td>
                      <td>{{ $remplacement->date_debut }}</td>
                      <td>{{ $remplacement->date_fin }}</td>
                     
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
