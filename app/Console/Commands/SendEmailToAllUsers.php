<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Mail\NotificationEmail;

#[Signature('app:send-email-to-all-users')]
#[Description('Command description')]
class SendEmailToAllUsers extends Command
{
    /**
     * Execute the console command.
     */
    public $signature = 'email:send-all';

    public $description = 'Send a notification email to all registered users';


    public function handle() {

    User::chunk(100, function ($users) {
            foreach ($users as $user) {
                try {
                    Mail::to($user->email)->queue(new NotificationEmail($user));
                    $this->info("Email sent to: {$user->email}");
                } catch (\Exception $e) {
                    $this->error("Failed to send to {$user->email}: " . $e->getMessage());
                }
            }
        });

        $this->info('Email dispatch process completed.');
    }
}
