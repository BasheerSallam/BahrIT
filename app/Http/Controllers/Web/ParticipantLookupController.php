<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Participant;
use Illuminate\Http\Request;

class ParticipantLookupController extends Controller
{
    public function index()
    {
        return view('front.pages.participant-lookup');
    }

    public function search(Request $request)
    {
        $request->validate(['phone' => 'required|string|max:50']);

        $participant = Participant::where('phone', $request->phone)
            ->with(['courses' => function ($q) {
                $q->withPivot(['registered_at', 'attendance_percentage', 'completion_status']);
            }, 'certificates.course'])
            ->first();

        if (!$participant) {
            return redirect()->route('participants.lookup')
                ->with('error', __('messages.participant_no_results'));
        }

        return view('front.pages.participant-lookup', compact('participant'));
    }
}
