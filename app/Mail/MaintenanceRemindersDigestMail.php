<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Daily Maintenance Planner digest (MaintenanceReminderService::sendDailyDigests).
 * Not queued: it is sent from a background process already and must not
 * depend on a queue worker running.
 */
class MaintenanceRemindersDigestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $company;
    public $reminders;

    public function __construct($company, array $reminders)
    {
        $this->company = $company;
        $this->reminders = $reminders;
    }

    public function build()
    {
        $overdue = collect($this->reminders)->where('status', 'overdue')->count();

        return $this->view('emails.maintenance_reminders_digest')
            ->from($this->company->noreply)
            ->subject('Maintenance Reminders: ' . count($this->reminders) . ' item(s) due'
                . ($overdue ? " ({$overdue} overdue)" : ''));
    }
}
