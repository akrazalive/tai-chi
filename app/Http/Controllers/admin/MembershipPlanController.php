<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MembershipPlan;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MembershipPlanController extends Controller
{
    public function index()
    {
        $page_heading = "Membership Plans";
        return view('admin.membership_plans.list', compact('page_heading'));
    }

    public function create($id = null)
    {
        $page_heading = "Create Membership Plan";
        $plan = null;
        $title = '';
        $title_fa = '';
        $subtitle = '';
        $subtitle_fa = '';
        $description = '';
        $description_fa = '';
        $price = '';
        $price_fa = '';
        $no_of_days = '';
        $no_of_days_fa = '';
        $trial_days = '';
        $trial_days_fa = '';
        $icon_image_url = '';

        $discount_badge_text = '';
        $discount_badge_text_fa = '';
        $monthly_price = '';
        $monthly_price_fa = '';
        $offer_end_date = '';
        $is_newcomer_gift = 0;
        $gift_banner_text = '';
        $gift_banner_text_fa = '';

        $status = 1;
        $selected_categories = [];

        if (!empty($id)) {
            $page_heading = "Edit Membership Plan";
            $plan = MembershipPlan::with('categories')->find($id);
            if ($plan) {
                $title = $plan->title;
                $title_fa = $plan->title_fa;
                $subtitle = $plan->subtitle;
                $subtitle_fa = $plan->subtitle_fa;
                $description = $plan->description;
                $description_fa = $plan->description_fa;
                $price = $plan->price;
                $price_fa = $plan->price_fa;
                $no_of_days = $plan->no_of_days;
                $no_of_days_fa = $plan->no_of_days_fa;
                $trial_days = $plan->trial_days;
                $trial_days_fa = $plan->trial_days_fa;
                $icon_image_url = $plan->icon_image_url;

                $discount_badge_text = $plan->discount_badge_text;
                $discount_badge_text_fa = $plan->discount_badge_text_fa;
                $monthly_price = $plan->monthly_price;
                $monthly_price_fa = $plan->monthly_price_fa;
                $offer_end_date = $plan->offer_end_date ? \Carbon\Carbon::parse($plan->offer_end_date)->format('Y-m-d\TH:i') : '';
                $is_newcomer_gift = $plan->is_newcomer_gift;
                $gift_banner_text = $plan->gift_banner_text;
                $gift_banner_text_fa = $plan->gift_banner_text_fa;

                $status = $plan->status;
                $selected_categories = $plan->categories->pluck('id')->toArray();
            }
        }

        $categories = Category::where('status', 1)->get();

        return view('admin.membership_plans.form', compact('page_heading', 'id', 'title', 'title_fa', 'subtitle', 'subtitle_fa', 'description', 'description_fa', 'price', 'price_fa', 'no_of_days', 'no_of_days_fa', 'trial_days', 'trial_days_fa', 'icon_image_url', 'discount_badge_text', 'discount_badge_text_fa', 'monthly_price', 'monthly_price_fa', 'offer_end_date', 'is_newcomer_gift', 'gift_banner_text', 'gift_banner_text_fa', 'status', 'categories', 'selected_categories'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $rules = [
            'title'                    => 'required|max:255',
            'title_fa'                 => 'nullable|string|max:255',
            'subtitle_fa'              => 'nullable|string|max:255',
            'description_fa'           => 'nullable|string',
            'price_fa'                 => 'nullable|string|max:50',
            'no_of_days_fa'            => 'nullable|string|max:50',
            'trial_days_fa'            => 'nullable|string|max:50',
            'monthly_price_fa'         => 'nullable|string|max:50',
            'discount_badge_text_fa'   => 'nullable|string|max:100',
            'gift_banner_text_fa'      => 'nullable|string|max:255',
            'price'                    => 'required|numeric',
            'no_of_days'               => 'required|integer',
            'trial_days'               => 'nullable|integer|min:0',
            'discount_badge_text'      => 'nullable|string|max:100',
            'monthly_price'            => 'nullable|numeric',
            'offer_end_date'           => 'nullable|date',
            'is_newcomer_gift'         => 'nullable|in:0,1',
            'gift_banner_text'         => 'nullable|string|max:255',
            'status'                   => 'required|in:0,1',
            'categories'               => 'nullable|array',
            'icon_image'               => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);
        
        $validator->after(function ($validator) use ($request, $id) {
            // Check title uniqueness
            $titleExists = MembershipPlan::where('title', $request->title);
            if (!empty($id)) {
                $titleExists->where('id', '!=', $id);
            }
            if ($titleExists->exists()) {
                $validator->errors()->add('title', 'This membership plan title already exists.');
            }
        });
        
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        DB::beginTransaction();
        try {
            if (!empty($id)) {
                $plan = MembershipPlan::find($id);
                $plan->updated_by = auth()->id();
            } else {
                $plan = new MembershipPlan();
                $plan->created_by = auth()->id();
            }

            $plan->title = $request->title;
            $plan->title_fa = $request->title_fa;
            $plan->subtitle = $request->subtitle;
            $plan->subtitle_fa = $request->subtitle_fa;
            $plan->description = $request->description;
            $plan->description_fa = $request->description_fa;
            $plan->price = $request->price;
            $plan->price_fa = $request->price_fa;
            $plan->no_of_days = $request->no_of_days;
            $plan->no_of_days_fa = $request->no_of_days_fa;
            $plan->trial_days = $request->trial_days;
            $plan->trial_days_fa = $request->trial_days_fa;

            $plan->discount_badge_text = $request->discount_badge_text;
            $plan->discount_badge_text_fa = $request->discount_badge_text_fa;
            $plan->monthly_price = $request->monthly_price;
            $plan->monthly_price_fa = $request->monthly_price_fa;
            $plan->offer_end_date = $request->offer_end_date;
            $plan->is_newcomer_gift = $request->is_newcomer_gift ?? 0;
            $plan->gift_banner_text = $request->gift_banner_text;
            $plan->gift_banner_text_fa = $request->gift_banner_text_fa;

            $plan->status = $request->status;

            if ($request->hasFile('icon_image')) {
                $file = $request->file('icon_image');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs(config('global.plan_icon_upload_dir'), $file_name, config('global.upload_bucket'));
                $plan->icon_image = $file_name;
            }

            $plan->save();

            if ($request->has('categories')) {
                $plan->categories()->sync($request->categories);
            } else {
                $plan->categories()->detach();
            }

            // --- STRIPE SYNC LOGIC --- (only runs in production, skipped on local)
            if (env('APP_ENV') !== 'local') {
            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));
            
            // 1. Manage Product
            if (empty($plan->stripe_product_id)) {
                $product = \Stripe\Product::create([
                    'name' => $plan->title,
                    'description' => $plan->subtitle ?? $plan->title,
                ]);
                $plan->stripe_product_id = $product->id;
            } else if ($plan->wasChanged(['title', 'subtitle'])) {
                try {
                    \Stripe\Product::update($plan->stripe_product_id, [
                        'name' => $plan->title,
                        'description' => $plan->subtitle ?? $plan->title,
                    ]);
                } catch (\Exception $e) {
                    \Log::error("Stripe Product Update Error: " . $e->getMessage());
                }
            }

            // 2. Manage Price
            $priceChanged = false;
            $oldPriceId = $plan->getOriginal('stripe_price_id');

            if (empty($plan->stripe_price_id) || $plan->wasChanged(['price', 'no_of_days'])) {
                $interval = 'day';
                $interval_count = $plan->no_of_days;
                if ($plan->no_of_days == 365) { $interval = 'year'; $interval_count = 1; }
                else if ($plan->no_of_days == 30) { $interval = 'month'; $interval_count = 1; }
                else if ($plan->no_of_days == 7) { $interval = 'week'; $interval_count = 1; }

                try {
                    $price = \Stripe\Price::create([
                        'product' => $plan->stripe_product_id,
                        'unit_amount' => (int)($plan->price * 100),
                        'currency' => strtolower(config('global.default_currency_code', 'AED')),
                        'recurring' => [
                            'interval' => $interval,
                            'interval_count' => $interval_count,
                        ],
                    ]);
                    $oldPriceId = $plan->stripe_price_id;
                    $plan->stripe_price_id = $price->id;
                    $priceChanged = true;
                    // We must save again since we updated the price_id and product_id
                    $plan->saveQuietly();
                } catch (\Exception $e) {
                    \Log::error("Stripe Price Create Error: " . $e->getMessage());
                }
            }

            // 3. Apply Update Strategy
            if ($priceChanged && !empty($oldPriceId)) {
                $strategy = \App\Models\Settings::value('stripe_price_update_strategy') ?? 'grandfather';
                if ($strategy === 'update_all') {
                    $subs = \App\Models\UserSubscription::where('membership_plan_id', $plan->id)
                                ->whereIn('status', ['active', 'trialing'])
                                ->get();
                    foreach($subs as $sub) {
                        try {
                            $stripeSub = \Stripe\Subscription::retrieve($sub->stripe_subscription_id);
                            \Stripe\Subscription::update($sub->stripe_subscription_id, [
                                'items' => [
                                    [
                                        'id' => $stripeSub->items->data[0]->id,
                                        'price' => $plan->stripe_price_id,
                                    ],
                                ],
                                'proration_behavior' => 'none', // Apply at next billing cycle
                            ]);
                        } catch (\Exception $e) {
                            \Log::error("Stripe Bulk Update Error: " . $e->getMessage());
                        }
                    }
                }
            }
            } // end if not local
            // --- END STRIPE LOGIC (production only) ---

            DB::commit();

            $message = !empty($id) ? 'Membership Plan updated successfully.' : 'Membership Plan created successfully.';
            return response()->json(['status' => 'success', 'message' => $message], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function list(Request $request)
    {
        $query = MembershipPlan::query();
        $query->with(['creator', 'editor', 'categories']);

        return datatables()
            ->of($query)
            ->filter(function ($instance) use ($request) {
                if ($request->has('search') && $request->search['value']) {
                    $search = $request->search['value'];
                    $instance->where(function ($w) use ($search) {
                         $w->where('title', 'ILIKE', "%{$search}%")
                           ->orWhere('subtitle', 'ILIKE', "%{$search}%");
                    });
                }
            })
            ->addIndexColumn()
            ->addColumn('title_info', function ($row) {
                $img = $row->icon_image_url ? '<img src="' . $row->icon_image_url . '" alt="" class="avatar-xs rounded-circle me-2">' : '';
                return '<div class="d-flex align-items-center">' . $img . '<div><strong>' . htmlspecialchars($row->title) . '</strong><br><small class="text-muted">' . htmlspecialchars($row->subtitle) . '</small></div></div>';
            })
            ->addColumn('price_info', function ($row) {
                $currency = config('global.default_currency_code');
                return '<div><strong>' . $currency . ' ' . $row->price . '</strong><br><small class="text-muted">' . $row->no_of_days . ' Days</small></div>';
            })
            ->addColumn('categories', function ($row) {
                return $row->categories->pluck('title')->implode(', ');
            })
            ->addColumn('trial_days', function ($row) {
                return $row->trial_days ? $row->trial_days . ' Days' : 'No Trial';
            })
            ->addColumn('status', function ($row) {
                return $row->status == 1
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('created_by', function ($row) {
                return $row->creator ? $row->creator->name : 'N/A';
            })
            ->addColumn('timestamps', function ($row) {
                $ca = web_date_in_timezone($row->created_at, 'd M Y');
                $ct = web_date_in_timezone($row->created_at, 'H:i');
                $ua = web_date_in_timezone($row->updated_at, 'd M Y');
                $ut = web_date_in_timezone($row->updated_at, 'H:i');
                return "<div class='d-flex flex-column gap-1'>
                    <div class='d-flex align-items-center gap-2'>
                        <i class='ri-add-circle-line text-success'></i>
                        <span class='text-muted' style='font-size: 11px;'>Created:</span>
                        <span class='fw-medium' style='font-size: 12px;'>{$ca}</span>
                        <span class='badge bg-success-subtle text-success' style='font-size: 10px;'>{$ct}</span>
                    </div>
                    <div class='d-flex align-items-center gap-2'>
                        <i class='ri-refresh-line text-info'></i>
                        <span class='text-muted' style='font-size: 11px;'>Updated:</span>
                        <span class='fw-medium' style='font-size: 12px;'>{$ua}</span>
                        <span class='badge bg-info-subtle text-info' style='font-size: 10px;'>{$ut}</span>
                    </div>
                </div>";
            })
            ->addColumn('action', function ($row) {
                $edit = "<li class='list-inline-item'><a href='" . route('admin.membership_plans.edit', $row->id) . "' class='text-primary d-inline-block'><i class='ri-pencil-fill fs-16'></i></a></li>";
                $delete = "<li class='list-inline-item'><a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='" . route('admin.membership_plans.destroy', $row->id) . "' data-id='" . $row->id . "'><i class='ri-delete-bin-5-fill fs-16'></i></a></li>";
                return "<ul class='list-inline hstack gap-2 mb-0'>{$edit}{$delete}</ul>";
            })
            ->rawColumns(['title_info', 'price_info', 'categories', 'trial_days', 'status', 'timestamps', 'action'])
            ->toJson();
    }

    public function destroy($id)
    {
        try {
            $plan = MembershipPlan::findOrFail($id);
            $plan->delete();
            return response()->json(['status' => 'success', 'message' => 'Membership Plan deleted successfully.'], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 'error', 'message' => 'Membership Plan not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong. Please try later.'], 500);
        }
    }
}
