<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-dark">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      
      <li class="nav-item d-none d-sm-inline-block">
        
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      

      
     
<!-- Notifications Dropdown Menu -->

<li class="nav-item dropdown">
    <a class="nav-link" data-toggle="dropdown" href="#">
        <i class="far fa-bell"></i>
        <span class="badge badge-warning navbar-badge">{{ Auth::guard('admin')->user()->unreadNotifications->count() }}</span>
    </a>
    
    <!-- Contenu des notifications -->
    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <!-- Titre des notifications -->
        <span class="dropdown-item dropdown-header">{{ Auth::guard('admin')->user()->unreadNotifications->count() }} Notifications</span>

        <!-- Liste des notifications -->
        @foreach (Auth::guard('admin')->user()->unreadNotifications as $notification)
        @if ($notification->data['typeNotification'] === 'notifierCongeAdmin')
            <div class="notification-box">
                <div class="row">
                    <div class="col-lg-3 col-sm-3 text-center">
                        <img src="{{ url('admin/images/photos/' . $notification->data['demandeur_photo']) }}" class="w-50 rounded-circle">
                    </div>
                    <div class="col-lg-8 col-sm-8 col-8">
                        <div class="text-sm">l'employé {{ $notification->data['demandeur_nom'] }}-{{ $notification->data['demandeur_prenom'] }} a demander un congé</strong>
                        <!-- Contenu de la notification -->
                        <br>
                        <small class="text-warning">{{ $notification->created_at->format('d.m.Y, H:i') }}</small>
                        <br>

                        <a  href="{{route('admin.demande-conges')}}"class="text-success">Voir demande</a>

                    </div>
                </div>
            </div>
            @endif

            @if ($notification->data['typeNotification'] === 'notifierAbsenceTout')
            <div class="notification-box">
                <div class="row">
                    <div class="col-lg-3 col-sm-3 text-center">
                        <img src="{{ url('admin/images/photos/' . $notification->data['demandeur_photo']) }}" class="w-50 rounded-circle">
                    </div>
                    <div class="col-lg-8 col-sm-8 col-8">
                        <div class="text-sm">l'employé {{ $notification->data['demandeur_nom'] }}-{{ $notification->data['demandeur_prenom'] }} a déclarer une absence</strong>
                        <!-- Contenu de la notification -->
                        <br>
                        <small class="text-warning">{{ $notification->created_at->format('d.m.Y, H:i') }}</small>
                        <br>

                        <a  href="{{route('employe.liste-absences')}}"class="text-success">Voir demande</a>

                    </div>
                </div>
            </div>
            @endif

            @if ($notification->data['typeNotification'] === 'notifierRemplacementAbsenceAdmin')
            <div class="notification-box">
                <div class="row">
                    <div class="col-lg-3 col-sm-3 text-center">
                        <img src="{{ url('admin/images/photos/' . $notification->data['remplaceur_photo']) }}" class="w-50 rounded-circle">
                    </div>
                    <div class="col-lg-8 col-sm-8 col-8">
                        <div class="text-sm">l'employé {{ $notification->data['remplaceur_nom'] }}-{{ $notification->data['remplaceur_prenom'] }} a demander de remplacer une absence</strong>
                        <!-- Contenu de la notification -->
                        <br>
                        <small class="text-warning">{{ $notification->created_at->format('d.m.Y, H:i') }}</small>
                        <br>

                        <a  href="{{route('admin.demande-absences')}}"class="text-success">Voir demande</a>

                    </div>
                </div>
            </div>
            @endif







        @endforeach

        <!-- Pied de page de l'icône de notification -->
        <a href="{{route('admin.marquer-tout-lu')}}" class="dropdown-item dropdown-footer">marquer tout comme lues</a>
    </div>
</li>



      <li class="nav-item">
        <a class="nav-link" data-widget="fullscreen" href="#" role="button">
          <i class="fas fa-expand-arrows-alt"></i>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
          <i class="fas fa-th-large"></i>
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->