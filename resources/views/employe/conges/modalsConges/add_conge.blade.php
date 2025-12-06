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
                           title: 'congé invalide!',
                           text: '{{ session('error_message') }}',
                           showConfirmButton: false,
                           timer: 6000 // Ferme automatiquement l'alerte après 6 secondes
                                  });
                     </script>
                 @endif

<form name="employeForm" id="employeForm"  action="{{url('employe/gestion-conges') }}"   method="post" enctype="multipart/form-data"  >
    {{ csrf_field() }}
    <div class="modal fade text-left " id="ModalAddConge" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{$title}}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body " >
                <div class="row">
                            <div class="col-sm-8 mx-auto">
                                

                                <div class="container" >
                                <div class="form-group">
                                <label for="type" > Type de congé</label>
                                <select class="form-control" id="type" name="type_conge" style="background-color: #77757A; "  >
                                    <option   disabled selected >choisissez le type de congé</option>
                                    @foreach ($typeConges as $typeConge)
                                        <option value="{{ $typeConge->nom_conge }}"    >{{ $typeConge->nom_conge }}</option>
                                    @endforeach
                                </select>
                                </div>
                                 </div>

                                
                               
                                 <div class="form-group"  >
                                <label for="photo">Certificat médicale</label>
                                <input type="file" class="form-control-file" id="photo_medicale" name="photo_medicale" style="background-color: #77757A;"  >
                                      
                                  </div>

                                
                        

                                      
                                <div class="form-group">
                                    <label for="date_debut">Date debut de congé</label>
                                    <input type="date" class="form-control" id="date_debut" name="date_debut"   style="background-color: #77757A;"   >
                                </div>


                                <div class="form-group">
                                    <label for="date_fin">Date fin de congé</label>
                                    <input type="date" class="form-control" id="date_fin" name="date_fin" style="background-color: #77757A;"    >
                                </div>

                                <div class="form-group" >
                                    <label for="nbr">nombre de jours à prendre</label>
                                    <input type="number" class="form-control" id="nbr" name="nbr" placeholder="Entrer le nombre de jours que vous voulez prendre" style="background-color: #77757A;"  >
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
