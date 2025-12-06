@extends('employe.layout.layout')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"> Absences</h1>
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
                <h3 class="card-title">Absences</h3>
                <a style="background-color: #4CAF50; color: white; max-width: 180px; float:right; display: inline-block;" href="#" class="btn btn-block btn-primary" data-toggle="modal" data-target="#ModalAddAbsence"  > Déclarer une absence </a>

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
                      <th>Actions</th>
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
                      <td>
                       
                               
                      <a href="#" class="btn btn-sm btn-warning mr-1" data-toggle="modal" data-target="#ModalEditAbsence{{$absence->id}}"><i class="fas fa-edit"></i> Modifier </a>  
        &nbsp; &nbsp; 
        <a href="#" class="btn btn-sm btn-danger mr-1 confirmDelete" name="absence" title="Delete absence" href ="javascript:void(0)" record="absence" recordid="{{$absence->id}}" ><i class="fas fa-trash"></i> Supprimer </a>  

        
        
        @include('employe.absences.ModalAbsences.edit_absence', ['absence' => $absence])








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




@include('employe.absences.ModalAbsences.add_absence')




@endsection
