<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Conge;
use Illuminate\Support\Facades\Response;


class CertificatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function telechargerCertificat($id)
{
    // Récupérez le chemin du fichier du certificat médical à partir de l'ID du congé
    $conge = Conge::findOrFail($id);
    $cheminCertificat = 'admin/images/photos/' . $conge->photo; 
// Vérifiez si le chemin du certificat médical est vide ou null
if (!empty($conge->photo)) {
    // Téléchargez le fichier en utilisant Response::download()
    return Response::download($cheminCertificat);
} 
    // Retournez une réponse JSON avec un message d'erreur
    return response()->json(['status' => 'error', 'message' => 'Ce congé n\'a pas de certificat médical.']);



   
    


    
}






    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
