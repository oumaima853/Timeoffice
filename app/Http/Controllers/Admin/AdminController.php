<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Validation ;
use Illuminate\Support\Facades\Hash;
use App\Models\Employe;
use App\Models\TypeEmploye; 
use App\Models\Poste; 
use App\Models\Service; 
use Illuminate\Support\Facades\Validator;


use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;


class AdminController extends Controller
{
    


    public function login(Request $request){

         // pour la formulaire
          if($request->isMethod('POST')){
            // récupérer les données de la formulaire
                  $data = $request->all();
                  //validation des données
                 $rules = [
                    'email' => 'required|email|max:255',
                   'password' => 'required|min:8',
                ];
                
                $customMessages = [
                    'email.required' => 'Ce champ est obligatoire.',
                    'email.email' => 'Veuillez entrer une adresse e-mail valide.',
                    'password.required' => 'Password is required',
                    'password.min' => 'Ce champ doit contenir au moins :min caractères.',
                ];
                
                $this->validate($request, $rules, $customMessages);



                 // tester si l'authentificateur  est admin  (avec le guard 'admin')

                 if (Auth::guard('admin')->attempt([
                    'email'=>$data['email'] , 
                    'password' =>$data['password'],
                    'est_admin' => true, // assurer que l'utilisateur est un admin 
                    ])) {

                        //remenber admin email and password avec cookies
                        if( isset($data['remember']) && !empty($data['remember']) ){

                            setcookie("email",$data['email'],time()+3600);
                            setcookie("password",$data['password'],time()+3600);

                        }else{
                            setcookie("email","");
                            setcookie("password","");

                        }

                  // Rediriger vers la page de gestion des horaires (url)
                   return redirect("/admin/gestion-horaires");


                  } else if (Auth::guard('employe')->attempt([
                    //dd(Auth::guard('employe')->user()),
                    'email' => $data['email'],
                    'password' => $data['password'],
                    'est_admin' => false ,// assurer que l'utilisateur n'est pas un admin
                ])
            ) {

                //remenber admin email and password with cookies
                if( isset($data['remember']) && !empty($data['remember']) ){

                    setcookie("email",$data['email'],time()+3600);
                    setcookie("password",$data['password'],time()+3600);

                }else{
                    setcookie("email","");
                    setcookie("password","");

                }
                  // Rediriger vers la page  des horaires (url)
                  return redirect("/employe/horaires");
            }






           // Rediriger vers la page de connexion avec une erreur si l'authentification échoue
                return redirect()->back()->with( "error_message" , "Invalide Email or Password !");
            
                       
                                 }

         // pour afficher la vue 
        return view('login');
    }



    public function logout(){

        Auth::guard('admin')->logout();
        return redirect('login');
    }


