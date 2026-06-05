<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FoodHygieneRating;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class FoodHygieneRatingController extends Controller
{
    public function index()
    {
        $page_heading = "Food Hygiene Ratings";
        return view('vendor.food_hygiene_ratings.list', compact('page_heading'));
    }

    public function create($id = null)
    {
        $page_heading = "Create Food Hygiene Rating";
        $title = '';
        $rating_value = '';
        $description = '';
        $status = 1;

        if (!empty($id)) {
            $page_heading = "Edit Food Hygiene Rating";
            $rating = FoodHygieneRating::find($id);
            if ($rating) {
                $title = $rating->title;
                $rating_value = $rating->rating_value;
                $description = $rating->description;
                $status = $rating->status;
            }
        }

        return view('vendor.food_hygiene_ratings.form', compact('page_heading', 'id', 'title', 'rating_value', 'description', 'status'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $rules = [
            'title' => 'required|max:255',
            'rating_value' => 'nullable|integer',
            'description' => 'nullable',
            'status' => 'required|in:0,1',
        ];

        $validator = Validator::make($request->all(), $rules);
        
        $validator->after(function ($validator) use ($request, $id) {
            // Check title uniqueness
            $titleExists = FoodHygieneRating::where('title', $request->title);
            if (!empty($id)) {
                $titleExists->where('id', '!=', $id);
            }
            if ($titleExists->exists()) {
                $validator->errors()->add('title', 'This food hygiene rating title already exists.');
            }
        });
        
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        try {
            if (!empty($id)) {
                $rating = FoodHygieneRating::find($id);
                $rating->updated_by = auth()->id();
            } else {
                $rating = new FoodHygieneRating();
                $rating->created_by = auth()->id();
            }

            $rating->title = $request->title;
            $rating->rating_value = $request->rating_value;
            $rating->description = $request->description;
            $rating->status = $request->status;
            $rating->save();

            $message = !empty($id) ? 'Food Hygiene Rating updated successfully.' : 'Food Hygiene Rating created successfully.';
            return response()->json(['status' => 'success', 'message' => $message], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function list(Request $request)
    {
        $query = FoodHygieneRating::query();
        $query->with(['creator', 'editor']);

        return datatables()
            ->of($query)
            ->filter(function ($instance) use ($request) {
                if ($request->has('search') && $request->search['value']) {
                    $search = $request->search['value'];
                    $instance->where(function ($w) use ($search) {
                        $w->where('title', 'ILIKE', "%{$search}%");
                    });
                }
            })
            ->addIndexColumn()
            ->addColumn('title_info', function ($row) {
                $ratingBadge = $row->rating_value !== null ? '<span class="badge bg-primary-subtle text-primary ms-2">' . $row->rating_value . '</span>' : '';
                return '<div><strong>' . htmlspecialchars($row->title) . '</strong>' . $ratingBadge . '</div>';
            })
            ->addColumn('status', function ($row) {
                return $row->status == 1
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('created_by', function ($row) {
                return $row->creator ? $row->creator->name : 'N/A';
            })
            ->addColumn('timestamps', function ($row) {
                $ca = web_date_in_timezone($row->created_at, 'd M Y');
                $ct = web_date_in_timezone($row->created_at, 'H:i');
                $ua = web_date_in_timezone($row->updated_at, 'd M Y');
                $ut = web_date_in_timezone($row->updated_at, 'H:i');
                return "<div class='d-flex flex-column gap-1'>
                    <div class='d-flex align-items-center gap-2'>
                        <i class='ri-add-circle-line text-success'></i>
                        <span class='text-muted' style='font-size: 11px;'>Created:</span>
                        <span class='fw-medium' style='font-size: 12px;'>{$ca}</span>
                        <span class='badge bg-success-subtle text-success' style='font-size: 10px;'>{$ct}</span>
                    </div>
                    <div class='d-flex align-items-center gap-2'>
                        <i class='ri-refresh-line text-info'></i>
                        <span class='text-muted' style='font-size: 11px;'>Updated:</span>
                        <span class='fw-medium' style='font-size: 12px;'>{$ua}</span>
                        <span class='badge bg-info-subtle text-info' style='font-size: 10px;'>{$ut}</span>
                    </div>
                </div>";
            })
            ->addColumn('action', function ($row) {
                $edit = "<li class='list-inline-item'><a href='" . route('vendor.food_hygiene_ratings.edit', $row->id) . "' class='text-primary d-inline-block'><i class='ri-pencil-fill fs-16'></i></a></li>";
                $delete = "<li class='list-inline-item'><a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='" . route('vendor.food_hygiene_ratings.destroy', $row->id) . "' data-id='" . $row->id . "'><i class='ri-delete-bin-5-fill fs-16'></i></a></li>";
                return "<ul class='list-inline hstack gap-2 mb-0'>{$edit}{$delete}</ul>";
            })
            ->rawColumns(['title_info', 'status', 'timestamps', 'action'])
            ->toJson();
    }

    public function destroy($id)
    {
        try {
            $rating = FoodHygieneRating::findOrFail($id);
            $rating->delete();
            return response()->json(['status' => 'success', 'message' => 'Food Hygiene Rating deleted successfully.'], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 'error', 'message' => 'Food Hygiene Rating not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong. Please try later.'], 500);
        }
    }
}
