@extends('admin.layout.layout')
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
                <h3 class="card-title">change Admin password</h3>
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
              <!-- Form start -->
              <form   method="POST" action="{{route('admin.update-password')}}" >
                @csrf
                <div class="card-body row">
                  <div class="col-md-12 mb-3">
                    <label for="admin_email">adresse email</label>
                    <input  class="form-control" id="admin_email" value="{{ Auth::guard('admin')->user()->email }}"
                    readonly="" style=" background-color: #5F6990 ; " >
                  </div>
                  
                  <div class="col-md-12 mb-3">
                    <label for="current-pwd"> Mot de passe actuel</label>
                    <input type="password" class="form-control" id="current-pwd" name="current_pwd" placeholder=" current password">
                    <span id="verifyCurrentPwd" ></span>
                  </div>
                  <div class="col-md-12 mb-3">
                    <label for="new-pwd"> nouveau mot de passe</label>
                    <input type="password" class="form-control" id="new_pwd" name="new_pwd" placeholder="new password">
                  </div>
                  <div class="col-md-12 mb-3">
                    <label for="confirm-pwd"> Confirmez le mot de passe</label>
                    <input type="password" class="form-control" id="confirm_pwd" name="confirm_pwd" placeholder="confirm password">
                  </div>
                  
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Modifier</button>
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