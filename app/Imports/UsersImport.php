<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Helpers\EncryptionHelper;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UsersImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        DB::beginTransaction();

        try {

            foreach ($rows as $index => $row) {

                // Skip header
                if ($index == 0) continue;

                $rowNumber = $index + 1;

                $data = [
                    'username' => trim($row[0]),
                    'name'     => trim($row[1]),
                    'email'    => strtolower(trim($row[2])),
                    'password' => trim($row[3]),
                ];

                // VALIDATION
                $validator = Validator::make($data, [
                    'username' => 'required|max:255|unique:users,username',
                    'name'     => 'required|max:255',
                    'email'    => 'required|email',
                    'password' => [
                        'required',
                        'min:8',
                        'regex:/[A-Z]/',
                        'regex:/[a-z]/',
                        'regex:/[0-9]/',
                        'regex:/[A-Za-z]/',
                    ],
                ]);

                if ($validator->fails()) {
                    throw new \Exception("Row {$rowNumber}: " . $validator->errors()->first());
                }

                // EMAIL ENCRYPTION
                $encEmail = EncryptionHelper::encrypt($data['email']);

                // CHECK EMAIL UNIQUE
                if (User::where('email', $encEmail)->exists()) {
                    throw new \Exception("Row {$rowNumber}: Email already exists");
                }

                // INSERT
                User::create([
                    'username' => $data['username'],
                    'name'     => $data['name'],
                    'email'    => $encEmail,
                    'password' => Hash::make($data['password']),
                    'status'   => 1,
                    'role'     => 3,
                ]);
            }

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();
            throw $e; // send error to controller
        }
    }
}