<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="index3.html" class="brand-link">
      <img src="{{ asset('admin/images/logo.png') }}" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" >
      <span class="brand-text font-weight-light">OptiSoins</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
              <!-- si image existe , ok , sinon on va faire une image par défaut -->
        @if( !empty( Auth::guard('employe')->user()->image) )
          <img src="{{ asset('admin/images/photos/'. Auth::guard('employe')->user()->image) }}" class="img-circle elevation-2" alt="User Image">
        @else 
        <img src="{{ asset('admin/images/no_image_employe.png') }}" class="img-circle elevation-2" alt="User Image">

        @endif


        </div>
        <div class="info">
          <a href="#" class="d-block">{{Auth::guard('employe')->user()->nom}}</a>
        </div>
      </div>

      <!-- SidebarSearch Form -->
      <div class="form-inline">
        <div class="input-group" data-widget="sidebar-search">
          <input class="form-control form-control-sidebar" type="search" placeholder="Search" aria-label="Search">
          <div class="input-group-append">
            <button class="btn btn-sidebar">
              <i class="fas fa-search fa-fw"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- Sidebar Menu -->
      


      <nav class="mt-2">

<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

  <li class="nav-item menu-open">
    <a href="{{url('employe/horaires')}}" class="nav-link active">
      <i class="far fa-calendar-alt"></i>
      <p>Horaires</p>
    </a>
   
  </li>

  <li class="nav-item">
    <a href="#" class="nav-link {{ (Session::get('active_page') == 'update-password' || Session::get('active_page') == 'update-details') ? 'active' : '' }}">
      <i class="nav-icon fas fa-cog"></i>  <p>Settings<i class="right fas fa-angle-left"></i></p>
    </a>
    <ul class="nav nav-treeview">
      <li class="nav-item">
        <a href="{{route('employe.update-password-employe')}}" class="nav-link {{ Session::get('active_page') == 'update-password' ? 'active' : '' }}">
          <i class="fa fa-key"></i>
          <p>Update Password</p>
        </a>
      </li>
      <li class="nav-item">
        <a href="{{route('employe.update-details-employe')}}" class="nav-link {{ Session::get('active_page') == 'update-details' ? 'active' : '' }}">
          <i class="fa fa-info-circle"></i>
          <p>Update Details</p>
        </a>
      </li>
    </ul>
  </li>

  <li class="nav-item">
    <a href="#" class="nav-link">
      <i class="nav-icon fas fa-envelope"></i>  <p>Congés<i class="right fas fa-angle-left"></i></p>
    </a>
    <ul class="nav nav-treeview">
      <li class="nav-item">
        <a href="{{route('employe.gestion-conges')}}" class="nav-link">
          <i class="far fa-file-alt"></i>
          <p>demandes</p>
        </a>
      </li>
      <li class="nav-item">
        <a href="{{route('employe.suivre-statut-conges')}}" class="nav-link">
          <i class="far fa-file"></i>
          <p>Suivre état des congés</p>
        </a>
      </li>
    </ul>
  </li>



  <li class="nav-item">
    <a href="#" class="nav-link">
      <i class="nav-icon fas fa-envelope"></i>  <p>Absences<i class="right fas fa-angle-left"></i></p>
    </a>
    <ul class="nav nav-treeview">
      <li class="nav-item">
        <a href="{{route('employe.gestion-absences')}}" class="nav-link">
          <i class="far fa-file-alt"></i>
          <p>demandes</p>
        </a>
      </li>
      <li class="nav-item">
        <a href="{{route('employe.liste-absence')}}" class="nav-link">
          <i class="far fa-file"></i>
          <p>liste des absences</p>
        </a>
      </li>
    </ul>
  </li>






  <li class="nav-item">
        <a href="{{ route('employe.logout') }}" class="nav-link ">
        <i class="fa fa-sign-out"></i>
          <p>logout</p>
        </a>
      </li>











</ul>
</nav>







      
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>