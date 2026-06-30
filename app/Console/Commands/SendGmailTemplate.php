<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use App\Mail\NotificationEmail;

#[Signature('email:test {email}')]
#[Description('Send test email')]
class SendGmailTemplate extends Command
{

    public function handle()
    {
        $email = $this->argument('email');

        $user = User::first(); 
        
        $this->line((new NotificationEmail($user))->render());
        
        Mail::to($email)->send(new NotificationEmail($user));

        $this->info("Test email sent to {$email}");
    }
}