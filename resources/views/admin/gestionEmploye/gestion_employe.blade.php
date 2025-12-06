@extends('admin.layout.layout')

@section('content')

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">gestion des employés</h1>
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
                <h3 class="card-title">Employés</h3>
                <a style="max-width: 180px; float:right; display: inline-block;" href="#" class="btn btn-block btn-primary" data-toggle="modal" data-target="#ModalAddEditEmploye"     > ajouter un employé </a>
              </div>
              <div class="card-body">
                <table id="employes" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>Nom</th>
                      <th>Prenom</th>
                      <th>Email</th>
                      <th>Type</th>
                      <th>Date d'arrivée</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($allEmployes as $allEmploye)
                    <tr>
                      <td>{{ $allEmploye->nom }}</td>
                      <td>{{$allEmploye->prenom }}</td>
                      <td>{{$allEmploye->email }}</td>
                      <td>{{$allEmploye->typeEmploye->typeEmploye }}</td>
                      <td>{{ date("F j,Y", strtotime($allEmploye->date_arrivé)); }}</td>
                     
                      <td>
                        
                     
                      <a href="#" class="btn btn-sm btn-warning mr-1" data-toggle="modal" data-target="#ModalEditEmploye{{$allEmploye->id}}"><i class="fas fa-edit"></i> Modifier </a>  
                      &nbsp;  
                      <a href="javascript:void(0)" class="btn btn-sm btn-danger mr-1 confirmDelete"  name="employe" title="Delete employe"  record="employe" recordid="{{$allEmploye->id}}"><i class="fas fa-trash"></i> Supprimer </a>  


                      @include('admin.gestionEmploye.modalsEmploye.edit_employe', ['employe' => $allEmploye])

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



@include('admin.gestionEmploye.modalsEmploye.add_edit_employe')











@endsection
