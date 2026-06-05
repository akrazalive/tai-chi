<?php

namespace App\Http\Controllers\vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactUs;
use Illuminate\Support\Facades\DB;

class ContactUsController extends Controller
{
    public function index()
    {
        $page_heading = "Contact Us Submissions";
        return view('vendor.contact_us.list', compact('page_heading'));
    }

    public function list(Request $request)
    {
        $query = ContactUs::query();

        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ILIKE', "%{$search}%")
                  ->orWhere('email', 'ILIKE', "%{$search}%")
                  ->orWhere('subject', 'ILIKE', "%{$search}%")
                  ->orWhere('message', 'ILIKE', "%{$search}%");
            });
        }

        return datatables()
            ->of($query)
            ->addIndexColumn()
            ->addColumn('subject_message', function ($row) {
                $read_badge = $row->is_read ? '<span class="badge bg-success-subtle text-success ms-2">Read</span>' : '<span class="badge bg-warning-subtle text-warning ms-2">Unread</span>';
                $message_preview = strlen($row->message) > 50 ? substr($row->message, 0, 50) . '...' : $row->message;
                return '<div class="d-flex flex-column">
                    <div><strong>' . htmlspecialchars($row->subject) . '</div>
                    <div class="text-muted" style="font-size: 11px;">' . htmlspecialchars($message_preview) . '</div>
                </div>';
            })
            ->addColumn('timestamps', function ($row) {
                $ca = web_date_in_timezone($row->created_at, 'd M Y');
                $ct = web_date_in_timezone($row->created_at, 'H:i');
                return "<div class='d-flex flex-column gap-1'>
                    <div class='d-flex align-items-center gap-2'>
                        <i class='ri-calendar-line text-primary'></i>
                        <span class='fw-medium' style='font-size: 12px;'>{$ca}</span>
                        <span class='badge bg-primary-subtle text-primary' style='font-size: 10px;'>{$ct}</span>
                    </div>
                </div>";
            })
            ->addColumn('action', function ($row) {
                $view = "<li class='list-inline-item'><a href='" . route('vendor.contact_us.show', $row->id) . "' class='text-info d-inline-block'><i class='ri-eye-fill fs-16'></i></a></li>";
                $delete = "<li class='list-inline-item'><a class='text-danger d-inline-block delete-btn' href='javascript:void(0);' data-id='" . $row->id . "'><i class='ri-delete-bin-5-fill fs-16'></i></a></li>";
                return "<ul class='list-inline hstack gap-2 mb-0'>{$delete}</ul>";
            })
            ->rawColumns(['subject_message', 'timestamps', 'action'])
            ->toJson();
    }

    public function show($id)
    {
        $page_heading = "Contact Submission Details";
        $contact = ContactUs::findOrFail($id);
        
        // Mark as read
        if (!$contact->is_read) {
            $contact->update(['is_read' => true]);
        }

        return view('vendor.contact_us.show', compact('page_heading', 'contact'));
    }

    public function destroy($id)
    {
        try {
            $contact = ContactUs::findOrFail($id);
            $contact->delete();
            return response()->json(['status' => 'success', 'message' => 'Contact submission deleted successfully.'], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 'error', 'message' => 'Contact submission not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong. Please try later.'], 500);
        }
    }

    public function updateNotes(Request $request, $id)
    {
        try {
            $contact = ContactUs::findOrFail($id);
            $contact->update(['admin_notes' => $request->admin_notes]);
            return response()->json(['status' => 'success', 'message' => 'Notes updated successfully.'], 200);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong.'], 500);
        }
    }
}
