<?php

namespace App\Mail;

use App\Models\RecruitmentReminder;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Staff email for a recruitment reminder (RecruitmentReminderService).
 * Not queued - it already runs in a background process. Never name
 * properties $from / $to (Mailable uses them).
 */
class RecruitmentReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $company;
    public $reminder;

    public function __construct($company, RecruitmentReminder $reminder)
    {
        $this->company = $company;
        $this->reminder = $reminder;
    }

    public function build()
    {
        $days = $this->reminder->daysLeft();
        $when = $days < 0 ? 'OVERDUE' : ($days === 0 ? 'due today' : 'due ' . $this->reminder->due_at->format('d M Y'));

        $mail = $this->view('emails.recruitment_reminder', [
                'company' => $this->company,
                'reminder' => $this->reminder,
                'candidate' => $this->reminder->candidate,
                'daysLeft' => $days,
            ])
            ->subject("Recruitment reminder {$when}: {$this->reminder->title}");

        if ($this->company->noreply) {
            $mail->from($this->company->noreply, $this->company->name);
        }

        return $mail;
    }
}
