<?php

namespace App\Http\Controllers\api\v2;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BodyType;
use App\Models\BotheringIssue;
use App\Models\MainGoal;
use App\Models\BestShape;
use App\Models\WeightChange;
use App\Models\TaiChiFamiliarity;
use App\Models\WorkoutPreference;
use App\Models\TrainingFrequency;
use App\Models\WorkoutDuration;
use App\Models\WaterIntake;
use App\Models\EnergyLevel;
use App\Models\SleepHour;
use App\Models\SpecialOccasion;
class MasterDataController extends Controller
{
    public function getBodyTypes(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10);
            $searchText = $request->input('search_text', '');
            $gender = $request->input('gender', '');

            $query = BodyType::where('status', 1);

            if (!empty($searchText)) {
                $query->where('title', 'ilike', '%' . $searchText . '%');
            }

            if (!empty($gender)) {
                $query->where('gender', $gender);
            }

            $bodyTypes = $query->orderBy('sort_order', 'asc')
                ->paginate($perPage, ['id', 'title', 'image', 'status', 'sort_order', 'gender']);

            $status = "1";
            $message = "Body types fetched successfully.";
            $o_data['body_types'] = convert_all_elements_to_string($bodyTypes->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $bodyTypes->currentPage(),
                'last_page' => (string) $bodyTypes->lastPage(),
                'per_page' => (string) $bodyTypes->perPage(),
                'total' => (string) $bodyTypes->total(),
                'from' => (string) $bodyTypes->firstItem(),
                'to' => (string) $bodyTypes->lastItem(),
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

    public function getBotheringIssues(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10);
            $searchText = $request->input('search_text', '');

            $query = BotheringIssue::where('status', 1);

            if (!empty($searchText)) {
                $query->where('title', 'ilike', '%' . $searchText . '%');
            }

            $botheringIssues = $query->orderBy('sort_order', 'asc')
                ->paginate($perPage, ['id', 'title', 'status', 'sort_order']);

            $status = "1";
            $message = "Bothering issues fetched successfully.";
            $o_data['bothering_issues'] = convert_all_elements_to_string($botheringIssues->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $botheringIssues->currentPage(),
                'last_page' => (string) $botheringIssues->lastPage(),
                'per_page' => (string) $botheringIssues->perPage(),
                'total' => (string) $botheringIssues->total(),
                'from' => (string) $botheringIssues->firstItem(),
                'to' => (string) $botheringIssues->lastItem(),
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

    public function getMainGoals(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10);
            $searchText = $request->input('search_text', '');

            $query = MainGoal::where('status', 1);

            if (!empty($searchText)) {
                $query->where('title', 'ilike', '%' . $searchText . '%');
            }

            $mainGoals = $query->orderBy('sort_order', 'asc')
                ->paginate($perPage, ['id', 'title', 'status', 'sort_order']);

            $status = "1";
            $message = "Main goals fetched successfully.";
            $o_data['main_goals'] = convert_all_elements_to_string($mainGoals->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $mainGoals->currentPage(),
                'last_page' => (string) $mainGoals->lastPage(),
                'per_page' => (string) $mainGoals->perPage(),
                'total' => (string) $mainGoals->total(),
                'from' => (string) $mainGoals->firstItem(),
                'to' => (string) $mainGoals->lastItem(),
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

    public function getBestShapes(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10);
            $searchText = $request->input('search_text', '');

            $query = BestShape::where('status', 1);

            if (!empty($searchText)) {
                $query->where('title', 'ilike', '%' . $searchText . '%');
            }

            $bestShapes = $query->orderBy('sort_order', 'asc')
                ->paginate($perPage, ['id', 'title', 'status', 'sort_order']);

            $status = "1";
            $message = "Best shapes fetched successfully.";
            $o_data['best_shapes'] = convert_all_elements_to_string($bestShapes->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $bestShapes->currentPage(),
                'last_page' => (string) $bestShapes->lastPage(),
                'per_page' => (string) $bestShapes->perPage(),
                'total' => (string) $bestShapes->total(),
                'from' => (string) $bestShapes->firstItem(),
                'to' => (string) $bestShapes->lastItem(),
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

    public function getWeightChanges(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10);
            $searchText = $request->input('search_text', '');

            $query = WeightChange::where('status', 1);

            if (!empty($searchText)) {
                $query->where('title', 'ilike', '%' . $searchText . '%');
            }

            $weightChanges = $query->orderBy('sort_order', 'asc')
                ->paginate($perPage, ['id', 'title', 'status', 'sort_order']);

            $status = "1";
            $message = "Weight changes fetched successfully.";
            $o_data['weight_changes'] = convert_all_elements_to_string($weightChanges->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $weightChanges->currentPage(),
                'last_page' => (string) $weightChanges->lastPage(),
                'per_page' => (string) $weightChanges->perPage(),
                'total' => (string) $weightChanges->total(),
                'from' => (string) $weightChanges->firstItem(),
                'to' => (string) $weightChanges->lastItem(),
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

    public function getTaiChiFamiliarities(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10);
            $searchText = $request->input('search_text', '');

            $query = TaiChiFamiliarity::where('status', 1);

            if (!empty($searchText)) {
                $query->where('title', 'ilike', '%' . $searchText . '%');
            }

            $taiChiFamiliarities = $query->orderBy('sort_order', 'asc')
                ->paginate($perPage, ['id', 'title', 'status', 'sort_order']);

            $status = "1";
            $message = "Tai Chi familiarities fetched successfully.";
            $o_data['tai_chi_familiarities'] = convert_all_elements_to_string($taiChiFamiliarities->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $taiChiFamiliarities->currentPage(),
                'last_page' => (string) $taiChiFamiliarities->lastPage(),
                'per_page' => (string) $taiChiFamiliarities->perPage(),
                'total' => (string) $taiChiFamiliarities->total(),
                'from' => (string) $taiChiFamiliarities->firstItem(),
                'to' => (string) $taiChiFamiliarities->lastItem(),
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

    public function getWorkoutPreferences(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10);
            $searchText = $request->input('search_text', '');

            $query = WorkoutPreference::where('status', 1);

            if (!empty($searchText)) {
                $query->where('title', 'ilike', '%' . $searchText . '%');
            }

            $workoutPreferences = $query->orderBy('sort_order', 'asc')
                ->paginate($perPage, ['id', 'title', 'status', 'sort_order']);

            $status = "1";
            $message = "Workout preferences fetched successfully.";
            $o_data['workout_preferences'] = convert_all_elements_to_string($workoutPreferences->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $workoutPreferences->currentPage(),
                'last_page' => (string) $workoutPreferences->lastPage(),
                'per_page' => (string) $workoutPreferences->perPage(),
                'total' => (string) $workoutPreferences->total(),
                'from' => (string) $workoutPreferences->firstItem(),
                'to' => (string) $workoutPreferences->lastItem(),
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

    public function getTrainingFrequencies(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10);
            $searchText = $request->input('search_text', '');

            $query = TrainingFrequency::where('status', 1);

            if (!empty($searchText)) {
                $query->where('title', 'ilike', '%' . $searchText . '%');
            }

            $trainingFrequencies = $query->orderBy('sort_order', 'asc')
                ->paginate($perPage, ['id', 'title', 'status', 'sort_order']);

            $status = "1";
            $message = "Training frequencies fetched successfully.";
            $o_data['training_frequencies'] = convert_all_elements_to_string($trainingFrequencies->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $trainingFrequencies->currentPage(),
                'last_page' => (string) $trainingFrequencies->lastPage(),
                'per_page' => (string) $trainingFrequencies->perPage(),
                'total' => (string) $trainingFrequencies->total(),
                'from' => (string) $trainingFrequencies->firstItem(),
                'to' => (string) $trainingFrequencies->lastItem(),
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

    public function getWorkoutDurations(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10);
            $searchText = $request->input('search_text', '');

            $query = WorkoutDuration::where('status', 1);

            if (!empty($searchText)) {
                $query->where('title', 'ilike', '%' . $searchText . '%');
            }

            $workoutDurations = $query->orderBy('sort_order', 'asc')
                ->paginate($perPage, ['id', 'title', 'status', 'sort_order']);

            $status = "1";
            $message = "Workout durations fetched successfully.";
            $o_data['workout_durations'] = convert_all_elements_to_string($workoutDurations->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $workoutDurations->currentPage(),
                'last_page' => (string) $workoutDurations->lastPage(),
                'per_page' => (string) $workoutDurations->perPage(),
                'total' => (string) $workoutDurations->total(),
                'from' => (string) $workoutDurations->firstItem(),
                'to' => (string) $workoutDurations->lastItem(),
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

    public function getWaterIntakes(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10);
            $searchText = $request->input('search_text', '');

            $query = WaterIntake::where('status', 1);

            if (!empty($searchText)) {
                $query->where('title', 'ilike', '%' . $searchText . '%');
            }

            $waterIntakes = $query->orderBy('sort_order', 'asc')
                ->paginate($perPage, ['id', 'title', 'status', 'sort_order']);

            $status = "1";
            $message = "Water intakes fetched successfully.";
            $o_data['water_intakes'] = convert_all_elements_to_string($waterIntakes->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $waterIntakes->currentPage(),
                'last_page' => (string) $waterIntakes->lastPage(),
                'per_page' => (string) $waterIntakes->perPage(),
                'total' => (string) $waterIntakes->total(),
                'from' => (string) $waterIntakes->firstItem(),
                'to' => (string) $waterIntakes->lastItem(),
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

    public function getEnergyLevels(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10);
            $searchText = $request->input('search_text', '');

            $query = EnergyLevel::where('status', 1);

            if (!empty($searchText)) {
                $query->where('title', 'ilike', '%' . $searchText . '%');
            }

            $energyLevels = $query->orderBy('sort_order', 'asc')
                ->paginate($perPage, ['id', 'title', 'status', 'sort_order']);

            $status = "1";
            $message = "Energy levels fetched successfully.";
            $o_data['energy_levels'] = convert_all_elements_to_string($energyLevels->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $energyLevels->currentPage(),
                'last_page' => (string) $energyLevels->lastPage(),
                'per_page' => (string) $energyLevels->perPage(),
                'total' => (string) $energyLevels->total(),
                'from' => (string) $energyLevels->firstItem(),
                'to' => (string) $energyLevels->lastItem(),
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

    public function getSleepHours(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10);
            $searchText = $request->input('search_text', '');

            $query = SleepHour::where('status', 1);

            if (!empty($searchText)) {
                $query->where('title', 'ilike', '%' . $searchText . '%');
            }

            $sleepHours = $query->orderBy('sort_order', 'asc')
                ->paginate($perPage, ['id', 'title', 'status', 'sort_order']);

            $status = "1";
            $message = "Sleep hours fetched successfully.";
            $o_data['sleep_hours'] = convert_all_elements_to_string($sleepHours->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $sleepHours->currentPage(),
                'last_page' => (string) $sleepHours->lastPage(),
                'per_page' => (string) $sleepHours->perPage(),
                'total' => (string) $sleepHours->total(),
                'from' => (string) $sleepHours->firstItem(),
                'to' => (string) $sleepHours->lastItem(),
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

    public function getSpecialOccasions(Request $request)
    {
        $status = "0";
        $message = "";
        $o_data = [];
        $errors = [];

        try {
            $perPage = $request->input('per_page', 10);
            $searchText = $request->input('search_text', '');

            $query = SpecialOccasion::where('status', 1);

            if (!empty($searchText)) {
                $query->where('title', 'ilike', '%' . $searchText . '%');
            }

            $specialOccasions = $query->orderBy('sort_order', 'asc')
                ->paginate($perPage, ['id', 'title', 'status', 'sort_order']);

            $status = "1";
            $message = "Special occasions fetched successfully.";
            $o_data['special_occasions'] = convert_all_elements_to_string($specialOccasions->items(), true);
            $o_data['pagination'] = [
                'current_page' => (string) $specialOccasions->currentPage(),
                'last_page' => (string) $specialOccasions->lastPage(),
                'per_page' => (string) $specialOccasions->perPage(),
                'total' => (string) $specialOccasions->total(),
                'from' => (string) $specialOccasions->firstItem(),
                'to' => (string) $specialOccasions->lastItem(),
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
