@extends('employe.layout.layout')
@section('content')

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Settings</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

   
<!-- Main content -->
<section class="content">
      <div class="container-fluid">
        <div class="row justify-content-center">
          <!-- left column -->
          <div class="col-md-8">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">change  details</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->

              @if ($errors->any())
                   <script>
                      Swal.fire({
                      icon: 'error',
                      title: 'Oops...',
                      html: {!! json_encode($errors->all()) !!}
                                });
                  </script>
              @endif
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


              <form   method="POST" action="{{route('employe.update-details-employe')}}" enctype="multipart/form-data"  >
                @csrf
                <div class="card-body row">
                  <div class="col-md-6 mb-3">
                    <label for="employe_nom">Nom</label>
                    <input type="text" class="form-control" id="employe_nom" name="employe_nom" value="{{ Auth::guard('employe')->user()->nom }}"
                    style="background-color: #5F6990;" >
                  </div>
                  
                  <div class="col-md-6 mb-3">
                    <label for="employe_prenom"> Prenom</label>
                    <input type="text" class="form-control" id="employe_prenom" name="employe_prenom" value="{{ Auth::guard('employe')->user()->prenom }}"
                    style="background-color: #5F6990;" >
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="employe_num_tel"> Numéro de téléphone </label>
                    <input type="number" class="form-control" id="employe_num_tel" name="employe_num_tel" value="{{ Auth::guard('employe')->user()->num_tel }}"
                    style="background-color: #5F6990;" >                
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="employe_adresse"> Adresse</label>
                    <input type="text" class="form-control" id="employe_adresse" name="employe_adresse" value="{{ Auth::guard('employe')->user()->adresse }}"
                    style="background-color: #5F6990;" >
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="employe_date_naissance"> Date de naissance</label>
                    <input type="date" class="form-control" id="employe_date_naissance" name="employe_date_naissance" max="{{ date('Y-m-d') }}" value="{{ Auth::guard('employe')->user()->date_naissance }}"
                    style="background-color: #5F6990;" >
                  </div>
                  <div class="col-md-6 mb-3">
                    <label for="employe_date_arrivée"> Date d'arrivée</label>
                    <input type="date" class="form-control" id="employe_date_arrivée" name="employe_date_arrivée" max="{{ date('Y-m-d') }}" value="{{ Auth::guard('employe')->user()->date_arrivé }}"
                    style="background-color: #5F6990;" >
                     </div>
                     <div class="col-md-6 mb-3">
                  <label for="employe_email">Email</label>
                    <input  class="form-control" id="employe_email" name="employe_email"  value="{{ Auth::guard('employe')->user()->email }}"
                    style="background-color: #5F6990;" >
                  </div>
                  <div class="col-md-6 mb-3">
                  <label for="employe_image">Photo</label>
                    <input type="file" class="form-control-file" id="employe_image" name="employe_image" style="background-color: #5F6990;" >
                     @if( !empty( Auth::guard('employe')->user()->image) )
                    <a target="_blank" href="{{url('admin/images/photos/'. Auth::guard('employe')->user()->image)}}">View photo</a>    
                    <input type="hidden" name="current_image" value="{{Auth::guard('employe')->user()->image}}">                
                     @endif
                  </div>
                  
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Submit</button>
                </div>
              </form>
            </div>
            <!-- /.card -->

           

            
           
          </div>
          <!--/.col (left) -->
          <!-- right column -->
          
          <!--/.col (right) -->
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->


  </div>
  <!-- /.content-wrapper -->

  @endsection

