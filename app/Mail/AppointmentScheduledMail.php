<?php

namespace App\Mail;

use App\Models\Admin\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AppointmentScheduledMail extends Mailable
{
    use Queueable, SerializesModels;

    public Appointment $appointment;
    public ?string $doctorName;
    public ?string $scheduledAt;

    public function __construct(Appointment $appointment, ?string $doctorName = null, ?string $scheduledAt = null)
    {
        $this->appointment = $appointment;
        $this->doctorName = $doctorName;
        $this->scheduledAt = $scheduledAt;
    }

    public function build()
    {
        return $this->subject('Your Appointment at Al Burhan Healthcare')
            ->view('emails.appointment_scheduled')
            ->with([
                'appointment' => $this->appointment,
                'doctorName'  => $this->doctorName,
                'scheduledAt' => $this->scheduledAt,
            ]);
    }
}
