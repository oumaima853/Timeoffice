<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Conge;
use App\Models\Employe;




class DemanderConge extends Notification
{
    use Queueable;
    private $congeId;
    private $demandeurId;


    /**
     * Create a new notification instance.
     */
    public function __construct( $congeId , $demandeurId )
    {
        $this->congeId = $congeId;
        $this->demandeurId = $demandeurId;


    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

   
    public function toArray(object $notifiable): array
    {

        $conge=Conge::find($this->congeId);
        $demandeur = Employe::find($this->demandeurId);
        
        //ces données sont stocker dans la colonne data de la table notifications
        return [
            'conge_id' => $this->congeId,
            'demandeur_nom' => $demandeur->nom,
            'demandeur_prenom' => $demandeur->prenom,
            'demandeur_photo' => $demandeur->image,
            'type_conge' => $conge->typeConge->nom_conge,
            'statut' => $conge->statut,
            'typeNotification' => 'notifierCongeAdmin',



        ];
       
    }
}
