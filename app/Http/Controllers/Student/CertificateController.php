<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PDF;

class CertificateController extends Controller
{
    public function download(Certificate $certificate)
    {
        // Verify certificate ownership
        if ($certificate->user_id !== auth()->id()) {
            abort(403);
        }

        // Generate PDF if not exists
        if (!Storage::exists($certificate->path)) {
            $this->generateCertificate($certificate);
        }

        return Storage::download($certificate->path);
    }

    private function generateCertificate(Certificate $certificate)
    {
        $pdf = PDF::loadView('student.certificates.template', [
            'certificate' => $certificate,
            'user' => auth()->user(),
            'course' => $certificate->course
        ]);

        $filename = "certificate-{$certificate->id}.pdf";
        $path = "certificates/{$filename}";

        Storage::put($path, $pdf->output());
        $certificate->update(['path' => $path]);
    }
}
