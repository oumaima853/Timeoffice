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

<form id="detailCongeForm" action="{{url('admin/liste-conges/detail',$demande->id) }}"   method="post" enctype="multipart/form-data">
        {{ csrf_field() }}
<div class="modal fade" id="ModalDetail{{$demande->id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">détailler un congé</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
          
       
           
         

          <div class="form-group">
            <label for="raison">Raison d'acceptation/refus:</label>
            <textarea class="form-control" id="raison" name="raison" rows="5">
            </textarea>
          </div>

          <div class="form-group">
            <button type="submit" id= "detailCongeForm" name="detailCongeForm" class="btn btn-primary ">Enregistrer</button>
          </div>
      
















      </div>
      
    </div>
  </div>
</div>

</form>
