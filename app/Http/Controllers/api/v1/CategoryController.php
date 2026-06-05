<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\MembershipPlan;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use DB;

class CategoryController extends Controller
{
    public function get_categories(Request $request)
{
    $status = "0";
    $message = "";
    $o_data = [];
    $errors = [];

    $rules = [
        'access_token' => 'nullable',
    ];

    $validator = Validator::make($request->all(), $rules);
    if ($validator->fails()) {
        $errors = $validator->errors();
        $message = "Please fix the form errors.";
        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors
        ], 200);
    }

    $user_id = processAccesToken($request->access_token);
    $user = null;
    if ($user_id > 0) {
        $user = User::find($user_id);
    }

    $user_plan_id = $user->membership_plan_id ?? null;
    $search = $request->q;

    // ✅ FIXED QUERY (Postgres-safe)
    $query = Category::where('categories.status', 1)
        ->leftJoin('membership_plan_categories as mpc', 'categories.id', '=', 'mpc.category_id')
        ->with(['membershipPlans'])
        ->select('categories.*', DB::raw('MIN(mpc.membership_plan_id) as plan_sort'))
        ->groupBy('categories.id')
        ->orderBy('plan_sort', 'asc'); // ✅ ORDER SAFE

    if (!empty($search)) {
        $query->where(function($q) use ($search) {
            $q->where('categories.title', 'LIKE', "%{$search}%")
              ->orWhereHas('vendors', function($vq) use ($search) {
                  $vq->where('business_name', 'LIKE', "%{$search}%")
                    ->orWhereHas('branches', function($bq) use ($search) {
                        $bq->where('address', 'LIKE', "%{$search}%")
                          ->orWhere('name', 'LIKE', "%{$search}%");
                    });
              });
        });
    }

    $categories = $query->get();

    $category_list = $categories->map(function($category) use ($user_plan_id, $user_id) {
        $plans = $category->membershipPlans;
        $plan_ids = $plans->pluck('id')->toArray();

        $is_locked = '0'; 
        if ($user_id <= 0) {
            $is_locked = '1';
        } elseif ($plans->count() > 0) {
            if (!$user_plan_id || !in_array($user_plan_id, $plan_ids)) {
                $is_locked = '1';
            }
        }

        $badge = "";
        if ($plans->count() > 0) {
            $badge = $plans->sortBy('price')->first()->title;
        }

        return [
            'id' => (string)$category->id,
            'title' => $category->title,
            'image_url' => $category->image_url,
            'icon_url' => $category->icon_url,
            'badge' => $badge,
            'is_locked' => $is_locked
        ];
    });

    $status = "1";
    $message = "Categories fetched successfully.";
    $o_data['categories'] = convert_all_elements_to_string($category_list->toArray(), true);

    return response()->json([
        'status' => $status,
        'message' => $message,
        'oData' => (object) $o_data,
        'errors' => (object) $errors
    ]);
} 
}
