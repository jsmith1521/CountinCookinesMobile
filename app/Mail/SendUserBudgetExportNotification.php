<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Attachment;
use app\Models\User;

class SendUserBudgetExportNotification extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(public User $user, public string $fileName)
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Countin Cookies - Budget export is ready',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'senduserbudgetexportnotificationView',
            with: [
                'user' => $this->user,
                'fileName' => $this->fileName,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [
            // Attachment::fromPath('/path/to/file')
            //     ->as('filename.pdf')
            //     ->withMime('application/pdf'),
            // Attachment::fromStorage('/path/to/file')
            //     ->as('filename.pdf')
            //     ->withMime('application/pdf'),
            // Attachment::fromStorageDisk('s3', '/path/to/file')
            //     ->as('name.pdf')
            //     ->withMime('application/pdf'),
            // Attachment::fromData(fn() => $this->pdf, 'Report.pdf')
            //     ->withMime('application/pdf'),
        ];
    }
}
