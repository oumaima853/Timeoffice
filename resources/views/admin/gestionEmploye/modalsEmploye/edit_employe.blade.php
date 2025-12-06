@if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Oops...',
            html: {!! json_encode($errors->all()) !!}
        });
    </script>
@endif


<form name="employeForm" id="employeForm"   action="{{ url('admin/gestion-employe',$employe->id) }}"  method="post" enctype="multipart/form-data">
    {{ csrf_field() }}
    <div class="modal fade text-left" id="ModalEditEmploye{{$allEmploye->id}}" tabindex="-1" role="dialog" aria-hidden="true">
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
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nom">Nom*</label>
                                    <input type="text" class="form-control" id="nom" name="nom" style="background-color: #5F6990;" placeholder="Entrer nom" @if(!empty($employe['nom'])) value="{{$employe['nom']}}" @endif>
                                </div>
                                <div class="form-group">
                                    <label for="prenom">Prenom*</label>
                                    <input type="text" class="form-control" id="prenom" name="prenom" style="background-color: #5F6990;" placeholder="Entrer prenom" @if(!empty($employe['prenom'])) value="{{$employe['prenom']}}" @endif>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email*</label>
                                    <input type="email" class="form-control" id="email" name="email" style="background-color: #5F6990;" placeholder="Entrer email" @if(!empty($employe['email'])) value="{{$employe['email']}}" @endif>
                                </div>
                                <div class="form-group" class="fas fa-phone">
                                    <label for="num">Numero de telephone*</label>
                                    <input type="number" class="form-control" id="num" name="num" style="background-color: #5F6990;" placeholder="Entrer numero de telephone" @if(!empty($employe['num_tel'])) value="{{$employe['num_tel']}}" @endif>
                                </div>
                                <div class="form-group">
                                    <label for="adresse">adresse*</label>
                                    <input type="text" class="form-control" id="adresse" name="adresse" style="background-color: #5F6990;" placeholder="Entrer adresse" @if(!empty($employe['adresse'])) value="{{$employe['adresse']}}" @endif>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="date_naissance">Date de naissance</label>
                                    <input type="date" class="form-control" id="date_naissance" name="date_naissance" style="background-color: #5F6990;" max="{{ date('Y-m-d') }}" @if(!empty($employe['date_naissance'])) value="{{$employe['date_naissance']}}" @endif style="background-color: #666;">
                                </div>
                                <div class="form-group">
                                    <label for="date_arrivée">Date d'arrivée'</label>
                                    <input type="date" class="form-control" id="date_arrivée" name="date_arrivée" style="background-color: #5F6990;" max="{{ date('Y-m-d') }}" @if(!empty($employe['date_arrivé'])) value="{{$employe['date_arrivé']}}" @endif style="background-color: #666;">
                                </div>

                                <div class="container">
                                <div class="form-group">
                                <label for="type"> Type</label>
                                <select class="form-control" id="type" name="type" style="background-color: #5F6990;" >
                                    <option disabled selected>choisissez le type d'employé</option>
                                    @foreach ($typeEmployes as $type)
                                        <option value="{{ $type->id }}"  @if (!empty($employe['type_employe_id']) && $employe['type_employe_id'] == $type->id) selected @endif    >{{ $type->typeEmploye }}</option>
                                    @endforeach
                                </select>
                                </div>
                                 </div>

                                 <div class="container">
                                <div class="form-group">
                                <label for="poste_service"> poste</label>
                                <select class="form-control" id="service" size="5" name="poste_service"  style="background-color: #5F6990;">
                                    <option disabled selected>choisissez la poste d'employé</option>
                                    @foreach ($postes as $poste)
                                        <option value="{{ $poste->id }}"  @if (!empty($employe['poste_id']) && $employe['poste_id'] == $poste->id) selected @endif    >{{ $poste->nom_poste }}-{{ $poste->service->nom_service }} </option>
                                    @endforeach
                                </select>
                                </div>
                                 </div>
                            </div>
                        </div>                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </div>
    </div>
</form>
