@if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            html: {!! json_encode($errors->all()) !!}
        });
    </script>
@endif


<!-- Modal -->

<div class="modal fade" id="ModalDetailEmp{{$conge->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg " role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">détailler un congé</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-12"> <p> Aujourd'hui, le {{ now()->format('d/m/Y') }}</p> <p> {{$conge->employe->nom}} &nbsp; {{$conge->employe->prenom}}</p>
              <p> {{$conge->employe->adresse}}</p>
              
              
              
              @if($conge->statut === 'approuve')
              
              <p><strong>Objet : Approbation de la demande de congé</strong></p>
              <p>Cher(e) {{$conge->employe->nom}},</p>
              <p>Je vous écris pour vous informer que votre demande de congé du {{$conge->date_debut}} au {{$conge->date_fin}} a été approuvée.</p>
              <p>Nous apprécions votre dévouement à votre travail et comprenons l'importance de prendre du temps pour se reposer et se recharger. Nous sommes convaincus que vous reviendrez au travail requinqué(e) et prêt(e) à poursuivre vos contributions à notre équipe.</p>
              <p>Veuillez vous assurer que toutes vos tâches en suspens sont terminées ou déléguées avant le début de votre congé. Vous pouvez également informer vos collègues de votre absence afin d'assurer une passation fluide des responsabilités.</p>
              <p>Nous vous souhaitons un congé agréable et profitable.</p>
              
              @elseif($conge->statut === 'refuse')
              
              
              <p><strong>Objet : Refus de demande de congé </strong></p>
              <p>Cher(e) {{$conge->employe->nom}},</p>
              <p>Je vous écris pour vous informer que votre demande de congé du {{$conge->date_debut}} au {{$conge->date_fin}} a été refusée.</p>
              <p>Nous comprenons votre désir de prendre du temps libre, mais malheureusement, votre demande a été refusée pour ce raison : {{$conge->raison}}</p>

              <p>Nous apprécions votre compréhension et votre coopération en la matière. Veuillez envisager de reporter votre demande de congé à une période où votre absence aurait moins d'impact sur nos opérations.</p>
              <p>Merci pour votre dévouement continu à votre travail.</p>

              @endif
              
              
              
              
              <p>Cordialement,
              @foreach ($admin as $adm)
              {{$adm->nom}} {{$adm->prenom}}
              @endforeach
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
      
    </div>
  </div>
</div>

