<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

#[Signature('app:send-gmail')]
#[Description('Command description')]
class SendGmail extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        Mail::raw('Testing Gmail SMTP', function ($message) {
        $message->to('sharshada2402@gmail.com')
                ->subject('SMTP Test');
    });

    $this->info('Mail sent');
    }
}
