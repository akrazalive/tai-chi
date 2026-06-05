<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\VendorDetail;
use App\Models\Category;
use App\Models\BusinessType;
use App\Models\VendorOpeningHour;
use App\Models\VendorDocument;
use App\Helpers\EncryptionHelper;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class VendorController extends Controller
{
    public function index()
    {
        $page_heading = "Vendors";
         $categories = Category::where('status', 1)->get();
        return view('admin.vendors.list', compact('page_heading','categories'));
    }
    public function vendors_report()
    {
        $page_heading = "Vendors";
         $categories = Category::where('status', 1)->get();
        return view('admin.vendors.vendors_report', compact('page_heading','categories'));
    }

    public function create($id = null)
    {
        $page_heading = "Create Vendor Registration";
        $vendor = null;
        $user = null;
        $selected_categories = [];
        $opening_hours = [];
        $vendor_tags = [];

        // Determine mode and fetch data if editing
        if ($id) {
            $page_heading = "Edit Vendor Registration";
            $vendor = VendorDetail::with(['user', 'categories', 'openingHours', 'vendorDocuments'])->find($id);
            if ($vendor) {
                $user = $vendor->user;
                $selected_categories = $vendor->categories->pluck('id')->toArray();
                $opening_hours = $vendor->openingHours->keyBy('day')->toArray();
                $vendor_tags = $vendor->tags->pluck('name')->toArray();
            } else {
                return redirect()->route('admin.vendors')->with('error', 'Vendor not found.');
            }
        }

        // Fetch master data
        $categories = Category::where('status', 1)->get();
        $businessTypes = BusinessType::where('status', 1)->get();
        $foodHygieneRatings = \App\Models\FoodHygieneRating::where('status', 1)->orderBy('rating_value', 'desc')->get();
        $countries = \App\Models\Country::orderBy('dial_code')->get();
        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

        return view('admin.vendors.form', compact(
            'page_heading', 'id', 'vendor', 'user', 'categories', 
            'businessTypes', 'foodHygieneRatings', 'selected_categories', 'days', 'opening_hours', 'countries', 'vendor_tags'
        ));
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $is_edit = !empty($id);

        $rules = [
            'username' => 'required|string|max:255|unique:users,username,' . ($is_edit ? $request->user_id : 'NULL'),
            'email' => 'required|email|max:255',
            'password' => $is_edit ? 'nullable|min:6' : 'required|min:6',
            'business_name' => 'required|string|max:255',
            'category_ids' => 'required|array',
            'business_type_id' => 'required|exists:business_types,id',
            'food_hygiene_rating_id' => 'nullable|exists:food_hygiene_ratings,id',
            'opening_hours' => 'nullable|array',
            'phone_number' => 'required|numeric',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'facebook_url' => 'nullable|url',
            'instagram_url' => 'nullable|url',
            'linkedin_url' => 'nullable|url',
            'country_id' => 'required|exists:countries,id',
            // Files
            'pricing_service_catalogue' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            'certificate_of_incorporation' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            'proof_of_business_address' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            'government_photo_id' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            'food_hygiene_certificate' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            'public_liability_insurance' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            'trade_license' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            'halal_certification' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp|max:5120',
            'tags' => 'nullable|string',
        ];

        $validator = Validator::make($request->all(), $rules);

        // Conditional Validation for Registration Number vs Tax ID
        $validator->sometimes('company_registration_number', 'required|string|max:255', function ($input) {
            return $input->country_id == 230;
        });

        $validator->sometimes('tax_id', 'required|string|max:255', function ($input) {
            return $input->country_id != 230;
        });

        // Manual Uniqueness Check for Encrypted Fields
        $validator->after(function ($validator) use ($request, $is_edit) {
            $normEmail = strtolower($request->email);
            $normPhone = ltrim($request->phone_number, '0');

            $encEmail = EncryptionHelper::encrypt($normEmail);
            $encPhone = EncryptionHelper::encrypt($normPhone);

            $emailExists = User::where('email', $encEmail)
                ->when($is_edit, function ($query) use ($request) {
                    return $query->where('id', '!=', $request->user_id);
                })->exists();
            
            if ($emailExists) {
                $validator->errors()->add('email', 'The email has already been taken.');
            }

            $phoneExists = User::where('phone', $encPhone)
                ->when($is_edit, function ($query) use ($request) {
                    return $query->where('id', '!=', $request->user_id);
                })->exists();

             if ($phoneExists) {
                $validator->errors()->add('phone_number', 'The phone number has already been taken.');
            }
        });

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        DB::beginTransaction();
        try {
            // 1. Handle User
            $normEmail = strtolower($request->email);
            $normPhone = ltrim($request->phone_number, '0');
            
            $encEmail = EncryptionHelper::encrypt($normEmail);
            $encPhone = EncryptionHelper::encrypt($normPhone);

            if ($is_edit) {
                $user = User::find($request->user_id);
                $user->email = $encEmail;
                if ($request->password) {
                    $user->password = Hash::make($request->password);
                }
            } else {
                $user = new User();
                $user->email = $encEmail;
                $user->password = Hash::make($request->password);
                $user->role = 2; // Vendor Role
                $user->status = 1;
            }
            $user->name = $request->contact_person_name; // Requested mapping
            $user->username = $request->username;
            $user->phone = $encPhone; // Requested mapping
            $user->dial_code = $request->dial_code; // Requested mapping

            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.user_image_upload_dir'), $file_name, config('global.upload_bucket'));
                $user->user_image = $file_name;
            }

            $user->save();

            // 2. Handle Vendor Details
            if ($is_edit) {
                $vendor = VendorDetail::find($id);
                $vendor->updated_by = auth()->id();
            } else {
                $vendor = new VendorDetail();
                $vendor->user_id = $user->id;
                $vendor->created_by = auth()->id();
            }

            $vendor->business_name = $request->business_name;
            $vendor->business_description = $request->business_description;
            $vendor->business_type_id = $request->business_type_id;
            $vendor->vat_number = $request->vat_number;
            $vendor->contact_person_role = $request->contact_person_role;
            $vendor->address = $request->address;
            $vendor->website = $request->website;
            $vendor->facebook_url = $request->facebook_url;
            $vendor->instagram_url = $request->instagram_url;
            $vendor->linkedin_url = $request->linkedin_url;
            $vendor->food_hygiene_rating_id = $request->food_hygiene_rating_id;
            $vendor->need_for_approval = 0; // Admin-created vendors don't need approval
            $vendor->status = $request->status ?? 1;

            // New Fields
            $vendor->country_id = $request->country_id;
            $vendor->company_registration_number = $request->company_registration_number;
            $vendor->tax_id = $request->tax_id;

            if ($request->hasFile('logo')) {
                $file = $request->file('logo');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                // Store in vendor directory as well or reuse user image path
                $file->storeAs(config('global.vendor_docs_upload_dir'), $file_name, config('global.upload_bucket'));
                $vendor->logo = $file_name;
            }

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

            // Handle Tags
            if ($request->has('tags')) {
                $tagsData = $request->tags;
                $tagIds = [];
                if (!empty($tagsData)) {
                    $decodedTags = json_decode($tagsData, true);
                    $tagNames = [];
                    if (is_array($decodedTags)) {
                        $tagNames = array_column($decodedTags, 'value');
                    } else {
                        $tagNames = array_filter(array_map('trim', explode(',', $tagsData)));
                    }

                    foreach ($tagNames as $tagName) {
                        $tag = \App\Models\Tag::firstOrCreate(['name' => $tagName]);
                        $tagIds[] = $tag->id;
                    }
                }
                $vendor->tags()->sync($tagIds);
            }

            // Handle Documents/Images (simplified for now)
            $vendor->save();

            // Handle Documents
            // Logic: 
            // 1. Identify IDs of documents present in the request.
            // 2. Delete documents from DB that are NOT in the request IDs for this vendor (Cleanup).
            // 3. Update existing or Create new documents.

            $submitted_doc_ids = [];
            if ($request->has('documents')) {
                foreach ($request->documents as $index => $docData) {
                    $title = $docData['title'] ?? 'Document';
                    $filePath = $docData['existing_file'] ?? null;
                    $docId = isset($docData['id']) ? $docData['id'] : null; // Assuming hidden input for id in edit mode

                    // Handle File Upload
                    if (isset($docData['file']) && $request->hasFile("documents.{$index}.file")) {
                        $file = $request->file("documents.{$index}.file");
                        // Reuse previous upload logic
                        $filePath = $file->store('vendor_docs', config('global.upload_bucket'));
                    }

                    if ($filePath) {
                        if ($docId) {
                            // Update
                            $docEntry = VendorDocument::find($docId);
                            if ($docEntry && $docEntry->vendor_detail_id == $vendor->id) {
                                $docEntry->update([
                                    'title' => $title,
                                    'file_path' => $filePath
                                ]);
                                $submitted_doc_ids[] = $docEntry->id;
                            }
                        } else {
                            // Create
                            $newDoc = VendorDocument::create([
                                'vendor_detail_id' => $vendor->id,
                                'title' => $title,
                                'file_path' => $filePath
                            ]);
                            $submitted_doc_ids[] = $newDoc->id;
                        }
                    }
                }
            }
            // Delete removed documents
            VendorDocument::where('vendor_detail_id', $vendor->id)->whereNotIn('id', $submitted_doc_ids)->delete();

            // 3. Handle Categories
            $vendor->categories()->sync($request->category_ids);

            // 4. Handle Opening Hours
            if ($request->has('opening_hours')) {
                // Remove existing hours if editing re-submission or handle update
                // For simplicity, delete and re-create scheme works or update in place
                VendorOpeningHour::where('vendor_detail_id', $vendor->id)->delete();
                
                foreach ($request->opening_hours as $day => $data) {
                    $isOpen = isset($data['is_open']) && $data['is_open'] == '1';
                    VendorOpeningHour::create([
                        'vendor_detail_id' => $vendor->id,
                        'user_id' => $user->id,
                        'day' => $day,
                        'is_closed' => !$isOpen,
                        'start_time' => $isOpen ? ($data['start_time'] ?? null) : null,
                        'end_time' => $isOpen ? ($data['end_time'] ?? null) : null,
                    ]);
                }
            }

            DB::commit();

            $message = $is_edit ? 'Vendor updated successfully.' : 'Vendor registration created successfully.';
            return response()->json(['status' => 'success', 'message' => $message], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function list(Request $request)
    {
        $query = VendorDetail::query();
        $query->with(['user', 'businessType', 'creator'])
              ->orderBy('created_at', 'desc');

        return datatables()
            ->of($query)
             ->filter(function ($instance) use ($request) {
                if ($request->has('search') && $request->search['value']) {
                    $search = $request->search['value'];
                    $instance->where(function ($w) use ($search) {
                         $w->where('business_name', 'ILIKE', "%{$search}%")
                           ->orWhereHas('tags', function($q) use($search){
                                $q->where('name', 'ILIKE', "%{$search}%");
                           })
                           ->orWhere('business_description', 'ILIKE', "%{$search}%")
                           ->orWhereHas('user', function($q) use($search){
                                $q->where('username', 'ILIKE', "%{$search}%")
                                  ->orWhere('email', 'ILIKE', "%{$search}%");
                           });
                    });
                }
               if ($request->filled('category_id') && !empty($request->category_id)) {
    $instance->whereHas('categories', function ($q) use ($request) {
        $q->where('categories.id', $request->category_id);
    });
}
 if ($request->has('date_from') && !empty($request->date_from)) {
                    $instance->whereDate('created_at', '>=', $request->date_from);
                }
                if ($request->has('date_to') && !empty($request->date_to)) {
                    $instance->whereDate('created_at', '<=', $request->date_to);
                }
                
                if ($request->filled('user_status')) {
    $instance->where('status', $request->user_status);
}
            })
            ->addIndexColumn()
            ->addColumn('business_info', function ($row) {
                return '<div><strong>' . htmlspecialchars($row->business_name) . '</strong><br><small class="text-muted">' . ($row->businessType->title ?? 'N/A') . '</small></div>';
            })
            ->addColumn('owner_info', function ($row) {
                return '<div><strong>' . htmlspecialchars($row->user->name ?? 'N/A') . '</strong><br><small>' . ($row->user->email ?? '') . '</small></div>';
            })
             ->addColumn('username', function ($row) {
                return htmlspecialchars($row->user->username ?? 'N/A');
            })
            ->addColumn('status', function ($row) {
                // Status Toggle - Always show toggle
                $checked = $row->status == 1 ? 'checked' : '';
                $html = '<div class="form-check form-switch form-switch-md" dir="ltr">';
                $html .= '<input type="checkbox" class="form-check-input toggle_status" id="customSwitchsizelg'.$row->id.'" data-id="'.$row->id.'" '.$checked.'>';
                $html .= '<label class="form-check-label" for="customSwitchsizelg'.$row->id.'"></label>';
                $html .= '</div>';
                return $html;
            })
            ->addColumn('approved', function ($row) {
                if ($row->need_for_approval == 1) {
                    return '<button class="btn btn-sm btn-soft-warning verify-btn" data-id="'.$row->id.'">Verify Registration</button>';
                } else {
                    return '<span class="badge bg-soft-success text-success"><i class="ri-checkbox-circle-line align-bottom"></i> Verified</span>';
                }
            })
            ->addColumn('created_at', function ($row) {
                 return web_date_in_timezone($row->created_at, 'd M Y H:i');
            })
            ->addColumn('action', function ($row) {
                $edit = "<li class='list-inline-item'><a href='" . route('admin.vendors.edit', $row->id) . "' class='text-primary d-inline-block'><i class='ri-pencil-fill fs-16'></i></a></li>";
                $branches = "<li class='list-inline-item'><a href='" . route('admin.vendors.branches', $row->id) . "' class='text-info d-inline-block' title='Manage Branches'><i class='ri-building-line fs-16'></i></a></li>";
                $delete = "<li class='list-inline-item'><a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='" . route('admin.vendors.destroy', $row->id) . "' data-id='" . $row->id . "'><i class='ri-delete-bin-5-fill fs-16'></i></a></li>";
                return "<ul class='list-inline hstack gap-2 mb-0'>{$edit}{$branches}{$delete}</ul>";
            })
            ->rawColumns(['business_info', 'owner_info', 'username', 'status', 'approved', 'action'])
            ->toJson();
    }

    public function destroy($id)
    {
        try {
            $vendor = VendorDetail::findOrFail($id);
            $vendor->delete();
            return response()->json(['status' => 'success', 'message' => 'Vendor deleted successfully.'], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 'error', 'message' => 'Vendor not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong. Please try later.'], 500);
        }
    }

    public function updateStatus(Request $request)
    {
        $id = $request->id;
        $vendor = VendorDetail::find($id);

        if ($vendor) {
            // Handle Approval (Verification)
            if ($request->has('approve')) {
                $vendor->need_for_approval = 0;
                $vendor->save();

                // Send Verification Email
                exec("php " . base_path() . "/artisan app:send-vendor-verified-email " . $vendor->id . " > /dev/null 2>&1 & ");

                return response()->json(['status' => 'success', 'message' => 'Vendor verified successfully.']);
            }

            // Handle Status Toggle
            if ($request->has('status')) {
                $status = $request->status;
                $vendor->status = $status;
                
                // Auto-approve if activating
                if ($status == 1) {
                    $vendor->need_for_approval = 0;
                }
                
                $vendor->save();

                // Also update the associated User status
                if ($vendor->user) {
                    $vendor->user->status = $status;
                    $vendor->user->save();
                }

                if ($status == 1) {
                     // Send Activation Email
                    // exec("php " . base_path() . "/artisan app:send-vendor-activated-email " . $vendor->id . " > /dev/null 2>&1 & ");
                }

                return response()->json(['status' => 'success', 'message' => 'Status updated successfully.']);
            }
        }
        return response()->json(['status' => 'error', 'message' => 'Vendor not found.']);
    }

    public function export(Request $request)
{
    $query = VendorDetail::with(['user', 'businessType', 'categories']);

    // 🔍 Search
    if ($request->has('search') && !empty($request->search['value'])) {
        $search = $request->search['value'];

        $query->where(function ($q) use ($search) {
            $q->where('business_name', 'ILIKE', "%{$search}%")
              ->orWhereHas('tags', function($tq) use($search){
                  $tq->where('name', 'ILIKE', "%{$search}%");
              })
              ->orWhereHas('user', function ($uq) use ($search) {
                  $uq->where('username', 'ILIKE', "%{$search}%")
                     ->orWhere('email', 'ILIKE', "%{$search}%");
              });
        });
    }

    // 📅 Date filters
    if ($request->filled('date_from')) {
        $query->whereDate('created_at', '>=', $request->date_from);
    }

    if ($request->filled('date_to')) {
        $query->whereDate('created_at', '<=', $request->date_to);
    }

    // 📂 Category filter (FIXED)
    if ($request->filled('category_id')) {
        $query->whereHas('categories', function ($q) use ($request) {
            $q->where('categories.id', $request->category_id);
        });
    }

    // 🔘 Status filter
    if ($request->filled('user_status')) {
        $query->where('status', $request->user_status);
    }

    $vendors = $query->orderBy('created_at', 'desc')->get();

    return Excel::download(new \App\Exports\VendorsExport($vendors), 'vendors.xlsx');
}
}
