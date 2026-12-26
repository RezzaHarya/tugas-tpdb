<?php

namespace App\Mail;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Invoice $invoice)
    {
        $this->invoice->loadMissing([
            'pesanan.customer',
            'pesanan.cabang',
            'pesanan.bahan',
            'pesanan.ukuran',
            'pesanan.jenisSablon',
        ]);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Invoice {$this->invoice->nomor_invoice} - Duta Media Sablon & Konveksi",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice',
            with: ['invoice' => $this->invoice, 'pesanan' => $this->invoice->pesanan],
        );
    }

    public function attachments(): array
    {
        $invoice = $this->invoice;

        return [
            Attachment::fromData(
                fn () => Pdf::loadView('invoice.pdf', [
                    'invoice' => $invoice,
                    'pesanan' => $invoice->pesanan,
                ])->setPaper('a4', 'portrait')->output(),
                "{$invoice->nomor_invoice}.pdf",
            )->withMime('application/pdf'),
        ];
    }
}
