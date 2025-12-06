<?php

namespace App\Http\Controllers\Employe;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event; 
use App\Models\Employe; 
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class CalendarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function Horaires(Request $request)
    {
       
            $employeeId = Auth::guard('employe')->id();
        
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
              } else  {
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
            


        
            return view('employe.horaires.horaires')->with(compact('events'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function fetchColleagues(Request $request)
    {
      $start = $request->eventStart;
      $end = $request->eventEnd;
       //récupérer l'employé authentifier ( n'est pas son id !!)
      $employe = auth()->user() ;

      // récupérer le id de dervice de employé auth à travers la relattion poste
    $userServiceId = $employe->poste->service_id;

    // récupérer les employés ayant le meme service_id que l'employé auth
    $colleaguesInSameService = Employe::whereHas('poste', function ($query) use ($userServiceId) {
        $query->where('service_id', $userServiceId);
    })->pluck('id');



    // récupérer les events des collégues  ayant le meme service et le meme jours de travail ( tout le jours n'est pas seulement le quart de travail !!)
      $eventCollegues = Event::whereIn('employe_id', $colleaguesInSameService)
      ->where('start', $start)->where('end', $end)
      ->where('employe_id','!=', auth()->user()->id)
        ->where('end', $end)
        ->with('employe')
        ->get(); // S'assurer qu'il n'y a pas de doublons;
    
      return response()->json($eventCollegues);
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
