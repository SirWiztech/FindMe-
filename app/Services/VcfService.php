<?php

namespace App\Services;

use App\Models\ContactFile;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VcfService
{
    public function download(ContactFile $file): StreamedResponse
    {
        $name = str($file->city->name)->slug()."-{$file->number}.vcf";

        return response()->streamDownload(function () use ($file) {
            foreach ($file->contacts()->lazyById() as $contact) {
                $label = $this->escape("{$contact->business_name} (FindMe)");
                echo "BEGIN:VCARD\r\nVERSION:3.0\r\nN:;{$label};;;\r\nFN:{$label}\r\nTEL;TYPE=CELL:+{$contact->phone}\r\nEND:VCARD\r\n";
            }
        }, $name, ['Content-Type' => 'text/vcard; charset=utf-8']);
    }

    private function escape(string $value): string
    {
        return str_replace(['\\', ';', ',', "\r", "\n"], ['\\\\', '\;', '\,', '', ' '], $value);
    }
}
