<?php

namespace App\Http\Controllers\api\v1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MemberActivityLog;
use App\Models\User;
use Validator, DB;
use Carbon\Carbon;

class ActivityLogController extends Controller
{
    /**
     * Get activity log list for logged-in user with filters
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function get_activity_log_list(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'page' => 'nullable|integer|min:1',
            'limit' => 'nullable|integer|min:1|max:100',
            'from_date' => 'nullable|date',
            'to_date' => 'nullable|date',
            'action' => 'nullable|in:login,logout',
            'sort_by' => 'nullable|in:created_at,action',
            'order' => 'nullable|in:asc,desc',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            $message = 'Invalid access token';
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        try {
            $page = $request->input('page', 1);
            $limit = $request->input('limit', 10);
            $offset = ($page - 1) * $limit;
            $sortBy = $request->input('sort_by', 'created_at');
            $order = $request->input('order', 'desc');

            $user_id = $request->user_id;

            $query = MemberActivityLog::where('user_id', $user_id);

            // Apply date range filters
            if ($request->filled('from_date')) {
                $query->whereDate('created_at', '>=', $request->from_date);
            }

            if ($request->filled('to_date')) {
                $query->whereDate('created_at', '<=', $request->to_date);
            }

            // Apply action filter
            if ($request->filled('action')) {
                $query->where('action', $request->action);
            }

            $total = $query->count();

            $activityLogs = $query->offset($offset)
                ->limit($limit)
                ->orderBy($sortBy, $order)
                ->with(['user'])
                ->get();

            $status = "1";
            $message = "Activity log list fetched successfully.";
            $o_data['list'] = convert_all_elements_to_string($activityLogs->toArray(), true);
            $o_data['total'] = (string) $total;
            $o_data['page'] = (string) $page;
            $o_data['limit'] = (string) $limit;

        } catch (\Exception $e) {
            $message = "Something went wrong. Please try later.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 500);
        }

        return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors]);
    }

    /**
     * Get recent activity logs (last 5)
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function get_recent_activity_logs(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        $rules = [
            'access_token' => 'required',
            'limit' => 'nullable|integer|min:1|max:50',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            $errors = $validator->errors();
            $message = "Please fix the form errors.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        $user_id = validateAccesToken($request->access_token);
        if (!$user_id) {
            $message = 'Invalid access token';
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 200);
        }

        try {
            $limit = $request->input('limit', 5);
            $user_id = $request->user_id;

            $activityLogs = MemberActivityLog::where('user_id', $user_id)
                ->orderBy('created_at', 'desc')
                ->limit($limit)
                ->with(['user'])
                ->get();

            $status = "1";
            $message = "Recent activity logs fetched successfully.";
            $o_data['list'] = convert_all_elements_to_string($activityLogs->toArray(), true);

        } catch (\Exception $e) {
            $message = "Something went wrong. Please try later.";
            return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors], 500);
        }

        return response()->json(['status' => $status, 'message' => $message, 'oData' => (object) $o_data, 'errors' => (object) $errors]);
    }
}
