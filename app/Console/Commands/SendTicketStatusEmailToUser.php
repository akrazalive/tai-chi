<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Ticket;
use App\Models\Settings;

class SendTicketStatusEmailToUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-ticket-status-email-to-user {ticket_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email notification to user when ticket status changes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $ticket_id = $this->argument('ticket_id');
        $ticket = Ticket::with([
            'user',
            'typeOfIssue',
            'businessImpact',
            'priority',
            'work_type',
            'current_assigned_staffs.staff'
        ])->find($ticket_id);

        if (!$ticket) {
            $this->error('Ticket not found with ID: ' . $ticket_id);
            return 1;
        }

        $user = $ticket->user;
        if (!$user) {
            $this->error('User not found for ticket ID: ' . $ticket_id);
            return 1;
        }

        if (empty($user->email)) {
            $this->warn('User does not have an email address');
            return 1;
        }

        // Determine status label
        $statusLabels = [
            TICKET_STATUS_OPEN => 'Pending',
            TICKET_STATUS_ACCEPTED => 'In Progress',
            TICKET_STATUS_ON_PROGRESS => 'In Progress',
            TICKET_STATUS_START_WORK => 'Work Started',
            TICKET_STATUS_CLOSED => 'Completed',
        ];

        $statusLabel = $statusLabels[$ticket->status] ?? 'Unknown';

        if ($ticket->status == TICKET_STATUS_OPEN) {
            $email_message = "We would like to inform you that your ticket has been successfully registered with the following details:";
        } else {
            $email_message = "We would like to inform you that your ticket status has been updated with the following details:";
        }

        // Get assigned staff names
        $assignedStaffNames = [];
        if ($ticket->current_assigned_staffs && $ticket->current_assigned_staffs->count() > 0) {
            foreach ($ticket->current_assigned_staffs as $assignment) {
                if ($assignment->staff) {
                    $assignedStaffNames[] = $assignment->staff->name ?? $assignment->staff->first_name ?? 'Staff';
                }
            }
        }

        // Prepare email data
        $emailData = [
            'user_name' => $user->name ?? $user->first_name ?? 'Valued Customer',
            'ticket_id' => $ticket->ticket_id,
            'ticket_subject' => $ticket->title ?? 'Support Request',
            'description' => $ticket->description ?? '',
            'submitted_date' => $ticket->created_at ? $ticket->created_at->format('d-m-Y H:i:s') : date('d-m-Y H:i:s'),
            'status' => $statusLabel,
            'email_message' => $email_message,
            'type_of_issue' => $ticket->typeOfIssue->title ?? '',
            'business_impact' => $ticket->businessImpact->title ?? '',
            'priority' => $ticket->priority->title ?? '',
            'work_type' => $ticket->work_type->title ?? '',
            'assigned_staff' => implode(', ', $assignedStaffNames),
            'source' => ucfirst($ticket->source ?? 'Normal'),
            'support_email' => Settings::first()->site_email ?? config('mail.from.address'),
        ];

        // Render the email template
        $mailbody = view('emails.ticket_status_notification', $emailData)->render();

        // Prepare email subject
        if ($ticket->status == TICKET_STATUS_OPEN) {
            $subject = "New Ticket Created - " . $ticket->ticket_id;
        } else {
            $subject = 'Ticket Status Update - ' . $ticket->ticket_id . ' - ' . $statusLabel;
        }

        // Send email using send_email helper
        try {
            $result = send_email($user->email, $subject, $mailbody);

            if ($result) {
                $this->info('Email sent successfully to: ' . $user->email);
                return 0;
            } else {
                $this->error('Failed to send email to: ' . $user->email);
                return 1;
            }
        } catch (\Exception $e) {
            $this->error('Email sending failed: ' . $e->getMessage());
            return 1;
        }
    }
}
