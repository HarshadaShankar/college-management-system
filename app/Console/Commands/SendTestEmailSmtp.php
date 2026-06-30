<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

#[Signature('app:send-test-email-smtp')]
#[Description('Command description')]
class SendTestEmailSmtp extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {

        Mail::raw('SMTP Test Mail from Laravel', function ($message) {
            $message->to('sharshada2402@gmail.com')
                ->subject('SMTP Test');
        });

        $this->info('Mail sent successfully!');
    }
}
