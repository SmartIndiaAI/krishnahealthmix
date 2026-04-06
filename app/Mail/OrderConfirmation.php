<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $isAdmin;
    public $isFailed;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order, $isAdmin = false, $isFailed = false)
    {
        $this->order = $order;
        $this->isAdmin = $isAdmin;
        $this->isFailed = $isFailed;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $status = $this->isFailed ? 'FAILED' : 'SUCCESSFUL';
        $prefix = $this->isAdmin ? 'Admin Alert: ' : '';
        
        return new Envelope(
            subject: $prefix . 'Krishna Order ' . $status . ' (#'. $this->order->id .')',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.order_status',
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
