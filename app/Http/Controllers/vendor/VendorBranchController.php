<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorDetail;
use App\Models\VendorBranch;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class VendorBranchController extends Controller
{
    public function index()
    {
         $id=Auth::id();
        $vendor = VendorDetail::where('user_id',$id)->first();
        $vendor_detail_id = $vendor->id;
        $page_heading = "Branches for " . $vendor->business_name;
        return view('vendor.vendors.branches.list', compact('page_heading', 'vendor_detail_id', 'vendor'));
    }

    public function create( $id = null)
    {

         $vendor_detail_id=Auth::id();
         $vendor = VendorDetail::where('user_id',$vendor_detail_id)->first();
         $vendor_detail_id =  $vendor->id;
        $page_heading = "Add Branch for " . $vendor->business_name;
        $branch = null;

        if ($id) {
            $page_heading = "Edit Branch";
            $branch = VendorBranch::findOrFail($id);
        }

        return view('admin.vendors.branches.form', compact('page_heading', 'vendor_detail_id', 'vendor', 'branch', 'id'));
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $is_edit = !empty($id);

        $rules = [
            'vendor_detail_id' => 'required|exists:vendor_details,id',
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'status' => 'required|in:1,0',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        try {
            if ($is_edit) {
                $branch = VendorBranch::findOrFail($id);
                $branch->updated_by = auth()->id();
            } else {
                $branch = new VendorBranch();
                $branch->vendor_detail_id = $request->vendor_detail_id;
                $branch->created_by = auth()->id();
            }

            $branch->name = $request->name;
            $branch->address = $request->address;
            $branch->latitude = $request->latitude;
            $branch->longitude = $request->longitude;
            $branch->status = $request->status;
            $branch->save();

            $message = $is_edit ? 'Branch updated successfully.' : 'Branch created successfully.';
            return response()->json(['status' => 'success', 'message' => $message], 200);

        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function list(Request $request)
    {
         $id=Auth::id();
        $vendor = VendorDetail::where('user_id',$id)->first();
        $vendor_detail_id = $vendor->id;
        $query = VendorBranch::where('vendor_detail_id', $vendor_detail_id)->orderBy('created_at', 'desc');

        return datatables()
            ->of($query)
            ->addIndexColumn()
            ->addColumn('status', function ($row) {
                return $row->status == 1
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at ? $row->created_at->format('d M Y H:i') : '-';
            })
            ->addColumn('action', function ($row) {
                $edit = "<li class='list-inline-item'><a href='" . route('vendor.vendors.branches.edit', ['vendor_detail_id' => $row->vendor_detail_id, 'id' => $row->id]) . "' class='text-primary d-inline-block'><i class='ri-pencil-fill fs-16'></i></a></li>";
                $delete = "<li class='list-inline-item'><a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='" . route('vendor.vendors.branches.destroy', $row->id) . "' data-id='" . $row->id . "'><i class='ri-delete-bin-5-fill fs-16'></i></a></li>";
                return "<ul class='list-inline hstack gap-2 mb-0'>{$edit}{$delete}</ul>";
            })
            ->rawColumns(['status', 'action'])
            ->toJson();
    }

    public function destroy($id)
    {
        try {
            $branch = VendorBranch::findOrFail($id);
            $branch->delete();
            return response()->json(['status' => 'success', 'message' => 'Branch deleted successfully.'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong.'], 500);
        }
    }
}
