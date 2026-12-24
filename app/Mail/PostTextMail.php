<?php

namespace App\Mail;

use App\Helpers\Email;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Mustache\Engine;

class PostTextMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

   

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(private Email $email_model)
    {
        
    }

    public function getTextTemplate(): ?string
    {
        $template = $this->email_model->getTemplate();

        return $template->text_template;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $data = $this->email_model->getPlaceholders();
        $email_body = (new Engine)->render(
            $this->getTextTemplate(),
            $data
        );

        return $this
            ->subject($this->email_model->getSubject())
            ->withSymfonyMessage(fn ($message) => $message->text($email_body));
    }
}
