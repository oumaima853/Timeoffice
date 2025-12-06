<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Hospital Time & Leave Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
 
 <style>
    /* Your custom styles here */


    <!-- Section: Design Block -->
<section class="background-radial-gradient overflow-hidden">
  <style>
    .background-radial-gradient {
      background-color:hsl(218, 41%, 15%);
      background-image: radial-gradient(650px circle at 0% 0%,
          hsl(218, 41%, 35%) 15%,
          hsl(218, 41%, 30%) 35%,
          hsl(218, 41%, 20%) 75%,
          hsl(218, 41%, 19%) 80%,
          transparent 100%),
        radial-gradient(1250px circle at 100% 100%,
          hsl(218, 41%, 45%) 15%,
          hsl(218, 41%, 30%) 35%,
          hsl(218, 41%, 20%) 75%,
          hsl(218, 41%, 19%) 80%,
          transparent 100%);
    }

    #radius-shape-1 {
      height: 220px;
      width: 220px;
      top: -60px;
      left: -130px;
      background: radial-gradient(#44006b, #ad1fff);
      overflow: hidden;
    }

    #radius-shape-2 {
      border-radius: 38% 62% 63% 37% / 70% 33% 67% 30%;
      bottom: -60px;
      right: -110px;
      width: 300px;
      height: 300px;
      background: radial-gradient(#44006b, #ad1fff);
      overflow: hidden;
    }

    .bg-glass {
      background-color: hsla(0, 0%, 100%, 0.9) !important;
      backdrop-filter: saturate(200%) blur(25px);
    }
  </style>

  <div class="container px-4 py-5 px-md-5 text-center text-lg-start my-5">
    <div class="row gx-lg-5 align-items-center mb-5">
      <div class="col-lg-6 mb-5 mb-lg-0" style="z-index: 10">
        <h1 class="my-5 display-5 fw-bold ls-tight" style="color: #6A5ACD">
        Bienvenue chez  <br />
          <span style="color: #483D8B">OptiSoins</span>
        </h1>
        <p class="mb-4 opacity-70" style="color: #663399	;">
        Soignez le temps de vos équipes pour mieux soigner vos patients
        </p>
      </div>

      <div class="col-lg-6 mb-5 mb-lg-0 position-relative">
        <div id="radius-shape-1" class="position-absolute rounded-circle shadow-5-strong"></div>
        <div id="radius-shape-2" class="position-absolute shadow-5-strong"></div>

        <div class="card bg-glass">
          <div class="card-body px-4 py-5 px-md-5">
             <!-- pour la validation de formulaire -->
       @if ($errors->any())
            <div class="alert alert-danger">
               <ul>
                    @foreach ($errors->all() as $error)
                   <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
       @endif 


       <!-- pour le mesage de validation de formulaire -->
       @if (Session::has('error_message'))
             <div class="alert alert-danger alert-dismissible fade show" role="alert">
                 <strong>Error:</strong> {{(Session::get('error_message'))}}
                 <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                 <span aria-hidden="true">&times;</span>
                 </button>
             </div>
        @endif

            <form action="{{ route('login') }}" method="POST">
            @csrf

              <!-- 2 column grid layout with text inputs for the first and last names -->
              <div class="row">
              <div class="card card-outline card-primary">

              <div class="card-header text-center">
      <a  class="h1"><b>OptiSoins</b></a>
    </div>
    </div>

              </div>
              <br>

              <!-- Email input -->
              <div data-mdb-input-init class="form-outline mb-4">
                <input name="email" type="email" class="form-control" placeholder="veuillez saisir votre email"  @if( isset( $_COOKIE["email"] ))  value="{{ $_COOKIE["email"] }}" @endif required="" />
                <label class="form-label" for="form3Example3" style="color: #483D8B		;">Email address</label>
              </div>

              <!-- Password input -->
              <div data-mdb-input-init class="form-outline mb-4">
                <input name="password" type="password" class="form-control" placeholder="veuillez saisir votre mot de passe" @if( isset( $_COOKIE["password"] ))  value="{{ $_COOKIE["password"] }}" @endif  required="" />
                <label class="form-label" for="form3Example4" style="color: #483D8B		;">Password</label>
              </div>

              <div class="row">
          <div class="col-8">
            <div class="icheck-primary">
              <input type="checkbox" id="remember" name="remember">
              <label for="remember" style="color: #483D8B		;">
                Remember Me
              </label>
            </div>
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
          </div>
          <!-- /.col -->
        </div>
              

             

              
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Section: Design Block -->







  </style>
</head>
<body>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
</body>
</html>
