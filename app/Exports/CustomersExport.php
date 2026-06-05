<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CustomersExport implements FromCollection, WithHeadings
{
    protected $users;

    public function __construct($users)
    {
        $this->users = $users;
    }

    public function collection()
    {
        return $this->users->map(function ($user) {
            return [
                $user->name,
                $user->email,
                $user->username,
                $user->membershipPlan->title ?? 'No Plan',
                $user->membershipPlan->price ?? '',
                $user->membership_expiry_date,
                $user->status == 1 ? 'Active' : 'Inactive',
                $user->created_at->format('d M Y'),
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Name',
            'Email',
            'Username',
            'Plan',
            'Plan Price',
            'Expiry Date',
            'Status',
            'Joined Date',
        ];
    }
}