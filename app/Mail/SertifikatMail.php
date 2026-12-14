<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SertifikatMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $namaPenerima;
    public string $nomorSertifikat;
    public string $judulSertifikat;
    public string $mailSubject;
    public string $filePath;
    public string $fileName;
    public string $mimeType;

    public function __construct(
        string $namaPenerima,
        string $nomorSertifikat,
        string $judulSertifikat,
        string $mailSubject,
        string $filePath,
        string $fileName,
        string $mimeType
    ) {
        $this->namaPenerima    = $namaPenerima;
        $this->nomorSertifikat = $nomorSertifikat;
        $this->judulSertifikat = $judulSertifikat;
        $this->mailSubject     = $mailSubject;
        $this->filePath        = $filePath;
        $this->fileName        = $fileName;
        $this->mimeType        = $mimeType;
    }

    public function build()
    {
        return $this->subject($this->mailSubject)
            ->view('emails.sertifikat')
            ->attach($this->filePath, [
                'as'   => $this->fileName,
                'mime' => $this->mimeType,
            ]);
    }
}