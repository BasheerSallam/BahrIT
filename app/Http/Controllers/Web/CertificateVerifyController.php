<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Certificate;

class CertificateVerifyController extends Controller
{
    public function verify($certificateNumber)
    {
        $certificate = Certificate::where('certificate_number', $certificateNumber)
            ->with(['participant', 'course'])
            ->first();

        return view('front.pages.certificate-verify', compact('certificate', 'certificateNumber'));
    }
}
