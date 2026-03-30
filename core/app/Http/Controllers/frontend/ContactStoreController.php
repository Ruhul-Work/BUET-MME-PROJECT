<?php

namespace App\Http\Controllers\frontend;
use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactStoreController extends Controller
{



public function storeContact(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'subject' => 'nullable|string|max:255',
                'phone' => 'nullable|string|max:20|unique:contacts,phone',
                'email' => 'required|email|max:255|unique:contacts,email',
                'message' => 'required|string|max:1000',
            ]);


              if ((int)$request->captcha !== session('captcha_answer')) {
        return back()
            ->withErrors(['captcha' => 'Wrong answer. Please solve correctly.'])
            ->withInput();
    }

    // ✅ Correct captcha
    session()->forget('captcha_answer');

            $contact = new Contact();
            $contact->name = $validatedData['name'];
            $contact->subject = $validatedData['subject'] ?? null;
            $contact->phone = $validatedData['phone'] ?? null;
            $contact->email = $validatedData['email'];
            $contact->message = $validatedData['message'];
            $contact->save();

            return response()->json([
                'success' => true,
                'message' => 'ধন্যবাদ! আপনার বার্তা সফলভাবে পাঠানো হয়েছে। আমরা শীঘ্রই আপনার সাথে যোগাযোগ করবো।'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            // If validation fails (including unique)
            return response()->json([
                'success' => false,
                'message' => 'দয়া করে ফর্মের ত্রুটিগুলো ঠিক করুন।',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            // For any other errors
            return response()->json([
                'success' => false,
                'message' => 'সার্ভারে সমস্যা হয়েছে! অনুগ্রহ করে পরে আবার চেষ্টা করুন।'
            ], 500);
        }
    }



}
