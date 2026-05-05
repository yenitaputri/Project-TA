<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;

class ReminderContractMail extends Mailable
{
    public $customer;

    public function __construct($customer)
    {
        $this->customer = $customer;
    }

    public function build()
    {
        return $this->subject('Reminder Kontrak Pelanggan')
                    ->view('emails.reminder_kontrak');
    }
}