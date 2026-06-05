<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FoodHygieneRating;
use App\Models\BusinessType;
use App\Models\Category;
use App\Models\Country;

class MasterDataController extends Controller
{
    public function getCountries(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10);
            $searchText = $request->input('search_text', '');

            $query = Country::where('active', 1);

            if (!empty($searchText)) {
                $query->where('name', 'ilike', '%' . $searchText . '%');
            }

            $countries = $query->orderBy('name', 'asc')
                ->paginate($perPage, ['id', 'name', 'dial_code', 'prefix', 'active']);

            $status = "1";
            $message = "Countries fetched successfully.";
            $o_data['countries'] = convert_all_elements_to_string($countries->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $countries->currentPage(),
                'last_page' => (string) $countries->lastPage(),
                'per_page' => (string) $countries->perPage(),
                'total' => (string) $countries->total(),
                'from' => (string) $countries->firstItem(),
                'to' => (string) $countries->lastItem(),
            ];
        } catch (\Exception $e) {
            $message = "Something went wrong: " . $e->getMessage();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }
    public function getFoodHygieneRatings(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $ratings = FoodHygieneRating::where('status', 1)
                ->orderBy('rating_value', 'desc')
                ->get(['id', 'title', 'rating_value', 'description']);

            $status = "1";
            $message = "Food hygiene ratings fetched successfully.";
            $o_data['ratings'] = convert_all_elements_to_string($ratings->toArray(), true);
        } catch (\Exception $e) {
            $message = "Something went wrong: " . $e->getMessage();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }

    public function getBusinessTypes(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10); // Default 10 items per page
            $searchText = $request->input('search_text', '');

            $query = BusinessType::where('status', 1);

            // Apply search filter
            if (!empty($searchText)) {
                $query->where('title', 'like', '%' . $searchText . '%');
            }

            // Paginate results
            $businessTypes = $query->orderBy('title', 'asc')
                ->paginate($perPage, ['id', 'title', 'status']);

            $status = "1";
            $message = "Business types fetched successfully.";
            $o_data['business_types'] = convert_all_elements_to_string($businessTypes->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $businessTypes->currentPage(),
                'last_page' => (string) $businessTypes->lastPage(),
                'per_page' => (string) $businessTypes->perPage(),
                'total' => (string) $businessTypes->total(),
                'from' => (string) $businessTypes->firstItem(),
                'to' => (string) $businessTypes->lastItem(),
            ];
        } catch (\Exception $e) {
            $message = "Something went wrong: " . $e->getMessage();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }

    public function getCategories(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10); // Default 10 items per page
            $searchText = $request->input('search_text', '');

            $query = Category::where('status', 1);

            // Apply search filter
            if (!empty($searchText)) {
                $query->where('title', 'like', '%' . $searchText . '%');
            }

            // Paginate results
            $categories = $query->orderBy('title', 'asc')
                ->paginate($perPage, ['id', 'title', 'description', 'image', 'icon', 'status']);

            $status = "1";
            $message = "Categories fetched successfully.";
            $o_data['categories'] = convert_all_elements_to_string($categories->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $categories->currentPage(),
                'last_page' => (string) $categories->lastPage(),
                'per_page' => (string) $categories->perPage(),
                'total' => (string) $categories->total(),
                'from' => (string) $categories->firstItem(),
                'to' => (string) $categories->lastItem(),
            ];
        } catch (\Exception $e) {
            $message = "Something went wrong: " . $e->getMessage();
        }

        return response()->json([
            'status' => $status,
            'message' => $message,
            'oData' => (object) $o_data,
            'errors' => (object) $errors,
        ]);
    }
}
