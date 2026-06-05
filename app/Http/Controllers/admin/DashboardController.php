<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AdminActivityLog;
use Illuminate\Support\Facades\DB;
use Auth;
class DashboardController extends Controller
{
    
    //
    public function dashboard()
{
    $page_heading = "Dashboard";

    $users_count = User::where(['role'=>3])->count();
    $vendors_count = \App\Models\VendorDetail::count();

    // ✅ Correct counts
    $total_vouchers = \App\Models\Voucher::count();
    $total_redemptions = \App\Models\VoucherRedemption::count();

    $average_saving_amount = \App\Models\Voucher::sum(DB::raw('average_saving_amount::numeric'));
    $vouchers_count = $total_vouchers;

    $latest_vouchers = \App\Models\Voucher::with('vendorDetail')
        ->active()
        ->orderBy('created_at', 'desc')
        ->take(10)
        ->get();

    $latest_redemptions = \App\Models\VoucherRedemption::with(['user', 'voucher'])
        ->orderBy('redeemed_at', 'desc')
        ->take(10)
        ->get();

        $vendors_data = \App\Models\VendorDetail::select(
        'vendor_details.id',
        'vendor_details.business_name',
        DB::raw('COUNT(vouchers.id) as total_vouchers')
    )
    ->leftJoin('vouchers', 'vouchers.vendor_detail_id', '=', 'vendor_details.id')
    ->groupBy('vendor_details.id', 'vendor_details.business_name')
    ->orderByDesc('total_vouchers')
    ->take(10) // top 10 vendors
    ->get();

    $vendor_names = $vendors_data->pluck('business_name');
    $vendor_voucher_counts = $vendors_data->pluck('total_vouchers');

$revenue_data = \App\Models\VoucherRedemption::select(
        DB::raw("DATE(redeemed_at) as date"),
        DB::raw("SUM(bill_amount::numeric) as total_bill"),
        DB::raw("SUM(amount_saved::numeric) as total_saved")
    )
    ->groupBy(DB::raw("DATE(redeemed_at)"))
    ->orderBy('date', 'asc')
    ->get();

        
    $dates = $revenue_data->pluck('date');
$total_bill = $revenue_data->pluck('total_bill');
$total_saved = $revenue_data->pluck('total_saved');

    // Calculate total savings: sum of amount_saved across all redemptions
    $total_savings = round(\App\Models\VoucherRedemption::sum(DB::raw('amount_saved::numeric')) ?? 0);

    // Daily Active Subscriptions
    $daily_subscriptions = \App\Models\MembershipPurchase::select(
            DB::raw("DATE(created_at) as date"),
            DB::raw("COUNT(id) as count")
        )
        ->where('status', 1)
        ->where('is_paid', 1)
        ->groupBy(DB::raw("DATE(created_at)"))
        ->orderBy('date', 'asc')
        ->get();

    $daily_dates = $daily_subscriptions->pluck('date')->map(function($date) {
        return \Carbon\Carbon::parse($date)->format('d M Y');
    });
    $daily_counts = $daily_subscriptions->pluck('count');

    // Monthly Active Subscriptions
    $monthly_subscriptions = \App\Models\MembershipPurchase::select(
            DB::raw("TO_CHAR(created_at, 'YYYY-MM') as month"),
            DB::raw("COUNT(id) as count")
        )
        ->where('status', 1)
        ->where('is_paid', 1)
        ->groupBy(DB::raw("TO_CHAR(created_at, 'YYYY-MM')"))
        ->orderBy('month', 'asc')
        ->get();

    $monthly_months = $monthly_subscriptions->pluck('month')->map(function($month) {
        return \Carbon\Carbon::parse($month . '-01')->format('M Y');
    });
    $monthly_counts = $monthly_subscriptions->pluck('count');

    // New vs Returning Customers (Current Month)
    $startOfMonth = \Carbon\Carbon::now()->startOfMonth();
    $endOfMonth = \Carbon\Carbon::now()->endOfMonth();

    $newly_registered_users = User::where('role', 3)
        ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
        ->get();

    $newly_registered_user_ids = $newly_registered_users->pluck('id');

    $redemptions_counts = \App\Models\VoucherRedemption::whereIn('user_id', $newly_registered_user_ids)
        ->whereBetween('redeemed_at', [$startOfMonth, $endOfMonth])
        ->select('user_id', DB::raw('COUNT(id) as total_redemptions'))
        ->groupBy('user_id')
        ->pluck('total_redemptions', 'user_id');

    $new_customers_count = 0;
    $returning_customers_count = 0;

    foreach ($newly_registered_user_ids as $userId) {
        $count = $redemptions_counts->get($userId, 0);
        if ($count == 1) {
            $new_customers_count++;
        } elseif ($count > 1) {
            $returning_customers_count++;
        }
    }

    $membership_plans = \App\Models\MembershipPlan::where('status', 1)->get();
    $all_vendors = \App\Models\VendorDetail::select('user_id', 'business_name')->where('status', 1)->get();
    $categories = \App\Models\Category::where('status', 1)->get();

    return view('admin.dashboard', compact(
    'page_heading',
    'users_count',
    'vendors_count',
    'total_vouchers',
    'total_redemptions',
    'latest_vouchers',
    'latest_redemptions',
    'average_saving_amount',
    'vouchers_count',
    'vendor_names',
    'vendor_voucher_counts',
    'dates',
    'total_bill',
    'total_saved',
    'total_savings',
    'daily_dates',
    'daily_counts',
    'monthly_months',
    'monthly_counts',
    'new_customers_count',
    'returning_customers_count',
    'membership_plans',
    'all_vendors',
    'categories'
));
}

