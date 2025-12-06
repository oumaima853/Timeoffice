<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conge;
use App\Models\Employe;
use App\Notifications\ReponseCongeNotification;
use Illuminate\Support\Facades\Auth;




use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;


class CongeAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function demandeConge()
    {
        Session::put('active_page', 'cms_pages');
             //"with" , pour relations one to many entre conge et type_conge/employe



        // Récupérer toutes les demandes de congé en attente
    $demandes_EnAttentes = Conge::where('statut', 'en_attente')->with('typeConge', 'employe')->get();

    // Récupérer toutes les demandes de congé acceptées
    $demandes = Conge::where('statut','!=', 'en_attente')->get();
     
        
        return view('admin.liste_conges.demande_conges')->with(compact('demandes_EnAttentes','demandes'));
    }



    public function CongeTraités()
    {
        Session::put('active_page', 'cms_pages');
             //"with" , pour relations one to many entre conge et type_conge/employe




    // Récupérer toutes les demandes de congé acceptées
    $demandes = Conge::where('statut','!=', 'en_attente')->get();
     
        
        return view('admin.liste_conges.listeCongesTraités')->with(compact('demandes'));
    }




    /**
     * Show the form for creating a new resource.
     */
    public function accepterCongeStatut(Request $request)
    {
        if ($request->ajax()) {
            

        // Récupérer l'ID du congé à partir de la requête
            $congeId = $request->input('conge_id');
            // Vérifier si le congé existe
             $conge = Conge::find($congeId);


            if($conge){
                if($conge->VerifierConge($conge)){

                    // Mettre à jour le statut du congé en "approuvé"
                    $conge->statut = 'approuve';
                   $conge->save();  

                   // Mettre à jour le nombre de jours pris par l'employé
                $employe = Employe::find($conge->employe_id);
                if ($employe) {
                    // Vérifiez si nbr_jours_pris est nulle
                    if ($employe->nbr_conge_pris === null) {
                        $employe->nbr_conge_pris = $conge->nbr_jours;
                    } else {
                        $employe->nbr_conge_pris += $conge->nbr_jours;
                    }
                    $employe->save();
                    $employe->notify(new ReponseCongeNotification($conge->id, $conge->employe_id, 'approuve', 'Votre demande de congé a été approuvée.'));

                }
                   
                   




                   // Retourner une réponse JSON pour indiquer le succès
                   return response()->json(['status' => 'success', 'message' => 'Le congé a été approuvé avec succès.']);
                } else{
                    // Retourner une réponse JSON pour indiquer que le congé n'est pas valide
                    return response()->json(['status' => 'error', 'message' => 'Le congé n\'a pas pu être approuvé, car ce employe n\'a pas le doit de prendre ce congé']);
                }


            
            
            } else {
                // Retourner une réponse JSON pour indiquer que le congé n'existe pas
                return response()->json(['status' => 'error', 'message' => 'Le congé n\'existe pas.']);
            }
  
          }
      }

public function refuserCongeStatut(Request $request)
{
    if ($request->ajax()) {
        // Récupérer l'ID du congé à partir de la requête
        $congeId = $request->input('conge_id');
        // Vérifier si le congé existe
         $conge = Conge::find($congeId);
         $employe = Employe::find($conge->employe_id);
        // je n'utilise pas VerifierConge($conge) ,car l'admin peu réfuser une demande meme si elle valide !!
        if($conge){
        // Mettre à jour le statut du congé en "approuvé"
         $conge->statut = 'refuse';
         $conge->save();   
         if ($employe) {         
         $employe->notify(new ReponseCongeNotification($conge->id, $conge->employe_id, 'approuve', 'Votre demande de congé a été refusée.'));
         }
         // Retourner une réponse JSON pour indiquer le succès
         return response()->json(['status' => 'success', 'message' => 'Le congé a été refusé avec succès.']);
        
        
        
        }
    


}
}


public function markAllAsRead()
{
    $user = Auth::guard('admin')->user(); // Get the user object

    // Filter unread notifications by type (optional)
    $unreadReponseCongeNotifications = $user->unreadNotifications;

    // Mark filtered notifications as read (if any)
    if ($unreadReponseCongeNotifications->count() > 0) {
        $unreadReponseCongeNotifications->markAsRead();
    }

    return redirect()->back(); // Redirect back to the previous page



   
}
    

    /**
     * Store a newly created resource in storage.
     */
    public function enregisterDetail(Request $request, $id)
    {
        // Retrieve the congé record using the provided ID
        $conge = Conge::find($id);
    
        if ($request->isMethod('post')) {

            //récupération de tout les données 
            $data = $request->all();

            // Update the congé record with the entered reason
            //$raison = $request->input('raison');
            // Validate the request
            $rules = [
                'raison' => 'required|string|max:255',

            ];
           
            $customMessages = [
                'raison.required' => 'Le raison est obligatoire.',
                'raison.max' => 'La longueur de la raison ne doit pas dépasser 255 caractères.',
            ];

            // Valider les données entrantes
            $validator = Validator::make($data, $rules, $customMessages);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
                  }

    
            // Update the congé record with the entered reason
            $conge->raison = $data['raison'];;
    
            // Save the updated congé record to the database
            if ($conge->save()) {
                return redirect('admin/liste-conges')->with('success_message', 'Le congé a été détaillé avec succès.');

            } 
        }
        return redirect()->back()->with('error_message','Méthode non autorisée.');

    }
    

    /**
     * Display the specified resource.
     */
    public function show(Conge $conge)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Conge $conge)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Conge $conge)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Conge $conge)
    {
        //
    }
}
