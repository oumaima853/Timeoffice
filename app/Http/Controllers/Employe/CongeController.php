<?php

namespace App\Http\Controllers\Employe;

use App\Http\Controllers\Controller;
use App\Models\Conge;
use App\Models\TypeConge;
use App\Models\Employe;
use Intervention\Image\Facades\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Notifications\DemanderConge;
use Illuminate\Notifications\Notification;





class CongeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function gestionConge(Request $request , $id=null)
    {
        //allumer le modéle courrant
        Session::put('active_page', 'cms_pages');

        // Récupérer l'ID de l'employé authentifié
        $employe_id = Auth::guard('employe')->id();
    
        // Récupérer les congés de l'employé authentifié
        $conges = Conge::where('employe_id', $employe_id)->where('statut', 'en_attente')->with('typeConge')->get();

        //tester si id existe alors edit sinon create!!
        if($id==""){
            $title = "demander un congé";
            $conge = new Conge;
            $message ="demande envoyé avec succés !";
            //tester l'existance de congé , pour envoyer une notification au admin en cas de création et non pas en cas de modification de congé
            $nouveau_conge = true;
        }else{
            $title ="modifier un congé";
            $conge =Conge::find($id);
            $message ="demande modifié avec succés !";
            $nouveau_conge = false;

        }

        $typeConges = TypeConge::all();

        if($request->isMethod('post')){


            //récupération de tout les données 
            $data = $request->all();
            //la récupération de option dans la liste déroulente se fait à travers son attribut value
            $typeCongeSelected = $request->input('type_conge'); 

// Définir les règles de validation  // ... (validation et traitement des données)
            $rules = [
                'type_conge' => 'required',
                'photo_medicale' => 'image|mimes:jpeg,jpg,png,gif|max:2048',
                'date_debut' => 'required|date|after:today',
                'date_fin' => 'required|date|after:date_debut',
                'nbr' => 'required|numeric',
                
            ];

  // Définir les messages d'erreur personnalisés
            $customMessages = [
                'type_conge.required' => 'Le type de congé est obligatoire.',
                'admin_num_tel.required' => 'Le numéro de téléphone est obligatoire.',
                'nbr.required' => 'Le nombre de jours à prendre  est obligatoire.',
                'date_debut.required' => 'La date de debut de congé est obligatoire.',
                'date_debut.before' => 'La date de debut de congé doit être après aujourd\'hui.',
                'date_fin.required' => 'La date de fin de congé est obligatoire.',
                'date_fin.after' => 'La date de fin de congé doit être après La date de debut de congé',
                'photo_medicale.image' => 'Veuillez télécharger une image valide.',
                'photo_medicale.mimes' => 'Formats d\'images autorisés : jpeg, jpg, png, gif.',
                'photo_medicale.max' => 'La taille de l\'image ne doit pas dépasser 2 Mo.',
            
                  ];

              // Valider les données entrantes
              $validator = Validator::make($data, $rules, $customMessages);

             // Vérifier si la validation a échoué
              if ($validator->fails()) {
                  return redirect()->back()->withErrors($validator)->withInput();
                    }

                  // Upload Admin Image
                 if($request->hasFile('photo_medicale')){
                        $image_tmp = $request->file('photo_medicale');
                       if($image_tmp->isValid()){
                       // Get Image Extension
                      $extension = $image_tmp->getClientOriginalExtension();
                      // Generate New Image Name
                     $imageName = rand(111,99999).'.'.$extension;
                     $image_path = 'admin/images/photos/'.$imageName;
                     Image::make($image_tmp)->save($image_path);        }
                    }else if(!empty($data['current_image'])){
                        $imageName = $data['current_image'];
                        }else{
                           $imageName = "";
                               }




                     // obliger l'employer de téléchargeer une certificat pour le type de congé " congé maladie" 
                         if ((empty($imageName)) && $typeCongeSelected === 'Congé maladie'){
                                  return redirect()->back()->with('error_message','certificat obligatoire pour le type congé maladie !');
                        }

                      // puisque $typeCongeSelected correspond au nom de congé(pour vérifier certificat) , or je doit avoir l'id de type de conge pour le stocker dans la table conge , il faut chercher ce id à travers nom($typeCongeSelected) dans la table TypeConge 
                      //récupérer l'enregistrement ayant le nom $typeCongeSelected
                      $type_conge = TypeConge::where('nom_conge', $typeCongeSelected)->first();
                      //avoir l'id de type de congé séléctionner
                      $type_congeId = $type_conge->id;


                    //ajouter congé // update congé
                    $conge->type_conge_id = $type_congeId;
                    $conge->employe_id = Auth::id();
                    $conge->date_debut = $data['date_debut'];
                    $conge->date_fin = $data['date_fin'];
                    $conge->statut = 'en_attente';
                    $conge->nbr_jours = $data['nbr'];
                    $conge->photo = $imageName;
                    
                    $conge->save();
                   // Récupérer l'administrateur
$admin = Employe::where('est_admin', true)->first();

// Vérifier si un administrateur existe
if ($admin && $nouveau_conge) {
    // Envoyer la notification à l'administrateur
    $demandeurId = $conge->employe_id;
    $admin->notify(new DemanderConge($conge->id, $demandeurId));
} else {
    // Traitement en cas d'erreur (par exemple, aucun administrateur trouvé)
}

                    return redirect('employe/gestion-conges')->with('success_message',$message);

        }

 // c a d qu'on peut utiliser la variable $title dans la page add-edit-cms-page

        return view('employe.conges.gestion_conges') ->with(compact('title','conge','typeConges','conges'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       // $getIdNotification = DB::table('notifications')->where('data->conge_id',$conge->id)->pluck('id');
        //DB::table('notifications')->where('id',$getIdNotification)->update(['read_at'=>now()]);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function SuivreStatutConges()
    {
        //allumer le modéle courrant
        Session::put('active_page', 'cms_pages');

        // Récupérer l'ID de l'employé authentifié
        $employe_id = Auth::guard('employe')->id();
    
        // Récupérer les congés de l'employé authentifié
        $conges = Conge::where('employe_id', $employe_id)->where('statut', 'en_attente')->with('typeConge')->get();




        return view('employe.conges.suivre_statut_conges')->with(compact('conges'));
    }




   


    public function ListeConges()
    {
        Session::put('active_page', 'cms_pages');

        $employe_id = Auth::guard('employe')->id();
        $admin = Employe::where('est_admin', true)->get();
       // $admin = Employe::find($admin_id);



        // Récupérer les congés de l'employé authentifié
        $conges = Conge::where('employe_id', $employe_id)->where('statut','!=', 'en_attente')->with('employe','typeConge')->get();
        //array pour cmspages.blade.php !!
        return view('employe.conges.liste_conges')->with(compact('conges','admin'));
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
    public function deleteConge($id)
    {
        Conge::where('id',$id)->delete();
        return redirect()->back()->with('success_message','congé deleted successfully');
    
    }
}
