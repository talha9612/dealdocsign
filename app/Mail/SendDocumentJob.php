<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendDocumentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $email;
    private $resepName;
    private $document;
    private $documentId; // Add this property
    
    public function __construct($email, $resepName, $document)
    {
        $this->email = $email;
        $this->resepName = $resepName;
        $this->document = $document;
        $this->documentId = $document->id; // Set the document ID
    }

    public function handle()
    {
        $senderAddress = 'your_email_address@example.com';
    
        \Mail::send('emails.document', ['document' => $this->document, 'resepName' => $this->resepName], function ($message) use ($senderAddress) {
            $message->from($senderAddress);
            $message->to($this->email);
            $message->subject('Document Sent');
        });
    }
}
