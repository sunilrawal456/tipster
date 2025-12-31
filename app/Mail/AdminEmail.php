<?php

namespace App\Mail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;


class AdminEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $details;
    public $videoPath;

    public function __construct($details, $videoPath)
    {
        $this->details = $details;
        $this->videoPath = $videoPath;
    }

    public function build()
    {
        $email = $this->subject('New Carrier Submission')
                      ->view('admin.carrier.email');

        // If file exists, attach it
        if ($this->videoPath && file_exists(public_path($this->videoPath))) {
            $email->attach(public_path($this->videoPath), [
                'as' => basename($this->videoPath),
                'mime' => mime_content_type(public_path($this->videoPath)),
            ]);
        }

        return $email;
    }
}
