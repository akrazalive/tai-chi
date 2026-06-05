<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\CmsPage;
use App\Models\User;
use App\Models\Faq;
use App\Models\ContactUs;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Settings as Setting;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class CmsController extends Controller
{
    /**
     * Get CMS Page by Slug
     * GET /api/v1/cms/get_page
     */
    public function get_page_by_slug(Request $request)
    {
        $rules = [
            'slug' => 'required|string',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => "0",
                'message' => 'Validation error occurred',
                'error' => $validator->messages(),
            ], 200);
        }

        try {
            $page = CmsPage::where('slug', $request->slug)
                ->where('status', 1)
                ->first();

            if (!$page) {
                return response()->json([
                    'status' => "0",
                    'message' => 'Page not found',
                ], 200);
            }

            $pageData = [
                'id' => (string) $page->id,
                'title' => $page->title,
                'slug' => $page->slug,
                'description' => $page->description ?? '',
                'image' => $page->image_url ?? '',
                'meta_title' => $page->meta_title ?? '',
                'meta_description' => $page->meta_description ?? '',
                'keywords' => $page->keywords ?? '',
            ];

            return response()->json([
                'status' => "1",
                'message' => 'Page fetched successfully',
                'page' => $pageData,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => "0",
                'message' => 'Failed to fetch page. Please try again.',
                'error' => (object) ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    /**
     * Get All CMS Pages
     * GET /api/v1/cms/get_all_pages
     */
    public function get_all_pages(Request $request)
    {
        try {
            $pages = Pages::where('status', 1)
                ->orderBy('title')
                ->get(['id', 'title', 'slug', 'image']);

            $pageList = $pages->map(function($page) {
                return [
                    'id' => (string) $page->id,
                    'title' => $page->title,
                    'slug' => $page->slug,
                    'image' => $page->image_url ?? '',
                ];
            })->toArray();

            return response()->json([
                'status' => "1",
                'message' => 'Pages fetched successfully',
                'pages' => $pageList,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => "0",
                'message' => 'Failed to fetch pages. Please try again.',
                'error' => (object) ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    /**get_page_by_slug
     * Submit Contact Us Form
     * POST /api/v1/cms/contact_us
     */
    public function contact_us(Request $request)
    {
        $rules = [
            'access_token' => 'required',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => "0",
                'message' => 'Validation error occurred',
                'error' => $validator->messages(),
            ], 200);
        }
         //$user_id = processAccesToken($request->access_token);
        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            $message = 'Invalid access token';
            return response()->json(['status' => '0', 'message' => $message], 200);
        }
        $user = null;
        if ($user_id > 0) {
            $user = User::find($user_id);
        }

        try {
            DB::beginTransaction();

            $contact = ContactUs::create([
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->dial_code.$user->phone,
                'subject' => $request->subject,
                'message' => $request->message,
                'status' => 'pending',
                'ip_address' => $request->ip(),
                'user_agent' => $request->header('User-Agent'),
            ]);

            // Send email notification to admin
            // Mail::to(config('mail.admin_email'))->send(new ContactUsNotification($contact));

            DB::commit();

            return response()->json([
                'status' => "1",
                'message' => 'Your message has been sent successfully. We will get back to you soon.',
                'contact_id' => (string) $contact->id,
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => "0",
                'message' => 'Failed to send message. Please try again.',
                'error' => (object) ['exception' => $e->getMessage()],
            ], 500);
        }
    }

    public function get_contact_us_page(Request $request)
    {
        try {
            $pageData = Setting::firstOrCreate([]);

            return response()->json([
                'status' => "1",
                'message' => 'Contact Us page fetched successfully',
                'page' => $pageData,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => "0",
                'message' => 'Failed to fetch Contact Us page. Please try again.',
                'error' => (object) ['exception' => $e->getMessage()],
            ], 500);
        }
    }

      public function getFaqsList(Request $request)
{
    $status = "1";
    $message = trans('validation.country_list_fetched_successfully');
    $o_data = [];
    $errors = [];

    $countries = Faq::where('status',1)->orderBy('id', 'asc');
    if($request->type){
            $countries = $countries->where('type',$request->type);
        }
        if(isset($request->limit) && $request->limit == 0){
            $countries = $countries->get();
        } else {
            $limit = isset($request->limit) ? $request->limit : 10;
            $offset = isset($request->page) ? ($request->page - 1) * $request->limit : 0;
            $countries = $countries->limit($limit)->offset($offset)->get();
        }

    $o_data['faqs'] = convert_all_elements_to_string($countries);

    return response()->json(['status' => $status, 'error' => $errors, 'message' => $message, 'oData' => $o_data], 200);
} 
}
