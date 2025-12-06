<?php

namespace App\Http\Controllers\Employe;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Validation ;
use Illuminate\Support\Facades\Hash;
use App\Models\Employe;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;


class EmployeController extends Controller
{
    public function dashboard_employe(){
        //Highlight Current Open Module
        Session::put('active_page', 'dashboard');
         return view('employe.dashboard_employe');
    }


    public function logout(){

        Auth::guard('employe')->logout();
        return redirect('login');
    }

   
    public function updatePasswordEmlploye(Request $request){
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
    
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }


            // Check if current password is correct
            if(Hash::check($data['current_pwd'],Auth::guard('employe')->user()->password)){
                // Check if new password and confirm password are matching
                if($data['new_pwd']==$data['confirm_pwd']){
                    // Update new password
                    Employe::where('id',Auth::guard('employe')->user()->id)->update(['password'=>bcrypt($data['new_pwd'])]);
                    return redirect()->back()->with('success_message','Password has been updated Successfully!');
                }else{
                    return redirect()->back()->with('error_message','Your current password is Incorrect!');
                }
            }
        }
        return view('employe.update_password_employe');
    }


    public function checkCurrentPassword(Request $request){
        $data = $request->all();
        if(Hash::check($data['current_pwd'],Auth::guard('employe')->user()->password)){
            return "true";
        }else{
            return "false";
        }
    }


    public function updateDetailsEmlploye(Request $request){
    
        // Définir la valeur de session pour la page active
      //  Session::put('active_page', 'update-details');
    if($request->isMethod('POST')){
        $data = $request->all();
    // Définir les règles de validation
     $rules = [
    'employe_nom' => 'required|string|max:255',
    'employe_prenom' => 'required|string|max:255',
    'employe_num_tel' => 'required|numeric|digits:8',
    'employe_adresse' => 'required|string|max:255',
    'employe_date_naissance' => 'required|date|before:today',
    'employe_date_arrivée' => 'required|date|before:today',
    'employe_email' => 'required|email|max:255',
    'employe_image' => 'image|mimes:jpeg,jpg,png,gif|max:2048',
      ];
  
    // Définir les messages d'erreur personnalisés
    $customMessages = [
    'employe_nom.required' => 'Le nom est obligatoire.',
    'employe_prenom.required' => 'Le prénom est obligatoire.',
    'employe_num_tel.required' => 'Le numéro de téléphone est obligatoire.',
    'employe_adresse.required' => 'L\'adresse est obligatoire.',
    'employe_date_naissance.required' => 'La date de naissance est obligatoire.',
    'employe_date_naissance.before' => 'La date de naissance doit être avant aujourd\'hui.',
    'employe_date_arrivée.required' => 'La date d\'arrivée est obligatoire.',
    'employe_date_arrivée.before' => 'La date d\'arrivée doit être avant aujourd\'hui.',
    'employe_email.required' => 'L\'email est obligatoire.',
    'employe_email.email' => 'Veuillez entrer une adresse e-mail valide.',
    'employe_num_tel.digits' => 'Veuillez entrer un numéro de téléphone de 8 chiffres.',
    'employe_image.image' => 'Veuillez télécharger une image valide.',
    'employe_image.mimes' => 'Formats d\'images autorisés : jpeg, jpg, png, gif.',
    'employe_image.max' => 'La taille de l\'image ne doit pas dépasser 2 Mo.',

      ];
  
      $validator = Validator::make($data, $rules, $customMessages);
    
            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }

    // Upload Admin Image
    if($request->hasFile('employe_image')){
        $image_tmp = $request->file('employe_image');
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

//update admin details
   Employe::where('email' , Auth::guard('employe')->user()->email)->update([
    'nom' => $data['employe_nom'],
    'prenom' => $data['employe_prenom'],
    'num_tel' => $data['employe_num_tel'],
    'adresse' => $data['employe_adresse'],
    'date_naissance' => $data['employe_date_naissance'],
    'date_arrivé' => $data['employe_date_arrivée'],
    'email' => $data['employe_email'],
    'image' => $imageName,

]);

return redirect()->back()->with('success_message','Employe details has been updated Successfully!');

    }
    return view('employe.update_details_employe');

   }

















}
