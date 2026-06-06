<?php
namespace App\Mail;
use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\{Content, Envelope};
use Illuminate\Queue\SerializesModels;

class ContactMessageMail extends Mailable {
    use Queueable, SerializesModels;
    public function __construct(public Contact $contact) {}
    public function envelope(): Envelope {
        return new Envelope(subject: 'Pesan Baru: '.($this->contact->subject ?: 'Kontak Website'));
    }
    public function content(): Content {
        return new Content(view: 'emails.contact');
    }
}
