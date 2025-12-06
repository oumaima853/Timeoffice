<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;
use App\Models\Absence;
use App\Models\Employe;

class ReponseAbsenceNotification extends Notification
{
    use Queueable;
    private $absenceId;
    private $remplaceurId;
    private $titre;

    /**
     * Create a new notification instance.
     */
    public function __construct($absenceId, $remplaceurId, $titre)
    {
        $this->absenceId = $absenceId;
        $this->remplaceurId = $remplaceurId;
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

    
    public function toArray(object $notifiable): array
    {
        $absence=Absence::find($this->absenceId);
        $remplaceur = Employe::find($this->remplaceurId);
        $admin = Employe::where('est_admin', true)->first();
        return [
            'absence_id' => $this->absenceId,
            'remplaceur_nom' => $remplaceur->nom,
            'remplaceur_prenom' => $remplaceur->prenom,
            'admin_photo' => $admin->image,
            
            'typeNotification' => 'notifierReponseAbsence',
            'titre' => $this->titre ,
        ];
    }
}
