<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OnboardingQuestion;
use App\Models\OnboardingOption;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OnboardingQuestionController extends Controller
{
    public function index()
    {
        $page_heading = "Onboarding Questions";
        return view('admin.onboarding_questions.list', compact('page_heading'));
    }

    public function create($id = null)
    {
        $page_heading = "Create Onboarding Question";
        $question_text = '';
        $question_type = 'single';
        $sort_order = 0;
        $status = 1;
        $description = '';
        $image = '';
        $options = [];

        if (!empty($id)) {
            $page_heading = "Edit Onboarding Question";
            $question = OnboardingQuestion::with('options')->find($id);
            if ($question) {
                $question_text = $question->question_text;
                $question_type = $question->question_type;
                $sort_order = $question->sort_order;
                $status = $question->status;
                $description = $question->description;
                $image = $question->image ? url(config('global.question_image_upload_dir') . '/' . $question->image) : '';
                $options = $question->options;
            }
        }

        return view('admin.onboarding_questions.form', compact('page_heading', 'id', 'question_text', 'question_type', 'sort_order', 'status', 'description', 'image', 'options'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        $rules = [
            'question_text' => 'required|max:255',
            'question_type' => 'required|in:single,multiple,info',
            'sort_order' => 'required|integer',
            'status' => 'required|in:0,1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
            'options.*.option_text' => 'required_unless:question_type,info|max:255',
            'options.*.sort_order' => 'required_unless:question_type,info|integer',
            'options.*.icon_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors(), 'message' => 'Please fix the form errors.'], 422);
        }

        DB::beginTransaction();
        try {
            if (!empty($id)) {
                $question = OnboardingQuestion::find($id);
            } else {
                $question = new OnboardingQuestion();
            }

            $question->question_text = $request->question_text;
            $question->question_type = $request->question_type;
            $question->sort_order = $request->sort_order;
            $question->status = $request->status;
            $question->description = $request->description;

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                $file->storeAs('public/onboarding_questions', $file_name);
                $question->image = $file_name;
            }

            $question->save();

            // Handle options
            $existingOptionIds = $question->options()->pluck('id')->toArray();
            $submittedOptionIds = [];

            if ($request->has('options') && $request->question_type != 'info') {
                foreach ($request->options as $index => $opt) {
                    if (isset($opt['id']) && in_array($opt['id'], $existingOptionIds)) {
                        $option = OnboardingOption::find($opt['id']);
                        $submittedOptionIds[] = $opt['id'];
                    } else {
                        $option = new OnboardingOption();
                        $option->question_id = $question->id;
                    }
                    $option->option_text = $opt['option_text'];
                    $option->sort_order = $opt['sort_order'];

                    if (isset($opt['icon_image']) && $opt['icon_image']->isValid()) {
                        $file = $opt['icon_image'];
                        $file_name = time() . uniqid() . "." . $file->getClientOriginalExtension();
                        $file->storeAs('public/onboarding_options', $file_name);
                        $option->icon_image = $file_name;
                    }

                    $option->save();
                }
            }

            // delete removed options
            $optionsToDelete = array_diff($existingOptionIds, $submittedOptionIds);
            if (!empty($optionsToDelete)) {
                OnboardingOption::whereIn('id', $optionsToDelete)->delete();
            }

            DB::commit();

            $message = !empty($id) ? 'Question updated successfully.' : 'Question created successfully.';
            return response()->json(['status' => 'success', 'message' => $message], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }

    public function list(Request $request)
    {
        $query = OnboardingQuestion::query();

        if ($request->has('search') && $request->search['value']) {
            $search = $request->search['value'];
            $query->where(function ($q) use ($search) {
                $q->where('question_text', 'ILIKE', "%{$search}%");
            });
        }

        return datatables()
            ->of($query)
            ->addIndexColumn()
            ->addColumn('question_info', function ($row) {
                return '<div><strong>' . htmlspecialchars($row->question_text) . '</strong><br><small class="text-muted">Type: ' . ucfirst($row->question_type) . '</small></div>';
            })
            ->addColumn('status', function ($row) {
                return $row->status == 1
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            })
            ->addColumn('sort_order', function ($row) {
                return $row->sort_order;
            })
            ->addColumn('timestamps', function ($row) {
                $ca = web_date_in_timezone($row->created_at, 'd M Y');
                $ct = web_date_in_timezone($row->created_at, 'H:i');
                return "<div class='d-flex flex-column gap-1'>
                    <div class='d-flex align-items-center gap-2'>
                        <i class='ri-add-circle-line text-success'></i>
                        <span class='text-muted' style='font-size: 11px;'>Created:</span>
                        <span class='fw-medium' style='font-size: 12px;'>{$ca}</span>
                        <span class='badge bg-success-subtle text-success' style='font-size: 10px;'>{$ct}</span>
                    </div>
                </div>";
            })
            ->addColumn('action', function ($row) {
                $edit = "<li class='list-inline-item'><a href='" . route('admin.onboarding_questions.edit', $row->id) . "' class='text-primary d-inline-block'><i class='ri-pencil-fill fs-16'></i></a></li>";
                $delete = "<li class='list-inline-item'><a class='text-danger d-inline-block remove-item-btn' data-bs-toggle='modal' href='" . route('admin.onboarding_questions.destroy', $row->id) . "' data-id='" . $row->id . "'><i class='ri-delete-bin-5-fill fs-16'></i></a></li>";
                return "<ul class='list-inline hstack gap-2 mb-0'>{$edit}{$delete}</ul>";
            })
            ->rawColumns(['question_info', 'status', 'timestamps', 'action'])
            ->toJson();
    }

    public function destroy($id)
    {
        try {
            $question = OnboardingQuestion::findOrFail($id);
            $question->delete();
            return response()->json(['status' => 'success', 'message' => 'Question deleted successfully.'], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['status' => 'error', 'message' => 'Question not found'], 404);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Something went wrong. Please try later.'], 500);
        }
    }
}
