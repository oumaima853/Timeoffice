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
                <h3 class="card-title">Conges</h3>
                <a style="background-color: #4CAF50; color: white; max-width: 180px; float:right; display: inline-block;" href="#" class="btn btn-block btn-primary" data-toggle="modal" data-target="#ModalAddConge"  > Demander un congé </a>

              </div>
              <div class="card-body">
                <table id="cmspages" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Type</th>
                      <th>nombre de jours</th>
                      <th>employe</th>
                      <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($conges as $conge)
                    <tr>
                      <td>{{ $conge->id }}</td>
                      <td>{{ $conge->typeConge->nom_conge }}</td>
                      <td>{{ $conge->nbr_jours }}</td>
                      <td>{{ $conge->employe->nom }}</td>
                      <td>
                       
                               
                      <a href="#" class="btn btn-sm btn-warning mr-1" data-toggle="modal" data-target="#ModalEditEmploye{{$conge->id}}"><i class="fas fa-edit"></i> Modifier </a>  
        &nbsp; &nbsp; 
        <a href="#" class="btn btn-sm btn-danger mr-1 confirmDelete" name="conge" title="Delete conge" href ="javascript:void(0)" record="conge" recordid="{{$conge->id}}"  ><i class="fas fa-trash"></i> Supprimer </a>  

        @include('employe.conges.modalsConges.edit_conge', ['conge' => $conge])
    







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


@include('employe.conges.modalsConges.add_conge')





@endsection
