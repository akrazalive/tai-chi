<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\VendorDetail;
use App\Models\VendorOpeningHour;
use App\Models\VendorDocument;
use App\Helpers\EncryptionHelper;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class VendorRegistrationController extends Controller
{
    public function register(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            // Validation rules
            $rules = [
                // User/Account fields
                'username' => 'required|string|max:255|unique:users,username',
                'email' => 'required|email|max:255',
                'password' => 'required|string|min:6',
                'contact_person_name' => 'required|string|max:255',
                'dial_code' => 'required|string',
                'phone_number' => 'required|numeric',
                
                // Business fields
                'business_name' => 'required|string|max:255',
                'business_description' => 'nullable|string',
                'business_type_id' => 'required|exists:business_types,id',
                'category_ids' => 'required|array',
                'category_ids.*' => 'exists:categories,id',
                'vat_number' => 'nullable|string|max:255',
                'contact_person_role' => 'nullable|string|max:255',
                'address' => 'nullable|string',
                'food_hygiene_rating_id' => 'nullable|exists:food_hygiene_ratings,id',
                'facebook' => 'nullable',
                'instagram' => 'nullable',
                'linkedin' => 'nullable',
                
                // New Registration Fields
                'country_id' => 'required|exists:countries,id',
                'company_registration_number' => 'nullable|string|max:255',
                'tax_id' => 'nullable|string|max:255',

                // New File Uploads
                'pricing_service_catalogue' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
                'certificate_of_incorporation' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
                'proof_of_business_address' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
                'government_photo_id' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
                'food_hygiene_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
                'public_liability_insurance' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
                'trade_license' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
                'halal_certification' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
                
                // Files
                'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
                'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
                
                // Opening hours
                'opening_hours' => 'nullable|array',
                
                // Documents
                'documents' => 'nullable|array',
                'documents.*.title' => 'required_with:documents|string',
                'documents.*.file' => 'required_with:documents|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            ];

            $validator = Validator::make($request->all(), $rules);

            // Check email uniqueness (encrypted)
            $validator->after(function ($validator) use ($request) {
                $encryptedEmail = EncryptionHelper::encrypt($request->email);
                if (User::where('email', $encryptedEmail)->exists()) {
                    $validator->errors()->add('email', 'This email is already registered.');
                }
                
                // Check phone uniqueness (encrypted)
                $encryptedPhone = EncryptionHelper::encrypt($request->phone_number);
                if (User::where('phone', $encryptedPhone)->exists()) {
                    $validator->errors()->add('phone_number', 'This phone number is already registered.');
                }
            });

            if ($validator->fails()) {
                $status = "0";
                $errors = $validator->errors()->toArray();

                // ✅ Always pick FIRST validation error (flattened)
                $message = collect($errors)->flatten()->first() ?? "Validation failed.";
                
                return response()->json([
                    'status' => $status,
                    'message' => $message,
                    'oData' => (object) $o_data,
                    'errors' => (object) $errors,
                ], 200);
            }

            DB::beginTransaction();

            // Create User
            $user = new User();
            $user->username = $request->username;
            $user->email = EncryptionHelper::encrypt($request->email);
            $user->password = Hash::make($request->password);
            $user->name = $request->contact_person_name;
            $user->dial_code = str_replace("+", "", $request->dial_code);
            $user->phone = EncryptionHelper::encrypt(ltrim($request->phone_number, "0"));
            $user->role = 2; // Vendor role
            $user->status = 0;
            $user->save();

            // Create Vendor Details
            $vendor = new VendorDetail();
            $vendor->user_id = $user->id;
            $vendor->business_name = $request->business_name;
            $vendor->business_description = $request->business_description;
            $vendor->business_type_id = $request->business_type_id;
            $vendor->vat_number = $request->vat_number;
            $vendor->contact_person_role = $request->contact_person_role;
            $vendor->address = $request->address;
            $vendor->website = $request->website;
            $vendor->food_hygiene_rating_id = $request->food_hygiene_rating_id;
            
            // Save new registration fields
            $vendor->country_id = $request->country_id;
            $vendor->company_registration_number = $request->company_registration_number;
            $vendor->tax_id = $request->tax_id;
            
            
            // Save social media links
            $vendor->facebook_url = ($request->facebook!= '')?"https://".$request->facebook:'';
            $vendor->instagram_url = ($request->instagram!= '')?"https://".$request->instagram:'';
            $vendor->linkedin_url = ($request->linkedin!= '')?"https://".$request->linkedin:'';
            $vendor->social_media_links = null; // Or keep empty array if needed, but separate is better.

            $vendor->status = 0; // Inactive until approved
            $vendor->need_for_approval = 1; // Pending approval

            // Handle logo upload
            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.vendor_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                $vendor->logo = $file_name;
                $user->user_image = $file_name;
                $user->save();
            }

            // Handle banner upload
            if ($request->hasFile('banner')) {
                $file = $request->file('banner');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.vendor_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                $vendor->banner = $file_name;
            }

            // Handle additional file uploads
            $fileFields = [
                'pricing_service_catalogue',
                'certificate_of_incorporation',
                'proof_of_business_address',
                'government_photo_id',
                'food_hygiene_certificate',
                'public_liability_insurance',
                'trade_license',
                'halal_certification'
            ];

            foreach ($fileFields as $field) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $file_name = time() . uniqid() . "_$field." . $file->getClientOriginalExtension();
                    $file->storeAs(config('global.vendor_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                    $vendor->$field = $file_name;
                }
            }

            $vendor->save();

            // Sync categories
            if ($request->has('category_ids') && is_array($request->category_ids)) {
                $vendor->categories()->sync($request->category_ids);
            }

            // Handle opening hours
            if ($request->has('opening_hours') && is_array($request->opening_hours)) {
                // Map full day names to abbreviated format (matching admin)
                $dayMap = [
                    'monday' => 'Mon',
                    'tuesday' => 'Tue',
                    'wednesday' => 'Wed',
                    'thursday' => 'Thu',
                    'friday' => 'Fri',
                    'saturday' => 'Sat',
                    'sunday' => 'Sun',
                ];
                
                foreach ($request->opening_hours as $day => $hours) {
                    // Convert day name to admin format
                    $dayName = $dayMap[strtolower($day)] ?? ucfirst(substr($day, 0, 3));
                    
                    // Check if day is open
                    $isOpen = isset($hours['is_open']) && ($hours['is_open'] == '1' || $hours['is_open'] === 1);
                    
                    if ($isOpen) {
                        // Get start and end times, handle empty strings
                        $startTime = !empty($hours['start_time']) ? $hours['start_time'] : '09:00';
                        $endTime = !empty($hours['end_time']) ? $hours['end_time'] : '17:00';
                        
                        VendorOpeningHour::create([
                            'vendor_detail_id' => $vendor->id,
                            'user_id' => $user->id,
                            'day' => $dayName,
                            'start_time' => $startTime,
                            'end_time' => $endTime,
                            'is_closed' => 0,
                        ]);
                    } else {
                        VendorOpeningHour::create([
                            'vendor_detail_id' => $vendor->id,
                            'user_id' => $user->id,
                            'day' => $dayName,
                            'start_time' => null,
                            'end_time' => null,
                            'is_closed' => 1,
                        ]);
                    }
                }
            }

            // Handle documents
            if ($request->has('documents') && is_array($request->documents)) {
                foreach ($request->documents as $index => $doc) {
                    if (isset($doc['file']) && $request->hasFile("documents.{$index}.file")) {
                        $file = $request->file("documents.{$index}.file");
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs(config('global.vendor_docs_upload_dir'), $file_name, config('global.upload_bucket'));

                        VendorDocument::create([
                            'vendor_detail_id' => $vendor->id,
                            'title' => $doc['title'] ?? 'Document',
                            'file_path' => $file_name,
                        ]);
                    }
                }
            }

            DB::commit();

            // Send welcome email asynchronously
            exec("php " . base_path() . "/artisan app:send-vendor-registration-email " . $user->id . " > /dev/null 2>&1 &");

            $status = "1";
            $message = "Thank you for your vendor registration. Our admin team will review your details, and your account will be activated after approval.";
            $o_data['vendor_id'] = (string) $vendor->id;
            $o_data['user_id'] = (string) $user->id;

        } catch (\Exception $e) {
            DB::rollBack();
            $message = "Something went wrong: " . $e->getMessage();
            $status = "0";
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }
}
