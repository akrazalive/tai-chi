<?php

namespace App\Traits;

use App\Models\VoucherRedemption;



trait VoucherAPIResponseTrait
{
    /**
     * Map a voucher object to the standard API response structure.
     */
    public function mapVoucherResponse($voucher, $latitude = null, $longitude = null, $user_id = 0, $user_plan_id = null)
    {
        $nearest_branch = null;
        $distance_text = "";
        $distance_value = null;

        // Calculate distances and find nearest branch if user location is provided
        if ($latitude && $longitude && $voucher->branches->count() > 0) {
            $branches_with_distance = $voucher->branches->map(function ($branch) use ($latitude, $longitude) {
                $dist = 6371 * acos(cos(deg2rad($latitude)) * cos(deg2rad($branch->latitude)) * cos(deg2rad($branch->longitude) - deg2rad($longitude)) + sin(deg2rad($latitude)) * sin(deg2rad($branch->latitude)));
                $branch->distance = $dist;
                return $branch;
            });

            $nearest_branch = $branches_with_distance->sortBy('distance')->first();
            $distance_value = $nearest_branch->distance;
            $distance_text = number_format($nearest_branch->distance, 2) . " km away";
        } else if ($voucher->branches->count() > 0) {
            // Default to first branch if no location provided
            $nearest_branch = $voucher->branches->first();
        }

        // Membership Lock Logic
        $all_plans = collect();
        foreach ($voucher->categories as $category) {
            $all_plans = $all_plans->concat($category->membershipPlans);
        }
        $all_plans = $all_plans->unique('id');
        $all_plan_ids = $all_plans->pluck('id')->toArray();

        $is_locked = '0';
        if ($user_id <= 0) {
            $is_locked = '1';
        } elseif (count($all_plan_ids) > 0) {
            if (!$user_plan_id || !in_array($user_plan_id, $all_plan_ids)) {
                $is_locked = '1';
            }
        }

        // Badge - title of the lowest priced plan
        $badge = "";
        if ($all_plans->count() > 0) {
            $badge = $all_plans->sortBy(function ($plan) {
                return (float)$plan->price;
            })->first()->title;
        }

        // Prepare nearest branch response
        $nearest_branch_data = null;
        if ($nearest_branch) {
            $nearest_branch_data = [
                'id' => (string)$nearest_branch->id,
                'name' => $nearest_branch->name,
                'address' => $nearest_branch->address,
                'latitude' => (string)$nearest_branch->latitude,
                'longitude' => (string)$nearest_branch->longitude,
                'distance' => $distance_text,
                'distance_km' => $distance_value ? (string)$distance_value : "0"
            ];
        }

        $final_remaining_count = $voucher->remaining_count;
        $final_total_count = $voucher->total_count;
        $vouchers_remaining_text = $final_total_count ? $final_remaining_count . " of " . $final_total_count . " vouchers remaining" : "Unlimited available";

        if ($voucher->voucher_limit_type == 'per_user') {
            $final_total_count = $voucher->per_user_limit;
            $redemptions_count = VoucherRedemption::where('voucher_id', $voucher->id)->where('user_id', $user_id)->count();
            $final_remaining_count = max(0, $final_total_count - $redemptions_count);
            $vouchers_remaining_text = $final_total_count ? $final_remaining_count . " of " . $final_total_count . " vouchers remaining" : "Unlimited available";
        }
        
        return [
            'id' => (string)$voucher->id,
            'title' => $voucher->title,
            'description' => $voucher->description,
            'offer_type' => $voucher->offer_type,
            'discount_value' => $voucher->offer_type === 'percentage' ? (string)(float)$voucher->discount_value : (string)$voucher->discount_value,
            'per_piece_price' => (string)$voucher->per_piece_price,
            'image_url' => $voucher->image_url,
            'expiry_date' => $voucher->expiry_date ? $voucher->expiry_date->format('d M Y') : 'No Expiry',
            'expiry_timestamp' => $voucher->expiry_date ? $voucher->expiry_date->timestamp : 9999999999,
            'remaining_count' => (string)$final_remaining_count,
            'total_count' => (string)$final_total_count,
            'voucher_limit_type' => (string)$voucher->voucher_limit_type,
            'vouchers_remaining_text' => $vouchers_remaining_text,
            'vendor_name' => $voucher->vendorDetail->business_name ?? '',
            'vendor_details' => $voucher->vendorDetail ? [
                'id' => (string)$voucher->vendorDetail->id,
                'business_name' => $voucher->vendorDetail->business_name,
                'about' => $voucher->vendorDetail->business_description,
                'logo_url' => $voucher->vendorDetail->logo_url,
                'user' => $voucher->vendorDetail->user ? [
                    'id' => (string)$voucher->vendorDetail->user->id,
                    'name' => $voucher->vendorDetail->user->name,
                    'username' => $voucher->vendorDetail->user->username,
                    'email' => $voucher->vendorDetail->user->email,
                    'user_image_url' => $voucher->vendorDetail->user->user_image_url,
                ] : null
            ] : null,
            'category_name' => $voucher->categories->first()->title ?? '',
            'categories' => $voucher->categories->map(function ($cat) {
                return [
                    'id' => (string)$cat->id,
                    'title' => $cat->title,
                    'image_url' => $cat->image_url,
                    'icon_url' => $cat->icon_url
                ];
            }),
            'badge' => $badge,
            'is_locked' => $is_locked,
            'is_favourite' => $voucher->favorites->count() > 0 ? "1" : "0",
            'is_favoriated' => $voucher->favorites->count() > 0 ? "1" : "0",
            'distance_text' => $distance_text,
            'distance_km' => $distance_value ? (string)$distance_value : "0",
            'nearest_branch' => $nearest_branch_data,
            'terms_and_conditions' => $voucher->terms_and_conditions
        ];
    }
}
