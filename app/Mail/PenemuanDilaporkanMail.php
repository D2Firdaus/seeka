<?php

namespace App\Mail;

use App\Models\Item;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PenemuanDilaporkanMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Buat email pemberitahuan bahwa seseorang mengajukan penemuan untuk laporan kehilangan.
     */
    public function __construct(
        public Item $lostItem,
        public Item $foundItem,
        public User $finder,
        public string $findingDescription,
    ) {}

    /**
     * Susun subjek email notifikasi penemuan.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Ada Laporan Penemuan untuk Barang Hilang Anda',
        );
    }

    /**
     * Tentukan template HTML dan teks untuk isi email penemuan.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.penemuan.dilaporkan',
            text: 'emails.penemuan.dilaporkan-text',
        );
    }
}
