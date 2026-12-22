<?php

namespace App\Mail;

use App\Helpers\Email;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Mustache\Engine;

class PostHtmlMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $email_model;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(Email $email_model)
    {
        $this->email_model = $email_model;
    }

    public function getHtmlTemplate(): ?string
    {
        $template = $this->email_model->getTemplate();

        return $template->html_template;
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
            $this->getHtmlTemplate(),
            $data
        );

        return $this
            ->subject($this->email_model->getSubject())
            ->html($email_body)
            ->with($data);
    }
}
