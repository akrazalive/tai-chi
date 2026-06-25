<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;
use Illuminate\Support\Facades\Validator;

class FaqController extends Controller
{
    public function index()
    {
        $page_heading = "FAQs";
        return view('admin.faqs.list', compact('page_heading'));
    }

    public function list(Request $request)
    {
        if ($request->ajax()) {
            $data = Faq::select('*');
            return datatables()
                ->of($data)
                ->addIndexColumn()
                ->filter(function ($instance) use ($request) {
                    if (!empty($request->get('search'))) {
                        $instance->where(function ($w) use ($request) {
                            $search = $request->get('search');
                            $w->orWhere('question', 'LIKE', "%$search%")
                                ->orWhere('answer', 'LIKE', "%$search%");
                        });
                    }
                })
                ->addColumn('status', function ($row) {
                    return $row->status ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                })
                ->addColumn('action', function ($row) {
                    $edit = '<li class="list-inline-item"><a href="' . route('admin.faqs.edit', $row->id) . '" class="text-primary d-inline-block edit-btn"><i class="ri-pencil-fill fs-16"></i></a></li>';
                    $delete = '<li class="list-inline-item"><a class="text-danger d-inline-block delete-btn" href="javascript:void(0);" data-id="' . $row->id . '"><i class="ri-delete-bin-5-fill fs-16"></i></a></li>';
                    return '<ul class="list-inline hstack gap-2 mb-0">' . $edit . $delete . '</ul>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
    }

    public function create($id = null)
    {
        $page_heading = 'Manage FAQ';
        $faq = null;
        if ($id) {
            $faq = Faq::find($id);
            if (!$faq) {
                return redirect()->route('admin.faqs')->with('error', 'FAQ not found.');
            }
        }
        return view('admin.faqs.create', compact('page_heading', 'faq'));
    }

    public function store(Request $request)
    {
        $rules = [
            'question'    => 'required',
            'question_fa' => 'nullable|string',
            'answer'      => 'required',
            'answer_fa'   => 'nullable|string',
            'status'      => 'required',
            'sort_order'  => 'nullable|integer',
        ];

        $validator = Validator::make($request->all(), $rules);
        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'message' => $validator->errors()->first()], 422);
        }

        try {
            $data = [
                'question'    => $request->question,
                'question_fa' => $request->question_fa,
                'answer'      => $request->answer,
                'answer_fa'   => $request->answer_fa,
                'status'      => $request->status,
                'type'        => $request->type,
                'sort_order'  => $request->sort_order ?? 0,
            ];

            if ($request->id) {
                Faq::where('id', $request->id)->update($data);
                $message = 'FAQ updated successfully';
            } else {
                Faq::create($data);
                $message = 'FAQ created successfully';
            }

            return response()->json(['status' => 'success', 'message' => $message]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $faq = Faq::find($id);
            if ($faq) {
                $faq->delete();
                return response()->json(['status' => 'success', 'message' => 'FAQ deleted successfully']);
            }
            return response()->json(['status' => 'error', 'message' => 'FAQ not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong.'], 500);
        }
    }
}
