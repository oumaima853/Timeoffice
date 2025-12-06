<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\Conge;
use App\Models\Employe;

class ReponseCongeNotification extends Notification
{
    use Queueable;
    private $congeId;
    private $demandeurId;
    private $statut;
    private $titre;

    /**
     * Create a new notification instance.
     */
    public function __construct($congeId, $demandeurId, $statut, $titre)
    {
        $this->congeId = $congeId;
        $this->demandeurId = $demandeurId;
        $this->statut = $statut;
        $this->titre = $titre;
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

    /**
     * Get the mail representation of the notification.
     */
  
    public function toArray(object $notifiable): array
    {
        $conge=Conge::find($this->congeId);
        $demandeur = Employe::find($this->demandeurId);
        $admin = Employe::where('est_admin', true)->first();

        return [
            'conge_id' => $this->congeId,
            'demandeur_nom' => $demandeur->nom,
            'demandeur_prenom' => $demandeur->prenom,
            'admin_photo' => $admin->image,
            'statut' => $this->statut,
            'typeNotification' => 'notifierReponseConge',
            'titre' => $this->titre ,
        ];
    }
}
