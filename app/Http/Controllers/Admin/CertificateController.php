<?php

namespace App\Http\Controllers\Admin;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Participant;
use Illuminate\Http\Request;

class CertificateController extends BaseController
{
    protected function getModelClass(): string { return \App\Models\Certificate::class; }

    public function index()
    {
        $certificates = Certificate::with(['participant', 'course'])->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.cruds.certificates.index', compact('certificates'));
    }

    public function create()
    {
        $courses = Course::where('is_active', true)->orderBy('sort_order')->get();
        $participants = Participant::orderBy('name')->get();
        return view('admin.cruds.certificates.create', compact('courses', 'participants'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'participant_id' => 'required|exists:participants,id',
            'course_id' => 'required|exists:courses,id',
            'issued_date' => 'required|date',
            'pdf_path' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $course = Course::findOrFail($data['course_id']);
        $participant = Participant::findOrFail($data['participant_id']);

        $certificate = Certificate::create([
            'certificate_number' => 'CERT-' . strtoupper(uniqid()),
            'participant_id' => $data['participant_id'],
            'course_id' => $data['course_id'],
            'issued_date' => $data['issued_date'],
            'pdf_path' => null,
        ]);

        if ($request->hasFile('pdf_path')) {
            $certificate->pdf_path = $request->file('pdf_path')->store('certificates', 'public');
            $certificate->save();
        }

        $this->logCreate($certificate);

        return redirect()->route('admin.certificates.index')->with('success', __('messages.item_created'));
    }

    public function edit(Certificate $certificate)
    {
        $courses = Course::where('is_active', true)->orderBy('sort_order')->get();
        $participants = Participant::orderBy('name')->get();
        return view('admin.cruds.certificates.edit', compact('certificate', 'courses', 'participants'));
    }

    public function update(Request $request, Certificate $certificate)
    {
        $data = $request->validate([
            'participant_id' => 'required|exists:participants,id',
            'course_id' => 'required|exists:courses,id',
            'issued_date' => 'required|date',
            'pdf_path' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $old = $certificate->toArray();
        $certificate->participant_id = $data['participant_id'];
        $certificate->course_id = $data['course_id'];
        $certificate->issued_date = $data['issued_date'];

        if ($request->hasFile('pdf_path')) {
            if ($certificate->pdf_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($certificate->pdf_path);
            }
            $certificate->pdf_path = $request->file('pdf_path')->store('certificates', 'public');
        }

        $certificate->save();
        $this->logUpdate($certificate, $old);

        return redirect()->route('admin.certificates.index')->with('success', __('messages.item_updated'));
    }

    public function destroy(Certificate $certificate)
    {
        if ($certificate->pdf_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($certificate->pdf_path);
        }
        $certificate->delete();
        $this->logDelete($certificate);
        return redirect()->route('admin.certificates.index')->with('success', __('messages.item_deleted'));
    }
}
