$(document).ready(function(){

    //check employe password is correct or not 
    $("#current-pwd").keyup(function(){
          var current_pwd = $("#current-pwd").val();
          $.ajax({
              headers: {
                  'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                       } ,
              type:'post',
              url:'/employe/check-current-password',
              data:{ current_pwd: current_pwd },
              success: function(resp){
                  if(resp === "false"){
                      $("#verifyCurrentPwd").html(" current password is incorrect !");
                  }else if(resp === "true"){
                      $("#verifyCurrentPwd").html(" current password is correct ");
                  }

              },
              error:function(){
                  alert("Error");
              }

          })

    });


//update cmspages status
$(document).on("click",".updateCmsPageStatus",function(){


    var status = $(this).children("i").attr("status");
    var page_id = $(this).attr("page_id");
    //alert(page_id);
    //console.log('Status:', status);
   // console.log('Page ID:', page_id);
    $.ajax({
        
        headers: {
            'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                 } ,
        type:'post',
        url:'/employe/update-cms-pages-status',
        data:{status: status,page_id: page_id},
        success: function(resp){
            if(resp['status']==0){
            $("#page-"+page_id).html(" <i class ='fas fa-toggle-off'  style='color:grey' status='Inactive'></i> ");
            }else if(resp['status']==1){
                $("#page-"+page_id).html(" <i class ='fas fa-toggle-on' style='color:#3f6ed3' status='Active'></i> ");
        }
           // alert("ok");
        },error: function(){
            alert("Error");
        }


    })


});



// confirm delete cmspages  sweetAlert dynamiquement
$(document).on("click", ".confirmDelete", function () {
    // Obtenir les attributs 'record' et 'recordid' de l'élément cliqué
    var record = $(this).attr('record');
    var recordid = $(this).attr('recordid');

    // Afficher un message de confirmation avec Swal.fire
    Swal.fire({
        title: "Are you sure?",
        text: "Vous ne pourrez pas revenir en arrière!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Oui, supprimez-le!"
    }).then((result) => {
        // Vérifier si l'utilisateur a confirmé la suppression
        if (result.isConfirmed) {
            // Afficher un message de succès et rediriger l'utilisateur
            Swal.fire({
                title: "supprimé!",
                text: "Votre fichier a été supprimé.",
                icon: "success"
            }).then(() => {
                // Rediriger l'utilisateur après la confirmation de succès dnamiquement !
                window.location.href = "/employe/delete-" + record + "/" + recordid;
            });
        }
    });
});



$(document).on("click", ".DemandeRemplacer", function() {
    var absence_id = $(this).attr('absence_id');

   
    $.ajax({
        headers: {
            'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                 } ,
        type: 'post',
        url:'/employe/demande-remplacement',
        data: { status: 'en_attente' ,absence_id: absence_id },
        success: function(resp) {

            if (resp.status === 'success') {
                // Si le statut de la réponse est 'success', affichez une alerte de succès avec SweetAlert2
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: resp.message
                })
          
        }
           
        },
        error: function() {
            alert("Error");
        }
    });
});







































});