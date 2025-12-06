<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Employe;
use App\Models\Absence;
use App\Notifications\ReponseAbsenceNotification;



class AbsenceAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function demandeRemplacementNotifications(Request $request)
    {
        // Récupérer toutes les notifications d'absences de l'utilisateur actuellement authentifié
        $notifications = Auth::guard('admin')->user()->notifications()->where('type', 'App\Notifications\DemandeRemplacementAbsence')->get();
        

 // Initialiser un tableau pour stocker les absences récupérées
 $absencesDisponibles = [];

 // Itérer sur les notifications
 foreach ($notifications as $notification) {
     if (isset($notification->data['absence_id'])) {
         // Récupérer l'absence correspondante
         $absence = Absence::with('employe', 'remplaceur')->find($notification->data['absence_id']);

         // Vérifier si l'absence existe et si elle n'a pas déjà été remplacée
         if ($absence && $absence->remplaceur_id === null) {
             // Vérifier le statut de l'absence dans la table Absences
             if ($absence->statut === 'en_attente') {
                 // Ajouter l'absence aux absences disponibles
                 $absencesDisponibles[] = $absence;
             }
         }
     }
 }



        return view('admin.absences.absences_remplacement_notifications')->with(compact('notifications','absencesDisponibles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function listeAbsences()
    {
        Session::put('active_page', 'cms_pages');
        //tout les absences , car le statut d'absence est déstiné pour le remplacement d'absence n'est pas au absence elle meme!!.
        $absences = Absence::with('employe','remplaceur')->get();   

        return view('admin.absences.liste_absences')->with(compact('absences'));



    }

    public function accepterRemplacementAbsenceStatut(Request $request)
    {
        if ($request->ajax()) {

        // Récupérer l'ID du congé à partir de la requête
            $absenceId = $request->input('absence_id');
            // Vérifier si le congé existe
             $absence = Absence::find($absenceId);
            //recupérer le rempleceur à partir de son notification !!
            
            $notifications = Auth::guard('admin')->user()->notifications()->where('type', 'App\Notifications\DemandeRemplacementAbsence')->get();
            
            // Initialiser la variable pour le remplaçant
        $remplaceurId = null;

        // Itérer sur les notifications pour trouver le remplaçant
        foreach ($notifications as $notification) {
            if ($notification->data['absence_id'] == $absenceId) {
                $remplaceurId = $notification->data['remplaceur_id'];
                break;
            }
        }


            if($absence){
                

                   if ($remplaceurId) {
            $employe = Employe::find($remplaceurId);
                if ($employe) {
                    // Vérifiez si nbr_jours_pris est nulle
                    if ($employe->nbr_heure_supp === null) {
                        if($absence->periode_absence === 'soir' || $absence->periode_absence === 'matin' ){
                            $employe->nbr_heure_supp = 8 ;
                        }else if($absence->periode_absence === 'nuit'  ){
                            $employe->nbr_heure_supp = 10 ;

                        }
                    } else {
                        if($absence->periode_absence === 'soir' || $absence->periode_absence === 'matin' ){
                            $employe->nbr_heure_supp += 8 ;
                        }else if($absence->periode_absence === 'nuit'  ){
                            $employe->nbr_heure_supp += 10 ;

                        }
                    

                    }

               // Mettre à jour le statut du congé en "approuvé"
              $absence->statut = 'approuvé';
              $absence->remplaceur_id=$remplaceurId;
              $absence->save();  


                    $employe->save();
                    $employe->notify(new ReponseAbsenceNotification($absence->id, $absence->employe_id,  'Votre demande de remplacement d\'absence a été approuvée.'));

                }
                }
            
                   
                   




                   // Retourner une réponse JSON pour indiquer le succès
                   return response()->json(['status' => 'success', 'message' => 'La demande de remplacement d\'absence a été approuvé avec succès.']);
              


            
            
            } else {
                // Retourner une réponse JSON pour indiquer que le congé n'existe pas
                return response()->json(['status' => 'error', 'message' => 'La demande de remplacement d\'absence n\'existe pas.']);
            }
  
          }
      }



      public function refuserRemplacementAbsenceStatut(Request $request)
{
    if ($request->ajax()) {
        // Récupérer l'ID du congé à partir de la requête
        $absenceId = $request->input('absence_id');
        // Vérifier si le congé existe
        $absence = Absence::find($absenceId);
        //recupérer le rempleceur à partir de son notification !!
            
        $notifications = Auth::guard('admin')->user()->notifications()->where('type', 'App\Notifications\DemandeRemplacementAbsence')->get();
            
        // Initialiser la variable pour le remplaçant
    $remplaceurId = null;

    // Itérer sur les notifications pour trouver le remplaçant
    foreach ($notifications as $notification) {
        if ($notification->data['absence_id'] == $absenceId) {
            $remplaceurId = $notification->data['remplaceur_id'];
            break;
        }
    }






        // je n'utilise pas VerifierConge($conge) ,car l'admin peu réfuser une demande meme si elle valide !!
        if($absence){

            if ($remplaceurId) {
                //pour notifier l'employé
                $employe = Employe::find($remplaceurId);
        // Mettre à jour le statut du congé en "approuvé"
         $absence->statut = 'refusé';
         $absence->save();   
         if ($employe) {         
         $employe->notify(new ReponseAbsenceNotification($absence->id, $absence->employe_id,  'Votre demande de remplacement d\'absence a été refusée.'));
         }
         // Retourner une réponse JSON pour indiquer le succès
         return response()->json(['status' => 'success', 'message' => 'La demande de remplacement d\'absence a été refusé avec succès.']);
        
        }
        
        }
    

        
}
}























    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
