<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SendSeverityEmail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @return $this
     */
    //protected $email;
    protected $new_arr;
    protected $log;
    public function __construct($new_arr, $log)
    {
       //$this->email = $email;
       $this->new_arr = $new_arr;
       $this->log = $log;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        //$email = $this->email;
        $new_arr = $this->new_arr;
        $log = $this->log;
        return $this->subject('Centralized Error Severity')->view('email.SeverityEmail', compact('new_arr', 'log'));
    }
}
