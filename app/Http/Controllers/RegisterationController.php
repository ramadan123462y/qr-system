<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Registration;

use App\Enums\RegistrationStatus;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\StoreRegistrationRequest;

class RegisterationController extends Controller
{
    public function index()
    {
        return view('register-page');
    }

    public function store(StoreRegistrationRequest $request)
    {
        try {
            DB::beginTransaction();

            // Handle payment screenshot upload
            $paymentScreenshotPath = null;
            if ($request->hasFile('payment_screenshot')) {
                $file = $request->file('payment_screenshot');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('payment_screenshots'), $fileName);
                $paymentScreenshotPath = 'payment_screenshots/' . $fileName;
            }

            // Create registration
            $registration = Registration::create([
                'email' => $request->email,
                'full_name' => $request->full_name,
                'phone' => $request->phone,
                'university' => $request->university,
                'major' => $request->major,
                'academic_year' => $request->academic_year,
                'governorate' => $request->governorate,
                'subscription_type' => $request->subscription,
                'payment_screenshot' => $paymentScreenshotPath,
                'comment' => $request->comment,
                'status' => RegistrationStatus::PENDING,
            ]);

            // Attach items to registration
            $itemIds = [];
            foreach ($request->items as $itemValue) {
                $item = Item::where('value', $itemValue)->first();
                if ($item) {
                    $itemIds[] = $item->id;
                }
            }

            if (!empty($itemIds)) {
                $registration->items()->attach($itemIds);
            }

            DB::commit();

            return redirect()->route('registration.index')
                ->with('success', 'Registration submitted successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            // Delete uploaded file if transaction fails
            if (isset($paymentScreenshotPath) && file_exists(public_path($paymentScreenshotPath))) {
                unlink(public_path($paymentScreenshotPath));
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Registration failed. Please try again.');
        }
    }

    private function getItemName(string $value): string
    {
        return match ($value) {
            'day1' => 'Attend Day 1 – November 7',
            'day2' => 'Attend Day 2 – November 8',
            'break1' => 'Break – Day 1',
            'break2' => 'Break – Day 2',
            'book' => 'Grow Pro Book',
            'mock1' => 'Mock Assessment – District Manager Case (7 Nov.)',
            'mock2' => 'Mock Assessment – Product Manager Case (8 Nov.)',
            default => $value,
        };
    }
}
