<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class VendorsExport implements FromCollection, WithHeadings
{
    protected $vendors;

    public function __construct($vendors)
    {
        $this->vendors = $vendors;
    }

    public function collection()
    {
        return $this->vendors->map(function ($vendor) {

            return [
                $vendor->business_name,
                $vendor->businessType->title ?? '',
                $vendor->user->name ?? '',
                $vendor->user->email ?? '',
                $vendor->user->username ?? '',
                $vendor->categories->pluck('title')->implode(', '),
                $vendor->status == 1 ? 'Active' : 'Inactive',
                $vendor->need_for_approval == 1 ? 'Pending' : 'Verified',
                $vendor->created_at->format('d M Y'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Business Name',
            'Business Type',
            'Owner Name',
            'Owner Email',
            'Username',
            'Categories',
            'Status',
            'Approval',
            'Created At',
        ];
    }
}
