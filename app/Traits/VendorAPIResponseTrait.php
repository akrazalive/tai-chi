<?php

namespace App\Traits;

use App\Models\VendorDetail;

trait VendorAPIResponseTrait
{
    /**
     * Map a vendor object to the standard API response structure.
     */
    public function mapVendorResponse($vendor, $latitude = null, $longitude = null)
    {
        $nearest_branch = null;
        $distance_text = "";
        $distance_value = null;

        if ($latitude && $longitude && $vendor->branches->count() > 0) {
            $branches_with_distance = $vendor->branches->map(function ($branch) use ($latitude, $longitude) {
                $dist = 6371 * acos(cos(deg2rad($latitude)) * cos(deg2rad($branch->latitude)) * cos(deg2rad($branch->longitude) - deg2rad($longitude)) + sin(deg2rad($latitude)) * sin(deg2rad($branch->latitude)));
                $branch->distance = $dist;
                return $branch;
            });

            $nearest_branch = $branches_with_distance->sortBy('distance')->first();
            $distance_value = $nearest_branch->distance;
            $distance_text = number_format($nearest_branch->distance, 2) . " km away";
        } else if ($vendor->branches->count() > 0) {
            $nearest_branch = $vendor->branches->first();
        }

        return [
            'id' => (string)$vendor->id,
            'business_name' => $vendor->business_name,
            'about' => $vendor->business_description,
            'logo_url' => $vendor->logo_url,
            'distance_text' => $distance_text,
            'distance_km' => $distance_value ? (string)$distance_value : "0",
            'categories' => $vendor->categories->map(function ($cat) {
                return [
                    'id' => (string)$cat->id,
                    'title' => $cat->title,
                    'image_url' => $cat->image_url,
                    'icon_url' => $cat->icon_url
                ];
            }),
            'nearest_branch' => $nearest_branch ? [
                'id' => (string)$nearest_branch->id,
                'name' => $nearest_branch->name,
                'address' => $nearest_branch->address,
                'latitude' => (string)$nearest_branch->latitude,
                'longitude' => (string)$nearest_branch->longitude,
            ] : null,
            'offers_count' => (string)$vendor->vouchers->count()
        ];
    }
}
