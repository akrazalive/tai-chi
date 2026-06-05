<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\AdminActivityLog;
use App\Models\VendorDetail;
use Illuminate\Support\Facades\DB;
use Auth;

class DashboardController extends Controller
{
    //
       public function dashboard()
{
    $page_heading = "Dashboard";

    $id=Auth::id();
  
     $vendor = VendorDetail::with(['user', 'categories', 'openingHours', 'vendorDocuments'])->where('user_id',$id)->first();

    $users_count = User::where(['role'=>3])->count();
    $vendors_count = \App\Models\VendorDetail::count();

    // ✅ Correct counts
    $total_vouchers = \App\Models\Voucher::where('vendor_detail_id',$vendor->id)->count();
    $total_redemptions = \App\Models\VoucherRedemption::where('vendor_user_id',$id)->count();

    $average_saving_amount = \App\Models\Voucher::where('vendor_detail_id',$vendor->id)->sum(DB::raw('average_saving_amount::numeric'));
    $vouchers_count = $total_vouchers;

    $latest_vouchers = \App\Models\Voucher::where('vendor_detail_id',$vendor->id)->with('vendorDetail')
    
        ->active()
        ->orderBy('created_at', 'desc')
        ->take(10)
        ->get();

    $latest_redemptions = \App\Models\VoucherRedemption::where('vendor_user_id',$id)->
    with(['user', 'voucher'])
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
    ->where('vendor_user_id',$id)
    ->groupBy(DB::raw("DATE(redeemed_at)"))
    ->orderBy('date', 'asc')
    ->get();

        
    $dates = $revenue_data->pluck('date');
$total_bill = $revenue_data->pluck('total_bill');
$total_saved = $revenue_data->pluck('total_saved');
    $vendor_vouchers = \App\Models\Voucher::where('vendor_detail_id', $vendor->id)->get();

    return view('vendor.dashboard', compact(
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
    'vendor_vouchers'
));
}



    public function login_track()
    {
        $page_heading = "Login Tracks";
        return view('vendor.login_track', compact('page_heading'));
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

    public function getEarningsPerformanceData(Request $request)
    {
        $timeline = $request->input('timeline', 'monthly');
        $voucher_id = $request->input('voucher_id', 'all');
        $vendor_user_id = Auth::id();

        $query = \App\Models\VoucherRedemption::select(
            DB::raw("SUM(bill_amount::numeric) as revenue_amount")
        )->where('vendor_user_id', $vendor_user_id);

        if ($voucher_id && $voucher_id !== 'all') {
            $query->where('voucher_id', $voucher_id);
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

        return response()->json([
            'categories' => $categories,
            'revenue' => $revenue
        ]);
    }
}
