<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class SortieNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $hospitalisationHistory;

    public function __construct($hospitalisationHistory)
    {
        $this->hospitalisationHistory = $hospitalisationHistory;
    }

    public function via($notifiable)
    {
        return ['database']; // You can add 'mail' or other channels
    }

    public function toDatabase($notifiable)
    {
        return [
            'hospitalisation_id' => $this->hospitalisationHistory->hospitalisation_id,
            'doctor_id' => $this->hospitalisationHistory->doctor_id,
            'motif_sortie' => $this->hospitalisationHistory->motif_sortie,
            'date_sortie' => $this->hospitalisationHistory->date_sortie,
        ];
    }
}
