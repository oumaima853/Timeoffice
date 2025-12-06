<?php

namespace App\Http\Controllers\Employe;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Employe;
use App\Models\Absence;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Notifications\DemanderAbsence;
use Illuminate\Support\Facades\Notification;
use App\Notifications\DemandeRemplacementAbsence;


class AbsenceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function gestionAbsence(Request $request , $id=null)
    {
 //allumer le modéle courrant
 Session::put('active_page', 'cms_pages');

 // Récupérer l'ID de l'employé authentifié
 $employe_id = Auth::guard('employe')->id();

 // Récupérer les absence de l'employé authentifié
 //j'ai filtrer avec '->where('statut', 'en_attente')' , car si l'admin traite la demande de l'employé ( change statut) , elle ne sera pas apparus dans la table d'où il ne peut pas modifier ou supprimer une demande déjà traité par l'admin
 $absences = Absence::where('employe_id', $employe_id)->where('statut', 'en_attente')->with('employe','remplaceur')->get();   

 //tester si id existe alors edit sinon create!!
 if($id==""){
    $title = "déclarer une absence";
    $absence = new Absence;
    $message ="demande envoyé avec succés !";
    //tester l'existance de congé , pour envoyer une notification au admin en cas de création et non pas en cas de modification de congé
    $nouveau_absence = true;
}else{
    $title ="modifier un congé";
    $absence =Absence::find($id);
    $message ="demande modifié avec succés !";
    $nouveau_absence = false;

}
          
if($request->isMethod('post')){


    //récupération de tout les données 
    $data = $request->all();
    //la récupération de option dans la liste déroulente se fait à travers son attribut value
    $nombreJours = $request->input('nbr_jours');
    $periode = $request->input('periode'); 

    // Définir les règles de validation  // ... (validation et traitement des données)
    $rules = [
        'raison' => 'required|string|max:20',
        'nbr_jours' => 'required',
        'periode' => 'required',
        'date_debut' => 'required|date|after:today',
        'date_fin' => 'required|date',
        
    ];

    // Définir les messages d'erreur personnalisés
    $customMessages = [
        'raison.required' => 'Le raison d\'absence est obligatoire.',
        'raison.max' => 'Le nombre de caractére de raison d\'absence ne doit pas passer 20 caractéres.',
        'nbr_jours.required' => 'Le nombre de jours d\'absence est obligatoire.',
        'periode.required' => 'La période d\'absence est obligatoire.',
        'date_fin.required' => 'La date de fin d\'absence est obligatoire.',
        'date_debut.required' => 'La date de debut d\'absence est obligatoire.',
        'date_debut.after' => 'La date de debut d\'absence doit être aprés aujourd\'hui.',
        //'date_fin.after' => 'La date de fin d\'absence doit être après La date de debut d\'absence',
    
          ];

        // Valider les données entrantes
        $validator = Validator::make($data, $rules, $customMessages);

        // Vérifier si la validation a échoué
         if ($validator->fails()) {
             return redirect()->back()->withErrors($validator)->withInput();
               }
 
               //ajouter absence // update absence
               $absence->employe_id = Auth::id();
               $absence->remplaceur_id = null;
               $absence->statut = 'en_attente';
               $absence->periode_absence = $periode;
               $absence->raison = $data['raison'];
               $absence->nbr_jours_absence = $nombreJours;
               $absence->nbr_max_absence = 2;

               $absence->date_debut = $data['date_debut'];
               $absence->date_fin = $data['date_fin'];
               $absence->necessite = false;
               
               $absence->save();

               // Récupérer l'administrateur
               $users = Employe::where('id','!=', auth()->user()->id)->get();
               // Vérifier si un administrateur existe
if ($nouveau_absence) {
    // Envoyer la notification à l'administrateur
    $demandeurId = $absence->employe_id;
    Notification::send($users,new DemanderAbsence($absence->id, $demandeurId));
}
               
              
              return redirect('employe/gestion-absences')->with('success_message',$message);



}



 return view('employe.absences.gestion_absences') ->with(compact('absences','title','absence'));

}

    /**
     * Show the form for creating a new resource.
     */






    public function ListeAbsences()
    {
        Session::put('active_page', 'cms_pages');

        $employe_id = Auth::guard('employe')->id();

        // Récupérer les congés de l'employé authentifié
        $absences = Absence::where('employe_id', $employe_id)->with('employe','remplaceur')->get();
        //dd($CmsPage);
        //array pour cmspages.blade.php !!
        $remplacements = Absence::where('remplaceur_id', $employe_id)->with('employe','remplaceur')->get();
        return view('employe.absences.liste_absences')->with(compact('absences','remplacements'));
    }







    /**
     * Store a newly created resource in storage.
     */
    public function AbsencesNotifications(Request $request)
    { 
        //table de remplacement des absences


        // Récupérer les absence de l'employé authentifié
        $employe_id = Auth::guard('employe')->id();

        // ici , je fait deuc conditions, l'une pour que lemployé ne peut pas remplacer sa demande d'absence ( ne récupérer son demande d'absence dans son table de remplacement ) , et l'autre pour ne pas remplacer une demande déjà remplacé (ou traité par l'admin qui modifie le statut en approuvé ) 
        $absences = Absence::where('employe_id','!=', $employe_id)->whereIn('statut', ['en_attente', 'refusé'])->with('employe','remplaceur')->get();   

        return view('employe.absences.absences_notifications')->with(compact('absences'));

    }

    /**
     * Display the specified resource.
     */
    public function NotifierRemplacement(Request $request)
    {
        if ($request->ajax()) {
             // Récupérer l'ID du congé à partir de la requête de ajax : data{..}
             $absenceId = $request->input('absence_id');
             //récupérer l'objet absence 
             $absence = Absence::find($absenceId);

              // Récupérer l'administrateur
             $admin = Employe::where('est_admin', true)->first();
             if ($admin && $absence) {
                // id de l'employé qui déclare la demande d'absence
                 $demandeurId = $absence->employe_id;
                 // id de l'employé qui veut remplacer cette absence/ employé
                 $remplaceurId= Auth::id();
                 // Envoyer la notification à l'administrateur
                $admin->notify(new DemandeRemplacementAbsence($absence->id, $demandeurId,$remplaceurId));

// Retournez une réponse JSON avec un message d'erreur
return response()->json(['status' => 'success', 'message' => 'La demande de remplacement se fait avec succès.']);


             }

        }
        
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
    public function deleteAbsence($id)
    {
        Absence::where('id',$id)->delete();
        return redirect()->back()->with('success_message','absence deleted successfully');
    
    }
}
