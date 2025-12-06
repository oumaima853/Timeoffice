@if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            html: {!! json_encode($errors->all()) !!}
        });
    </script>
@endif

 <!-- pour le error message de formulaire -->
 @if(session('error_message'))
                   <script>
                       Swal.fire({
                           icon: 'error',
                           title: 'absence invalide!',
                           text: '{{ session('error_message') }}',
                           showConfirmButton: false,
                           timer: 3000 // Ferme automatiquement l'alerte après 3 secondes
                                  });
                     </script>
                 @endif

<form name="employeForm" id="employeForm"  action="{{url('employe/gestion-absences',$absence->id) }}"   method="post" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="modal fade text-left" id="ModalEditAbsence{{$absence->id}}" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{$title}}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                <div class="row">




                <div class="col-sm-8 mx-auto">
                                
                                <div class="form-group">
                         <label for="raison">Description</label>
                        <textarea class="form-control" rows="3" id="raison" name="raison" placeholder="Enter le raison" style="background-color: #5F6990;">
                        @if(!empty($absence->raison))  {{$absence->raison}} @endif
                        </textarea>
                      </div>
    
    
                                 <div class="container">
                                    <div class="form-group">
                                    <label for="nbr_jours">nombre de jours d'absence</label>
                                    <select class="form-control" id="nbr_jours" name="nbr_jours" style="background-color: #5F6990;">
                                        <option disabled selected>choisissez le nombre de jours d'absence</option>
                                            <option value="1"   @if (!empty($absence) && $absence->nbr_jours_absence == 1) selected @endif   >un jour</option>
                                            <option value="2"    @if (!empty($absence) && $absence->nbr_jours_absence == 2) selected @endif >deux jours</option>
    
                                    </select>
                                    </div>
                                 </div>
    
    
                                 <div class="container">
                                    <div class="form-group">
                                    <label for="periode">période d'absence</label>
                                    <select class="form-control" id="periode" name="periode" style="background-color: #5F6990;">
                                        <option disabled selected>choisissez la période d'absence</option>
                                            <option value="matin" @if (!empty($absence) && $absence->periode_absence == "matin") selected @endif >matin</option>
                                            <option value="soir" @if (!empty($absence) && $absence->periode_absence == "soir") selected @endif >soir</option>
                                            <option value="nuit" @if (!empty($absence) && $absence->periode_absence == "nuit") selected @endif >nuit</option>
    
    
                                    </select>
                                    </div>
                                 </div>
    
                                 <div class="form-group">
                                        <label for="date_debut">Date debut d'absence'</label>
                                        <input type="date" class="form-control" id="date_debut" name="date_debut"   style="background-color: #5F6990;" @if (!empty($absence)) value="{{ $absence->date_debut }}" @endif >
                                    </div>
    
    
                                    <div class="form-group">
                                        <label for="date_fin">Date fin d'absence</label>
                                        <input type="date" class="form-control" id="date_fin" name="date_fin" style="background-color: #5F6990;"   @if (!empty($absence)) value="{{ $absence->date_fin }}" @endif  >
                                    </div>


                               
                                 
                            </div>
                        </div>
                
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Envoyer</button>
                </div>
            </div>
        </div>
    </div>
</form>