<?php

namespace App\Mail;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendDocumentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $email;
    private $resepName;
    private $document;
    private $documentId;
    private $view; 

    public function __construct($email, $resepName, $document)
    {
        $this->email = $email;
        $this->resepName = $resepName;
        $this->document = $document;
        $this->documentId = $document->primary_id;
        $this->view = $document->view; 
    }

    public function handle()
    {
        if ($this->document->expires_at) {
            $expiresAt = Carbon::parse($this->document->expires_at);
            if ($expiresAt->isPast()) {
                return;
            }
        }
    
        $senderAddress = 'your_email_address@example.com';
    
        $linkText = ($this->view == 2) ? 'Link Expired' : 'View Document'; // add this line
    
        \Mail::send('emails.document', ['document' => $this->document, 'resepName' => $this->resepName, 'linkText' => $linkText], function ($message) use ($senderAddress) {
            $message->from($senderAddress);
            $message->to($this->email);
            $message->subject('Document Sent');
        });
    }
}
