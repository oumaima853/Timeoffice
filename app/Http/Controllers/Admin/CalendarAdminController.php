<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event; 
use App\Models\Employe; 
use App\Models\Service; 

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;



class CalendarAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function gestionHoraires( Request $request )
    {
       

//passer les employé au liste déroulante 

       // $employes = Employe::all();

// Récupérer les employés avec leurs postes et services
$employes = Employe::with('poste.service')->get()->groupBy(function ($employe) {
  return $employe->poste->service->nom_service; // Assurez-vous que le modèle Service a un attribut 'nom'
});


        //afficher les horaires de admin par défaut 
        $adminId = Auth::guard('admin')->id();


        $events = Event::where('employe_id', $adminId)->with('employe')->get();
        // Add ID to each event object (if needed, can be done in view)
        $events = $events->map(function ($event) {
            $color = ''; // Initialize color
            if ($event->title === 'matin') {
              $color = '#64D1F1'; // Yellow for matin
            } else if ($event->title === 'soir') {
              $color = '#F5EB45'; // Blue for soir
            } else if ($event->title === 'nuit') {
              $color = '#BA63FA'; // Green for après-midi
            } else {
              $color = '#F43627'; // Green for après-midi
            }
      
            return [
              'id' => $event->id, // Add the ID property
              'employe_id' => $event->employe_id, // Add the ID property
      
              'title' => $event->title,
              'start' => $event->start,
              'end' => $event->end,
              'color' => $color,
              // Add other event properties if needed (optional)
            ];
          });
          

    
        return view('admin.horaires.gestion_horaires')->with(compact('employes','events'));
    
    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function fetchEvents(Request $request)
    {




      if ($request->ajax()) {
        $employeeId = $request->query('employeeId');
    
        // Check if employeeId exists (optional, handled in gestionHoraires if needed)
    
        $events = Event::where('employe_id', $employeeId)->with('employe')->get();
    
        // Add ID to each event object (if needed, can be done in view)
        $events = $events->map(function ($event) {
          $color = ''; // Initialize color
          if ($event->title === 'matin') {
            $color = '#64D1F1'; // Yellow for matin
          } else if ($event->title === 'soir') {
            $color = '#F5EB45'; // Blue for soir
          } else if ($event->title === 'nuit') {
            $color = '#BA63FA'; // Green for après-midi
          } else {
            $color = '#F43627'; // Green for après-midi
          }
    
          return [
            'id' => $event->id, // Add the ID property
            'employe_id' => $event->employe_id, // Add the ID property
    
            'title' => $event->title,
            'start' => $event->start,
            'end' => $event->end,
            'color' => $color,
            // Add other event properties if needed (optional)
          ];
        });
    
        return response()->json($events);
      }
    
      return abort(404); // Handle non-AJAX requests (optional)
    }
    


    /**
     * Store a newly created resource in storage.
     */
    public function AjouterHoraires(Request $request)
    {
        //valider le input de modal
        $request->validate([
           'title' =>'required|string'
        ]);

              

        //enregister les données dans la base de données
        $event = Event::create([

            'title' => $request->title,
            'start' => $request->start,
            'end' => $request->end,
            'employe_id' => $request->employeeId,


        ]);
        $color = null;

        if ($event->title === 'matin') {
            $color = '#64D1F1'; // Yellow for matin
          } else if ($event->title === 'soir') {
            $color = '#F5EB45'; // Blue for soir
          } else if ($event->title === 'nuit') {
            $color = '#BA63FA'; // Green for après-midi
          }else  {
            $color = '#F43627'; // Green for après-midi
          }


        return response()->json([
            'id' => $event->id,
            'start' => $event->start,
            'end' => $event->end,
            'title' => $event->title,
            'color' => $color ? $color: '',

        ]);

      //  return response()->json($employeeId);
    
    }

    /**
     * Display the specified resource.
     */
    public function UpdateHoraires(Request $request, $id)
    {
        $event = Event::find($id);
        if(! $event) {
            return response()->json([
                'error' => 'Unable to locate the event'
            ], 404);
        }
        $event->update([
            'start' => $request->start,
            'end' => $request->end,
        ]);
        return response()->json('Event updated');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function DeleteHoraires($id)
    {
        $event = Event::find($id);
        if(! $event) {
            return response()->json([
                'error' => 'Unable to locate the event'
            ], 404);
        }
        // supprimer l'événement dans la BD
        $event->delete();
        //envoyer le id de l'événement au ajax pour le supprimer dans le calendrier 
        return $id;
    }


    /**
     * Update the specified resource in storage.
     */
  
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
