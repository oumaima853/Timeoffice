$(document).ready(function(){

      //check admin password is correct or not 
      $("#current-pwd").keyup(function(){
            var current_pwd = $("#current-pwd").val();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                         } ,
                type:'post',
                url:'/admin/check-current-password',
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
            url:'/admin/update-cms-pages-status',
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




// confirm delete cmspages  

/*$(document).on("click",".confirmDelete",function(){

         //alert("ok");
        // return false;
        var name =$(this).attr('name');
        if(confirm('Are you sure to delete this'+name+'?')){
            return true;
        }
        return false;
})*/


// confirm delete cmspages  sweetAlert dynamiquement
$(document).on("click", ".confirmDelete", function () {
    // Obtenir les attributs 'record' et 'recordid' de l'élément cliqué
    var record = $(this).attr('record');
    var recordid = $(this).attr('recordid');

    // Afficher un message de confirmation avec Swal.fire
    Swal.fire({
        title: "Êtes-vous sûr?",
        text: "Vous ne pourrez pas revenir en arrière ?!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "oui, supprime-le!"
    }).then((result) => {
        // Vérifier si l'utilisateur a confirmé la suppression
        if (result.isConfirmed) {
            // Afficher un message de succès et rediriger l'utilisateur
            Swal.fire({
                title: "supprimé!",
                text: "Votre fichier a été supprimé.",
                icon: "success"
            }).then(() => {
                // Rediriger l'utilisateur après la confirmation de succès
                window.location.href = "/admin/delete-" + record + "/" + recordid;
            });
        }
    });
});


$(document).on("click", ".AccepterCongeStatut", function() {
    var congeId = $(this).attr("conge_id");
   
    $.ajax({
        headers: {
            'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                 } ,
        type: 'post',
        url:'/admin/accepter-conge-status',
        data: { conge_id: congeId },
        success: function(resp) {
            if (resp.status === 'success') {
                // Si le statut de la réponse est 'success', affichez une alerte de succès avec SweetAlert2
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: 'Le congé a été accepté avec succès.'
                }).then(function() {
                    // Après avoir cliqué sur le bouton de l'alerte, rechargez la page
                    location.reload();
                });
          
        }else {
            // Si le statut de la réponse est 'error', affichez une alerte d'erreur avec SweetAlert2 et le message de la réponse
            Swal.fire({
                icon: 'error',
                title: 'Acceptation invalide',
                text: resp.message
            });
        }
    },
        error: function() {
            alert("Error");
        }
    });
});


 
$(document).on("click", ".RefuserCongeStatut", function() {
    var congeId = $(this).attr("conge_id");
   
    $.ajax({
        headers: {
            'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                 } ,
        type: 'post',
        url:'/admin/refuser-conge-status',
        data: { status: 'refuse', conge_id: congeId },
        success: function(resp) {

            if (resp.status === 'success') {
                // Si le statut de la réponse est 'success', affichez une alerte de succès avec SweetAlert2
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: 'Le congé a été refusé avec succès.'
                }).then(function() {
                    // Après avoir cliqué sur le bouton de l'alerte, rechargez la page
                    location.reload();
                });
          
        }
           
        },
        error: function() {
            alert("Error");
        }
    });
});



$(document).on("click", ".telechargerCertificatBtn", function(e) {
    e.preventDefault(); // Empêche le comportement par défaut du lien

    var congeId = $(this).attr("conge_id");

    $.ajax({
        type: 'GET',
        url: '/admin/telecharger-certificat/' + congeId,
        success: function(response) {
            if (response.status === 'error') {
                // Affichez une alerte d'erreur avec SweetAlert2
                Swal.fire({
                    icon: 'error',
                    title: 'téléchargement invalide',
                    text: response.message
                });
            } else {
                // Téléchargez le fichier en utilisant le lien original
                window.location.href = '/admin/telecharger-certificat/' + congeId;
            }
        }
    });
});


$(document).on("click", ".AccepterRemplacementAbsenceStatut", function() {
    var absenceId = $(this).attr("absence_id");
   
    $.ajax({
        headers: {
            'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                 } ,
        type: 'post',
        url:'/admin/accepter-remplacement-absence-status',
        data: { absence_id: absenceId },
        success: function(resp) {
            if (resp.status === 'success') {
                // Si le statut de la réponse est 'success', affichez une alerte de succès avec SweetAlert2
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: 'La demande de remplacement d\'absence a été accepté avec succès.'
                }).then(function() {
                    // Après avoir cliqué sur le bouton de l'alerte, rechargez la page
                    location.reload();
                });
          
        }else {
            // Si le statut de la réponse est 'error', affichez une alerte d'erreur avec SweetAlert2 et le message de la réponse
            Swal.fire({
                icon: 'error',
                title: 'acceptation invalide',
                text: resp.message
            });
        }
    },
        error: function() {
            alert("Error");
        }
    });
});


 
$(document).on("click", ".RefuserRemplacementAbsenceStatut", function() {
    var absenceId = $(this).attr("absence_id");
   
    $.ajax({
        headers: {
            'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
                 } ,
        type: 'post',
        url:'/admin/refuser-remplacement-absence-status',
        data: { status: 'refusé', absence_id: absenceId },
        success: function(resp) {

            if (resp.status === 'success') {
                // Si le statut de la réponse est 'success', affichez une alerte de succès avec SweetAlert2
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: 'La demande de remplacement d\'absence a été refusé avec succès.'
                }).then(function() {
                    // Après avoir cliqué sur le bouton de l'alerte, rechargez la page
                    location.reload();
                });
          
        }
           
        },
        error: function() {
            alert("Error");
        }
    });
});


























































































  });