<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactUs;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * Submit contact us form.
     */
    public function submit_contact_form(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'phone' => 'nullable|string|max:20',
            'business_type' => 'nullable|string|max:255',
            'vat_number' => 'nullable|string|max:255',
            'business_address' => 'nullable|string',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        try {
            $contact = ContactUs::create([
                'name' => $request->name??'',
                'email' => $request->email??'',
                'subject' => $request->subject??'',
                'message' => $request->message??'',
                'phone' => $request->phone??'',
                'business_type' => $request->business_type??'',
                'vat_number' => $request->vat_number,
                'business_address' => $request->business_address,
            ]);

            $status = "1";
            $message = "Thank you for contacting us. We will get back to you soon.";
            $o_data['contact_id'] = (string)$contact->id;

            return response()->json([
                'status' => $status,
                'message' => $message,
                'oData' => convert_all_elements_to_string($o_data, true),
                'errors' => (object) $errors
            ]);
        } catch (\Exception $e) {
            $message = "Something went wrong. Please try again later.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 500);
        }
    }
}
