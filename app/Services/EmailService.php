<?php

namespace App\Services;

use App\Contracts\Receipt;
use App\Enums\EmailType;
use App\Helpers\Email;
use App\Mail\PostHtmlMail;
use App\Mail\PostTextMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    /**
     * Sends an email to a list of recipients, split into chunks of 1 and queues them.
     */
    public function sendQueue(Receipt $receipt, Email $email): void
    {
        $this->sendToPrimaryContact($receipt, $email);
        $this->sendToGroups($receipt, $email);
    }

    private function sendToPrimaryContact(Receipt $receipt, Email $email): void
    {
        // Split the email collection into chunks of 1 recipient
        $email_collection = $receipt->getEmailCollection();

        $chunks = $email_collection->chunk(1);
        $count = 0;
        // Loop through the chunks and send an email to each one
        foreach ($chunks as $chunk) {
            // Log the transaction id and the recipients being sent to
            Log::debug('Sending to the queue', [
                'TransactionId' => $email->getTransactionId(),
                'To' => $chunk,
            ]);

            $this->queueMailable($chunk, $email);
            $count++;
        }
        Log::debug('Sent '.$count.' emails to primary contact list');
    }

    private function sendToGroups(Receipt $receipt, Email $email): void
    {
        $groupEmails = $receipt->getGroupEmailCollection();

        Log::debug('Sending the email to the group contact list', [
            'TransactionId' => $email->getTransactionId(),
            'To' => $groupEmails,
        ]);

        $count = $groupEmails->count();

        if ($count > 0) {
            // TODO: Consider recipient privacy — chunk by 1 or use Mail::bcc($groupEmails) so group members don't see each other's addresses.
            $this->queueMailable($groupEmails, $email);
        }

        Log::debug('Sent '.$count.' emails to group contact list');
    }

    private function queueMailable(mixed $recipients, Email $email): void
    {
        $mailable = $email->getEmailType() === EmailType::Html
            ? new PostHtmlMail($email)
            : new PostTextMail($email);

        Mail::to($recipients)->queue($mailable->onQueue('emails'));
    }
}
