<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VouchersExport implements FromCollection, WithHeadings
{
    protected $vouchers;

    public function __construct($vouchers)
    {
        $this->vouchers = $vouchers;
    }

    public function collection()
    {
        return $this->vouchers->map(function ($voucher) {

            $categories = $voucher->categories->pluck('title')->implode(', ');

            // Discount logic (same as datatable)
            if (in_array($voucher->offer_type, ['percentage', 'fixed'])) {
                $discount = $voucher->offer_type == 'percentage'
                    ? $voucher->discount_value . '%'
                    : config('global.default_currency_code') . ' ' . $voucher->discount_value;
            } else {
                $discount = config('global.default_currency_code') . ' ' . ($voucher->per_piece_price ?? '0.00');
            }

            // Usage
            $usage = $voucher->total_count
                ? $voucher->used_count . ' / ' . $voucher->total_count
                : 'Unlimited';

            return [
                $voucher->title,
                $voucher->vendorDetail->business_name ?? 'N/A',
                $categories,
                ucwords(str_replace('_', ' ', $voucher->offer_type)),
                $discount,
                $usage,
                optional($voucher->expiry_date)->format('d M Y'),
                $voucher->status ? 'Active' : 'Inactive',
                $voucher->is_trending ? 'Yes' : 'No',
                $voucher->is_featured ? 'Yes' : 'No',
                $voucher->created_at->format('d M Y'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Title',
            'Vendor',
            'Categories',
            'Offer Type',
            'Discount',
            'Usage',
            'Expiry Date',
            'Status',
            'Trending',
            'Featured',
            'Created At',
        ];
    }
}
