<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Absence;
use App\Models\Employe;

class DemanderAbsence extends Notification
{
    use Queueable;
    private $absenceId;
    private $demandeurId;

    /**
     * Create a new notification instance.
     */
    public function __construct($absenceId , $demandeurId )
    {
        $this->absenceId = $absenceId;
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
        $absence=Absence::find($this->absenceId);
        $demandeur = Employe::find($this->demandeurId);
        return [
            //passer tout les données d'absences dans la notification pour les utiliser dans la vue notifications_absences
            'absence_id' => $this->absenceId,
            'demandeur_nom' => $demandeur->nom,
            'demandeur_prenom' => $demandeur->prenom,
            'demandeur_photo' => $demandeur->image,
            'statut' => $absence->statut,
            'nbr_jours' => $absence->nbr_jours_absence,
            'periode' => $absence->periode_absence,
            'raison' => $absence->raison,
            'date_debut' => $absence->date_debut,
            'date_fin' => $absence->date_fin,
            'typeNotification' => 'notifierAbsenceTout',
        ];
    }
}
