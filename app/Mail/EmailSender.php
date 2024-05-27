<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmailSender extends Mailable
{
    use Queueable, SerializesModels;

    public $data;
    public $subject;
    public $message;

    public function __construct($data, $subject, $message)
    {
        $this->data = $data;
        $this->subject = $subject;
        $this->message = $message;
    }

    public function build()
    {
        
        return $this->view('EmailTemplate.Act-Report-Email-Forward')
        ->with('data', $this->data)
        ->with('message', $this->message) // Pass the correct variable
        ->subject($this->subject);

    }
}


// return $this->view('EmailTemplate.Act-Report-Email-Forward')