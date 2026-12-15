<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TwoFactorOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $code;
    public string $userName;

    public function __construct(string $code, string $userName)
    {
        $this->code = $code;
        $this->userName = $userName;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kode Verifikasi Login (OTP) - AYE Bouquet & Gift',
        );
    }

    public function content(): Content
    {
        return new Content(
            htmlString: "
                <div style='font-family: Arial, sans-serif; max-width: 480px; margin: 0 auto; padding: 24px; background-color: #FCFBF7; border: 1px solid #EFE9DE; border-radius: 16px; color: #4A3E39;'>
                    <h2 style='margin: 0 0 8px; color: #944745;'>AYE Bouquet & Gift Pati</h2>
                    <p style='margin: 0 0 16px; font-size: 14px;'>Halo <strong>{$this->userName}</strong>,</p>
                    <p style='margin: 0 0 16px; font-size: 14px;'>Gunakan kode verifikasi 6 digit berikut untuk menyelesaikan proses masuk ke Portal Pengelola:</p>
                    <div style='background-color: #FCEEE9; border: 1px dashed #944745; border-radius: 12px; padding: 16px; text-align: center; margin-bottom: 16px;'>
                        <span style='font-size: 28px; font-weight: bold; letter-spacing: 8px; color: #944745;'>{$this->code}</span>
                    </div>
                    <p style='margin: 0 0 8px; font-size: 12px; color: #8C7A70;'>Kode ini hanya berlaku selama <strong>5 menit</strong>. Jangan bagikan kode ini kepada siapa pun.</p>
                </div>
            "
        );
    }
}