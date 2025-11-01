<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use Illuminate\Http\Request;
use App\Enums\RegistrationStatus;
use Illuminate\Support\Facades\Mail;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRegistrations = Registration::count();
        $pendingRegistrations = Registration::where('status', RegistrationStatus::PENDING)->count();
        $confirmedRegistrations = Registration::where('status', RegistrationStatus::REGISTERED)->count();

        $registrations = Registration::with('items')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('dashboard', compact(
            'totalRegistrations',
            'pendingRegistrations',
            'confirmedRegistrations',
            'registrations'
        ));
    }

    public function show($id)
    {
        $registration = Registration::with('items')->findOrFail($id);
        return view('registrations.show', compact('registration'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,registered'
        ]);

        $registration = Registration::findOrFail($id);
        $oldStatus = $registration->status;
        $registration->status = $request->status;
        $registration->save();

        // إذا تم تأكيد التسجيل، أرسل الإيميل مع QR Code
        if ($oldStatus != RegistrationStatus::REGISTERED && $request->status == 'registered') {
            $this->sendConfirmationEmail($registration);
        }

        return redirect()->back()->with('success', 'Status updated successfully!');
    }

    // private function sendConfirmationEmail(Registration $registration)
    // {
    //     // إنشاء QR Code
    //     $qrData = route('registration.verify', ['id' => $registration->id]);
    //     $qrCode = QrCode::format('png')
    //         ->size(300)
    //         ->margin(2)
    //         ->generate($qrData);

    //     // حفظ QR Code
    //     $qrFileName = 'qr_' . $registration->id . '_' . time() . '.png';
    //     $qrPath = 'qrcodes/' . $qrFileName;

    //     if (!file_exists(public_path('qrcodes'))) {
    //         mkdir(public_path('qrcodes'), 0755, true);
    //     }

    //     file_put_contents(public_path($qrPath), $qrCode);

    //     // إرسال الإيميل
    //     Mail::to($registration->email)->send(
    //         new RegistrationConfirmed($registration, $qrPath)
    //     );
    // }
}