    public function updatePassword(Request $request){
        Session::put('active_page','update-password');
        if($request->isMethod('post')){
            $data = $request->all();
            $rules = [
                'current_pwd' => 'required',
                'new_pwd' => 'required|min:8',
                'confirm_pwd' => 'required|same:new_pwd',
            ];
    
            $customMessages = [
                'current_pwd.required' => 'Veuillez entrer votre mot de passe actuel.',
                'new_pwd.required' => 'Veuillez saisir un nouveau mot de passe.',
                'new_pwd.min' => 'Le nouveau mot de passe doit comporter au moins 8 caractères.',
                'confirm_pwd.required' => 'Veuillez confirmer votre nouveau mot de passe.',
                'confirm_pwd.same' => 'Le nouveau mot de passe et le mot de passe de confirmation ne correspondent pas.',
            ];
    
            $validator = Validator::make($data, $rules, $customMessages);
            
    //  récupérer les message d'erreur de validation pour les afficher 
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }




            // vérifier si  current password est correcte
            //il faut crypter le mot de passe saisie pour la comparer avec le mdp crytpté stoké dans la base des données 
            if(Hash::check($data['current_pwd'],Auth::guard('admin')->user()->password)){
                // vérifer si la nouvelle mdp et confirm mdp sont semblable
                if($data['new_pwd']==$data['confirm_pwd']){
                    // Update new password
                    Employe::where('id',Auth::guard('admin')->user()->id)->update(['password'=>bcrypt($data['new_pwd'])]);
                    return redirect()->back()->with('success_message','Le mot de passe a été modifié avec succès!');
                }else{
                    return redirect()->back()->with('error_message','Votre mot de passe actuel est incorrect!');

                }
            }
        }
        return view('admin.update_password');
    }







    public function checkCurrentPassword(Request $request){
        $data = $request->all();
        if(Hash::check($data['current_pwd'],Auth::guard('admin')->user()->password)){
            return "true";
        }else{
            return "false";
        }
    }
    



   public function updateDetails(Request $request){
    
        // Définir la valeur de session pour la page active
        Session::put('active_page', 'update-details');
    if($request->isMethod('POST')){
        $data = $request->all();
    // Définir les règles de validation
     $rules = [
    'admin_nom' => 'required|string|max:255',
    'admin_prenom' => 'required|string|max:255',
    'admin_num_tel' => 'required|numeric|digits:8',
    'admin_adresse' => 'required|string|max:255',
    'admin_date_naissance' => 'required|date|before:today',
    'admin_date_arrivée' => 'required|date|before:today',
    'admin_email' => 'required|email|max:255',
    'admin_image' => 'image|mimes:jpeg,jpg,png,gif|max:2048',
      ];
  
    // Définir les messages d'erreur personnalisés
    $customMessages = [
    'admin_nom.required' => 'Le nom est obligatoire.',
    'admin_prenom.required' => 'Le prénom est obligatoire.',
    'admin_num_tel.required' => 'Le numéro de téléphone est obligatoire.',
    'admin_adresse.required' => 'L\'adresse est obligatoire.',
    'admin_date_naissance.required' => 'La date de naissance est obligatoire.',
    'admin_date_naissance.before' => 'La date de naissance doit être avant aujourd\'hui.',
    'admin_date_arrivée.required' => 'La date d\'arrivée est obligatoire.',
    'admin_date_arrivée.before' => 'La date d\'arrivée doit être avant aujourd\'hui.',
    'admin_email.required' => 'L\'email est obligatoire.',
    'admin_email.email' => 'Veuillez entrer une adresse e-mail valide.',
    'admin_num_tel.digits' => 'Veuillez entrer un numéro de téléphone de 8 chiffres.',
    'admin_image.image' => 'Veuillez télécharger une image valide.',
    'admin_image.mimes' => 'Formats d\'images autorisés : jpeg, jpg, png, gif.',
    'admin_image.max' => 'La taille de l\'image ne doit pas dépasser 2 Mo.',

      ];
  
      $validator = Validator::make($data, $rules, $customMessages);
    
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

    // changer l'image de  admin 
    if($request->hasFile('admin_image')){
        //stocker l'image récupérée dans la variable $image_tmp
        $image_tmp = $request->file('admin_image');
        //vérifie si le fichier a été correctement uploadé sans erreur
        if($image_tmp->isValid()){
            // récupérer l'extension de l'image
            $extension = $image_tmp->getClientOriginalExtension();
            // générer un nouveau nom aléatoire d'image
            $imageName = rand(111,99999).'.'.$extension;
            //stocker le chemin de stockage de l'image dans $image_path
            $image_path = 'admin/images/photos/'.$imageName;
            //créer une instance de l'image et la enregistrer
            Image::make($image_tmp)->save($image_path);        }
    }else if(!empty($data['current_image'])){
        $imageName = $data['current_image'];
    }else{
        $imageName = "";
    }

//update admin details
   Employe::where('email' , Auth::guard('admin')->user()->email)->update([
    'nom' => $data['admin_nom'],
    'prenom' => $data['admin_prenom'],
    'num_tel' => $data['admin_num_tel'],
    'adresse' => $data['admin_adresse'],
    'date_naissance' => $data['admin_date_naissance'],
    'date_arrivé' => $data['admin_date_arrivée'],
    'email' => $data['admin_email'],
    'image' => $imageName,

]);

return redirect()->back()->with('success_message','Admin details has been updated Successfully!');

    }
    return view('admin.update_details');

   }




   public function gestionEmploye(Request $request , $id=null){
    //allumer le modéle courrant
    Session::put('active_page', 'gestion-employe');

    //ici typeEmploye correspond la méthode de la relation one to many entre les table employe et type_employe dans le modéle employe 
    $allEmployes = Employe::with('typeEmploye')->where('est_admin','false')->get();
   
                         //tester si id existe alors edit sinon create!!
        if($id==""){
            $title = "Add employe";
            $employe = new Employe;
            $message ="employe Added Successfully";
        }else{
            $title ="Edit employe";
            $employe =Employe::find($id);
            $message ="employe updated Successfully";
        }

        $typeEmployes = TypeEmploye::all();
        $postes = Poste::with('service')->get();

        if($request->isMethod('post')){
            //récupération de tout les données 
            $data = $request->all();
            $selectedTypeEmploye = $request->input('type'); 
            $selectedPoste = $request->input('poste_service'); 
          // echo "<pre>"; print_r($data);  die;

// Définir les règles de validation  
               $rules = [
                      'nom' => 'required|string|max:255',
                      'prenom' => 'required|string|max:255',
                      'num' => 'required|numeric|digits:8',
                      'adresse' => 'required|string|max:255',
                      'date_naissance' => 'required|date|before:today',
                      'date_arrivée' => 'required|date|before:today',
                      'email' => 'required|email|max:255',
                      'type' => 'required',
                      'poste_service' => 'required',
                         ];
  
                    // Définir les messages d'erreur personnalisés
                    $customMessages = [
                   'nom.required' => 'Le nom est obligatoire.',
                   'prenom.required' => 'Le prénom est obligatoire.',
                   'num.required' => 'Le numéro de téléphone est obligatoire.',
                   'adresse.required' => 'L\'adresse est obligatoire.',
                   'date_naissance.required' => 'La date de naissance est obligatoire.',
                   'date_naissance.before' => 'La date de naissance doit être avant aujourd\'hui.',
                   'date_arrivée.required' => 'La date d\'arrivée est obligatoire.',
                   'date_arrivée.before' => 'La date d\'arrivée doit être avant aujourd\'hui.',
                   'email.required' => 'L\'email est obligatoire.',
                   'email.email' => 'Veuillez entrer une adresse e-mail valide.',
                   'num.digits' => 'Veuillez entrer un numéro de téléphone de 8 chiffres.',
                   'type.required' => 'Le type d\'employe est obligatoire.',
                   'poste_service.required' => 'Le service et poste sont obligatoires.',

                                     ];
  
         // Valider les données entrantes
        $validator = Validator::make($data, $rules, $customMessages);

        // Vérifier si la validation a échoué
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

                       


// ... (vérification si email existe (uniquement pour la création d'un nouvel employé))
        if($id==""){
            //tester si email existe ou non 
            $employeCount = Employe::where('email',$data['email'])->count();
            if($employeCount>0){
                return redirect()->back()->with('error_message','employe déjà existe !');
            }
           
        }
 
 // ... (enregistrement/mise à jour de l'employé)
        $employe->nom = $data['nom'];
        $employe->prenom = $data['prenom'];
        $employe->num_tel = $data['num'];
        $employe->adresse = $data['adresse'];
        $employe->date_naissance = $data['date_naissance'];
        $employe->date_arrivé = $data['date_arrivée'];
        if($id==""){
        $employe->email = $data['email'];
        }
        $employe->type_employe_id = $selectedTypeEmploye;
        $employe->poste_id = $selectedPoste;
        $employe->est_admin = false;
        $employe->save();
        return redirect('admin/gestion-employe')->with('success_message',$message);

    }



// pour voir le vue ( table des employes) de la vue gestion_employe.blade.php
     return view('admin.gestionEmploye.gestion_employe')->with(compact('allEmployes','title','employe' , 'typeEmployes','postes'));
}