    public function getRevenueData(Request $request)
    {
        $plan_id = $request->input('plan_id');

        $query = \App\Models\MembershipPurchase::select(
                DB::raw("TO_CHAR(created_at, 'YYYY-MM') as month"),
                DB::raw("SUM(total::numeric) as total_revenue")
            )
            ->where('status', 1)
            ->where('is_paid', 1);

        if (!empty($plan_id) && $plan_id !== 'all') {
            $query->where('membership_plan_id', $plan_id);
        }

        $revenue = $query->groupBy(DB::raw("TO_CHAR(created_at, 'YYYY-MM')"))
            ->orderBy('month', 'asc')
            ->get();

        $months = $revenue->pluck('month')->map(function($month) {
            return \Carbon\Carbon::parse($month . '-01')->format('M Y');
        });
        $amounts = $revenue->pluck('total_revenue')->map(function($val) {
            return round(floatval($val), 2);
        });

        return response()->json([
            'months' => $months,
            'amounts' => $amounts
        ]);
    }

    public function getOfferPerformanceData(Request $request)
    {
        $vouchers = \App\Models\Voucher::select('title', 'total_count', 'used_count')
            ->orderBy('used_count', 'desc')
            ->take(15)
            ->get();

        $titles = [];
        $totals = [];
        $redeemed = [];

        foreach($vouchers as $v) {
            $titles[] = \Illuminate\Support\Str::limit($v->title, 25);
            $redeemed[] = (int) $v->used_count;
            // For unlimited vouchers, we can return 0 or null. ApexCharts treats null as missing point.
            // Returning 0 for 'unlimited' total capacity is fine.
            $totals[] = $v->total_count !== null ? (int) $v->total_count : 0; 
        }

        return response()->json([
            'categories' => $titles,
            'redeemed' => $redeemed,
            'totals' => $totals
        ]);
    }


    public function login_track()
    {
        $page_heading = "Login Tracks";
        return view('admin.login_track', compact('page_heading'));
    }
    public function login_track_list(Request $request)
    {

        $query = AdminActivityLog::Join('users', 'users.id', '=', 'admin_activity_logs.user_id')->select(['admin_activity_logs.*', 'users.name']);
        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where(function ($query) use ($search) {
                $query->where('users.name', 'LIKE', "%$search%");
                $query->orwhere('admin_activity_logs.action', 'LIKE', "%$search%");
            });

        }

        return datatables()
            ->of($query)
            ->addIndexColumn() // For serial numbers

            ->toJson();

    }

    public function getVendorPerformanceChartData(Request $request)
    {
        $timeline = $request->input('timeline', 'monthly');
        $vendor_id = $request->input('vendor_user_id', 'all');

        $query = \App\Models\VoucherRedemption::select(
            DB::raw("COUNT(id) as total_redeemed"),
            DB::raw("SUM(bill_amount::numeric) as revenue_amount"),
            DB::raw("SUM(amount_saved::numeric) as discount_amount")
        );

        if ($vendor_id && $vendor_id !== 'all') {
            $query->where('vendor_user_id', $vendor_id);
        }

        if ($timeline === 'daily') {
            $query->addSelect(DB::raw("DATE(redeemed_at) as time_group"))
                  ->where('redeemed_at', '>=', now()->subDays(30));
        } elseif ($timeline === 'yearly') {
            $query->addSelect(DB::raw("TO_CHAR(redeemed_at, 'YYYY') as time_group"));
        } else { // monthly
            $query->addSelect(DB::raw("TO_CHAR(redeemed_at, 'YYYY-MM') as time_group"))
                  ->where('redeemed_at', '>=', now()->subMonths(12));
        }

        $performance_data = $query->groupBy('time_group')
                                  ->orderBy('time_group', 'asc')
                                  ->get();

        $categories = $performance_data->pluck('time_group')->map(function($date) use ($timeline) {
            if ($timeline === 'daily') {
                return \Carbon\Carbon::parse($date)->format('d M');
            } elseif ($timeline === 'yearly') {
                return $date;
            } else {
                return \Carbon\Carbon::parse($date . '-01')->format('M Y');
            }
        });

        $revenue = $performance_data->pluck('revenue_amount')->map(function($v) { return round(floatval($v), 2); });
        $discount = $performance_data->pluck('discount_amount')->map(function($v) { return round(floatval($v), 2); });
        $redeemed = $performance_data->pluck('total_redeemed');

        return response()->json([
            'categories' => $categories,
            'revenue' => $revenue,
            'discount' => $discount,
            'redeemed' => $redeemed
        ]);
    }

    public function getPopularOffersByCategoryData(Request $request)
    {
        $category_id = $request->input('category_id', 'all');

        $query = \App\Models\Voucher::select('vouchers.id', 'vouchers.title', 'vouchers.used_count');

        if ($category_id && $category_id !== 'all') {
            $query->join('voucher_categories', 'voucher_categories.voucher_id', '=', 'vouchers.id')
                  ->where('voucher_categories.category_id', $category_id);
        }

        $vouchers = $query->orderBy('vouchers.used_count', 'desc')
                          ->take(15)
                          ->get();

        $titles = [];
        $redeemed = [];

        foreach($vouchers as $v) {
            $titles[] = \Illuminate\Support\Str::limit($v->title, 25);
            $redeemed[] = (int) $v->used_count;
        }

        return response()->json([
            'categories' => $titles,
            'redeemed' => $redeemed
        ]);
    }
}
