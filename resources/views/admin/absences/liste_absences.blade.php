@extends('admin.layout.layout')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"> Liste des absences</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Liste des absences</li>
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
                <h3 class="card-title">Liste des absences</h3>

              </div>
              <div class="card-body">
                <table id="cmspages" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                    <th>Nom</th>
                    <th>Prenom</th>
                    <th>Nom remplaceur</th>
                    <th>Prenom remplaceur</th>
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
                    <td>{{ $absence->employe->nom }}</td>
                    <td>{{ $absence->employe->prenom }}</td>


                    <td>
                    @if (isset($absence->remplaceur_id))
                    {{ $absence->remplaceur->nom }}
                    @else
                    - (Non fournie) - 
                    @endif
                  </td>
                    <td>
                    @if (isset($absence->remplaceur_id))
                    {{ $absence->remplaceur->prenom }}
                    @else
                    - (Non fournie) - 
                    @endif
                    
                    </td>
                    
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
</div>








@endsection