public function deleteEmploye($id)
{
    Employe::where('id',$id)->delete();
    return redirect()->back()->with('success_message','employe deleted successfully');

}


public function AddEditEmploye(Request $request , $id=null)
    {
        Session::put('active_page', 'gestion-employe');
        //tester si id existe alors edit sinon create!!
        if($id==""){
            $title = "Add employe";
            $employe = new Employe;
            $message ="employe Added Successfully";
        }else{
            $title ="Edit employe";
            $employe =Employe::find($id);
            $message ="employe updated Successfully";
        }

        $typeEmployes = TypeEmploye::all();
        $postes = Poste::with('service')->get();

        if($request->isMethod('post')){
            $data = $request->all();
            $selectedTypeEmploye = $request->input('type'); // Replace 'type_employe' with your actual dropdown name
            $selectedPoste = $request->input('poste_service'); // Replace 'poste' with your actual dropdown name
          // echo "<pre>"; print_r($data);  die;

// Définir les règles de validation
$rules = [
    'nom' => 'required|string|max:255',
    'prenom' => 'required|string|max:255',
    'num' => 'required|numeric|digits:8',
    'adresse' => 'required|string|max:255',
    'date_naissance' => 'required|date|before:today',
    'date_arrivée' => 'required|date|before:today',
    'email' => 'required|email|max:255',
    'type' => 'required',
    'poste_service' => 'required',
];
  
    // Définir les messages d'erreur personnalisés
    $customMessages = [
    'nom.required' => 'Le nom est obligatoire.',
    'prenom.required' => 'Le prénom est obligatoire.',
    'num.required' => 'Le numéro de téléphone est obligatoire.',
    'adresse.required' => 'L\'adresse est obligatoire.',
    'date_naissance.required' => 'La date de naissance est obligatoire.',
    'date_naissance.before' => 'La date de naissance doit être avant aujourd\'hui.',
    'date_arrivée.required' => 'La date d\'arrivée est obligatoire.',
    'date_arrivée.before' => 'La date d\'arrivée doit être avant aujourd\'hui.',
    'email.required' => 'L\'email est obligatoire.',
    'email.email' => 'Veuillez entrer une adresse e-mail valide.',
    'num.digits' => 'Veuillez entrer un numéro de téléphone de 8 chiffres.',
    'type.required' => 'Le type d\'employe est obligatoire.',
    'poste_service.required' => 'Le service et poste sont obligatoires.',

      ];
  
     // Valider les données entrantes
     $this->validate($request, $rules, $customMessages);


        //create
        if($id==""){
            //tester si email existe ou non 
            $employeCount = Employe::where('email',$data['email'])->count();
            if($employeCount>0){
                return redirect()->back()->with('error_message','employe déjà existe !');
            }
           
        }

        //ajouter employe // update employe
        $employe->nom = $data['nom'];
        $employe->prenom = $data['prenom'];
        $employe->num_tel = $data['num'];
        $employe->adresse = $data['adresse'];
        $employe->date_naissance = $data['date_naissance'];
        $employe->date_arrivé = $data['date_arrivée'];
        if($id==""){
        $employe->email = $data['email'];
        }
        $employe->type_employe_id = $selectedTypeEmploye;
        $employe->poste_id = $selectedPoste;
        $employe->est_admin = false;
        $employe->save();
        return redirect('admin/gestion-employe')->with('success_message',$message);



        }
        // c a d qu'on peut utiliser la variable $title dans la page add-edit-cms-page
        return view('admin.gestionEmploye.modalsEmploye.add_edit_employe')->with(compact('title','employe' , 'typeEmployes','postes'));

    }





















}
