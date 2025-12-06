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
                           timer: 3000 // Ferme automatiquement l'alerte après 3 secondes
                                  });
                     </script>
                 @endif

<form name="employeForm" id="employeForm"  action="{{url('employe/gestion-conges',$conge->id) }}"   method="post" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="modal fade text-left" id="ModalEditEmploye{{$conge->id}}" tabindex="-1" role="dialog" aria-hidden="true">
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
                                

                                <div class="container">
                                <div class="form-group">
                                <label for="type"> Type de congé</label>
                                <select class="form-control" id="type" name="type_conge" style="background-color: #5F6990;">
                                    <option disabled selected>choisissez le type de congé</option>
                                    @foreach ($typeConges as $typeConge)
                                        <option value="{{ $typeConge->nom_conge }}"  @if(!empty($conge) && $conge->type_conge_id == $typeConge->id) selected @endif  >{{ $typeConge->nom_conge }}</option>
                                    @endforeach
                                </select>
                                </div>
                                 </div>

                                
                               
                                
                        
                                 <div class="form-group">
    <label for="photo">Certificat médical</label>
    <input type="file" class="form-control-file" id="photo_medicale" name="photo_medicale" style="background-color: #5F6990; ">
    @if(!empty($conge->id) && !empty($conge->photo) && Auth::user()->conges()->where('photo', $conge->photo)->exists())
        <a target="_blank" href="{{ url('admin/images/photos/' . $conge->photo) }}">View photo</a>    
        <input type="hidden" name="current_image" value="{{ $conge->photo }}">                
    @endif
</div>








                                      
                                <div class="form-group">
                                    <label for="date_debut">Date debut de congé</label>
                                    <input type="date" class="form-control" id="date_debut" name="date_debut"   style="background-color: #5F6990;" @if(!empty($conge['date_debut'])) value="{{$conge['date_debut']}}" @endif >
                                </div>


                                <div class="form-group">
                                    <label for="date_fin">Date fin de congé</label>
                                    <input type="date" class="form-control" id="date_fin" name="date_fin" style="background-color: #5F6990;"  @if(!empty($conge['date_fin'])) value="{{$conge['date_fin']}}" @endif   >
                                </div>

                                <div class="form-group" >
                                    <label for="nbr">nombre de jours à prendre</label>
                                    <input type="number" class="form-control" id="nbr" name="nbr" placeholder="Entrer le nombre de jours que vous voulez prendre" @if(!empty($conge['nbr_jours'])) value="{{$conge['nbr_jours']}}" @endif style="background-color: #5F6990;" >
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