<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VoucherRedemption;
use App\Models\VendorDetail;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class VoucherRedemptionController extends Controller
{
    public function index(Request $request)
    {
        $page_heading = 'Voucher Redemptions';
        $user_id = $request->input('user_id');
        $user_name = null;
        if ($user_id) {
            $user_name = \App\Models\User::where('id', $user_id)->value('name');
        }
        return view('vendor.redemptions.list', compact('page_heading', 'user_id', 'user_name'));
    }

    public function list(Request $request)
    {

        $id=Auth::id();
   //  $vendor = VendorDetail::with(['user', 'categories', 'openingHours', 'vendorDocuments'])->where('user_id',$id)->first();
        $query = VoucherRedemption::with(['user', 'vendorUser.vendorDetail', 'voucher'])->where('vendor_user_id',$id)
            ->orderBy('redeemed_at', 'desc');

        if ($request->has('user_id') && !empty($request->user_id)) {
            $query->where('user_id', $request->user_id);
        }

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('order_info', function ($row) {
                $order_no = $row->order_number ?? '#' . $row->qr_code_string;
                return '<div>
                    <span class="fw-medium">' . $order_no . '</span><br>
                    <small class="text-muted">' . $row->redeemed_at->format('d M Y, h:i A') . '</small>
                </div>';
            })
            ->addColumn('customer', function ($row) {
                $name = $row->user->name ?? 'N/A';
                $email = $row->user->email ?? '';
                return '<div>
                    <span class="fw-medium">' . $name . '</span><br>
                    <small class="text-muted">' . $email . '</small>
                </div>';
            })
            ->addColumn('vendor', function ($row) {
                $business_name = $row->vendorUser->vendorDetail->business_name ?? $row->vendorUser->name ?? 'N/A';
                return '<span class="fw-medium">' . $business_name . '</span>';
            })
            ->addColumn('voucher', function ($row) {
                return '<span class="fw-medium">' . $row->voucher_title . '</span>';
            })
            ->addColumn('amount', function ($row) {
                $currency = config('global.default_currency_code', '£');
                return '<div>
                    <span class="text-primary fw-medium">' . $currency . number_format($row->bill_amount, 2) . '</span><br>
                    <small class="text-success">' . $currency . number_format($row->amount_saved, 2) . ' saved</small>
                </div>';
            })
            ->addColumn('action', function ($row) {
                return '<li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" title="View Details">
                            <a href="' . route('vendor.redemptions.show', $row->id) . '" class="text-primary d-inline-block">
                                <i class="ri-eye-fill fs-16"></i>
                            </a>
                        </li>';
            })
            ->rawColumns(['order_info', 'customer', 'vendor', 'voucher', 'amount', 'action'])
            ->make(true);
    }

    public function show($id)
    {
        $redemption = VoucherRedemption::with(['user', 'vendorUser.vendorDetail', 'voucher.categories'])->find($id);
        
        if (!$redemption) {
            return redirect()->route('vendor.redemptions')->with('error', 'Redemption record not found.');
        }

        $page_heading = 'Redemption Details';
        return view('vendor.redemptions.show', compact('page_heading', 'redemption'));
    }
}
