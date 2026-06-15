<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Password Reset Routes
Route::get('reset-password/success', 'App\Http\Controllers\Auth\PasswordResetController@success')->name('password.reset.success');
Route::get('reset-password/{token}', 'App\Http\Controllers\Auth\PasswordResetController@showResetForm')->name('password.reset');
Route::post('reset-password', 'App\Http\Controllers\Auth\PasswordResetController@reset')->name('password.update');

Route::get('/admin', 'App\Http\Controllers\admin\AuthController@login')->name('admin.login');
Route::post('admin/check_login', 'App\Http\Controllers\admin\AuthController@check_login')->name('admin.check_login');

Route::
        namespace('App\Http\Controllers\admin')->middleware(['check.session'])->prefix('admin')->name('admin.')->group(function () {
            Route::post('set_timezone', function (\Illuminate\Http\Request $request) {
                if ($request->has('timezone')) {
                    set_user_timezone($request->input('timezone'));
                    return response()->json(['status' => 'success']);
                }
                return response()->json(['status' => 'error'], 400);
            })->name('set_timezone');

            Route::get('settings', 'SettingsController@settings')->name('settings');
            Route::post('setting_store', 'SettingsController@setting_store')->name('setting_store');
            Route::get('dashboard', 'DashboardController@dashboard')->name('dashboard')->middleware('permission:dashboard');
            Route::get('dashboard/revenue-data', 'DashboardController@getRevenueData')->name('dashboard.revenue_data');
            Route::get('dashboard/offer-performance', 'DashboardController@getOfferPerformanceData')->name('dashboard.offer_performance_data');
            Route::get('dashboard/vendor-performance-data', 'DashboardController@getVendorPerformanceChartData')->name('dashboard.vendor_performance_data');
            Route::get('dashboard/popular-offers-category-data', 'DashboardController@getPopularOffersByCategoryData')->name('dashboard.popular_offers_category_data');
            Route::get('logout', 'AuthController@logout')->name('logout');

            Route::get('logs', 'DashboardController@login_track')->name('logs')->middleware('permission:customers');
            Route::get('logs/list', 'DashboardController@login_track_list')->name('logs.list')->middleware('permission:customers');

            Route::get("roles", "RolesController@index")->name("roles")->middleware('permission:roles');
            Route::get("roles/list", "RolesController@rolesList")->name("roles.list")->middleware('permission:roles');
            Route::get("roles/create", "RolesController@create")->name("roles.create")->middleware('permission:roles-create');
            Route::get("roles/edit/{id}", "RolesController@create")->name("roles.edit")->middleware('permission:roles-edit');
            Route::post("roles", "RolesController@store")->name("roles.store")->middleware('permission:roles-save');
            Route::delete("roles/delete/{id}", "RolesController@destroy")->name("roles.destroy")->middleware('permission:roles-delete');

            Route::get("users", "UsersController@index")->name("users")->middleware('permission:users');
            Route::get("users/create", "UsersController@create")->name("users.create")->middleware('permission:users-create');
            Route::get("users/edit/{id}", "UsersController@create")->name("users.edit")->middleware('permission:users-edit');
            Route::get("users/list", "UsersController@list")->name("users.list")->middleware('permission:users');
            Route::post("users", "UsersController@store")->name("users.store")->middleware('permission:users-save');
            Route::delete("users/delete/{id}", "UsersController@destroy")->name("users.destroy")->middleware('permission:users-delete');

            Route::get("customers", "CustomerController@index")->name("customers");
            Route::get("customers_report", "CustomerController@customers_report")->name("customers_report");
            Route::get('customers/export',"CustomerController@export")->name('customers.export');
            Route::get("customers/list", "CustomerController@list")->name("customers.list");
             Route::get("customers/create", "CustomerController@create")->name("customers.create")->middleware('permission:users-create');
            Route::get("customers/edit/{id}", "CustomerController@create")->name("customers.edit")->middleware('permission:users-edit');
            Route::get("customers/show/{id}", "CustomerController@show")->name("customers.show");
            Route::post("customers", "CustomerController@store")->name("customers.store")->middleware('permission:users-save');
            Route::post('customers/import', "CustomerController@importUsers" )->name('customers.import');

            // CMS Pages Routes
            Route::get('cms_pages', 'CmsPageController@index')->name('cms_pages');
            Route::get('cms_pages/list', 'CmsPageController@list')->name('cms_pages.list');
            Route::get('cms_pages/create', 'CmsPageController@create')->name('cms_pages.create');
            Route::get('cms_pages/edit/{id}', 'CmsPageController@create')->name('cms_pages.edit');
            Route::post('cms_pages', 'CmsPageController@store')->name('cms_pages.store');
            Route::delete('cms_pages/delete/{id}', 'CmsPageController@destroy')->name('cms_pages.destroy');

            // FAQ Routes
            Route::get('faqs', 'FaqController@index')->name('faqs');
            Route::get('faqs/list', 'FaqController@list')->name('faqs.list');
            Route::get('faqs/create', 'FaqController@create')->name('faqs.create');
            Route::get('faqs/edit/{id}', 'FaqController@create')->name('faqs.edit');
            Route::post('faqs', 'FaqController@store')->name('faqs.store');
            Route::delete('faqs/delete/{id}', 'FaqController@destroy')->name('faqs.destroy');

            // Exercise Courses Static Routes
            Route::get('exercise_courses', 'ExerciseCourseController@index')->name('exercise_courses');
            Route::get('exercise_courses/show/{id}', 'ExerciseCourseController@show')->name('exercise_courses.show');

            // Category Routes
            Route::get('categories', 'CategoryController@index')->name('categories');
            Route::get('categories/list', 'CategoryController@list')->name('categories.list');
            Route::get('categories/create', 'CategoryController@create')->name('categories.create');
            Route::get('categories/edit/{id}', 'CategoryController@create')->name('categories.edit');
            Route::post('categories', 'CategoryController@store')->name('categories.store');
            Route::delete('categories/delete/{id}', 'CategoryController@destroy')->name('categories.destroy');

            // Membership Plan Routes
            Route::get('membership_plans', 'MembershipPlanController@index')->name('membership_plans');
            Route::get('membership_plans/list', 'MembershipPlanController@list')->name('membership_plans.list');
            Route::get('membership_plans/create', 'MembershipPlanController@create')->name('membership_plans.create');
            Route::get('membership_plans/edit/{id}', 'MembershipPlanController@create')->name('membership_plans.edit');
            Route::post('membership_plans', 'MembershipPlanController@store')->name('membership_plans.store');
            Route::delete('membership_plans/delete/{id}', 'MembershipPlanController@destroy')->name('membership_plans.destroy');
            
            // Business Type Routes
            Route::get('business_types', 'BusinessTypeController@index')->name('business_types');
            Route::get('business_types/list', 'BusinessTypeController@list')->name('business_types.list');
            Route::get('business_types/create', 'BusinessTypeController@create')->name('business_types.create');
            Route::get('business_types/edit/{id}', 'BusinessTypeController@create')->name('business_types.edit');
            Route::post('business_types', 'BusinessTypeController@store')->name('business_types.store');
            Route::delete('business_types/delete/{id}', 'BusinessTypeController@destroy')->name('business_types.destroy');

            // Food Hygiene Rating Routes
            Route::get('food_hygiene_ratings', 'FoodHygieneRatingController@index')->name('food_hygiene_ratings');
            Route::get('food_hygiene_ratings/list', 'FoodHygieneRatingController@list')->name('food_hygiene_ratings.list');
            Route::get('food_hygiene_ratings/create', 'FoodHygieneRatingController@create')->name('food_hygiene_ratings.create');
            Route::get('food_hygiene_ratings/edit/{id}', 'FoodHygieneRatingController@create')->name('food_hygiene_ratings.edit');
            Route::post('food_hygiene_ratings', 'FoodHygieneRatingController@store')->name('food_hygiene_ratings.store');
            Route::delete('food_hygiene_ratings/delete/{id}', 'FoodHygieneRatingController@destroy')->name('food_hygiene_ratings.destroy');

            // Onboarding Question Routes
            Route::get('onboarding_questions', 'OnboardingQuestionController@index')->name('onboarding_questions');
            Route::get('onboarding_questions/list', 'OnboardingQuestionController@list')->name('onboarding_questions.list');
            Route::get('onboarding_questions/create', 'OnboardingQuestionController@create')->name('onboarding_questions.create');
            Route::get('onboarding_questions/edit/{id}', 'OnboardingQuestionController@create')->name('onboarding_questions.edit');
            Route::post('onboarding_questions', 'OnboardingQuestionController@store')->name('onboarding_questions.store');
            Route::delete('onboarding_questions/delete/{id}', 'OnboardingQuestionController@destroy')->name('onboarding_questions.destroy');

            // Body Type Routes
            Route::get('body_types', 'BodyTypeController@index')->name('body_types');
            Route::get('body_types/list', 'BodyTypeController@list')->name('body_types.list');
            Route::get('body_types/create', 'BodyTypeController@create')->name('body_types.create');
            Route::get('body_types/edit/{id}', 'BodyTypeController@create')->name('body_types.edit');
            Route::post('body_types', 'BodyTypeController@store')->name('body_types.store');
            Route::delete('body_types/delete/{id}', 'BodyTypeController@destroy')->name('body_types.destroy');

            // Bothering Issue Routes
            Route::get('bothering_issues', 'BotheringIssueController@index')->name('bothering_issues');
            Route::get('bothering_issues/list', 'BotheringIssueController@list')->name('bothering_issues.list');
            Route::get('bothering_issues/create', 'BotheringIssueController@create')->name('bothering_issues.create');
            Route::get('bothering_issues/edit/{id}', 'BotheringIssueController@create')->name('bothering_issues.edit');
            Route::post('bothering_issues', 'BotheringIssueController@store')->name('bothering_issues.store');
            Route::delete('bothering_issues/delete/{id}', 'BotheringIssueController@destroy')->name('bothering_issues.destroy');

            // Main Goal Routes
            Route::get('main_goals', 'MainGoalController@index')->name('main_goals');
            Route::get('main_goals/list', 'MainGoalController@list')->name('main_goals.list');
            Route::get('main_goals/create', 'MainGoalController@create')->name('main_goals.create');
            Route::get('main_goals/edit/{id}', 'MainGoalController@create')->name('main_goals.edit');
            Route::post('main_goals', 'MainGoalController@store')->name('main_goals.store');
            Route::delete('main_goals/delete/{id}', 'MainGoalController@destroy')->name('main_goals.destroy');

            // Best Shape Routes
            Route::get('best_shapes', 'BestShapeController@index')->name('best_shapes');
            Route::get('best_shapes/list', 'BestShapeController@list')->name('best_shapes.list');
            Route::get('best_shapes/create', 'BestShapeController@create')->name('best_shapes.create');
            Route::get('best_shapes/edit/{id}', 'BestShapeController@create')->name('best_shapes.edit');
            Route::post('best_shapes', 'BestShapeController@store')->name('best_shapes.store');
            Route::delete('best_shapes/delete/{id}', 'BestShapeController@destroy')->name('best_shapes.destroy');

            // Weight Change Routes
            Route::get('weight_changes', 'WeightChangeController@index')->name('weight_changes');
            Route::get('weight_changes/list', 'WeightChangeController@list')->name('weight_changes.list');
            Route::get('weight_changes/create', 'WeightChangeController@create')->name('weight_changes.create');
            Route::get('weight_changes/edit/{id}', 'WeightChangeController@create')->name('weight_changes.edit');
            Route::post('weight_changes', 'WeightChangeController@store')->name('weight_changes.store');
            Route::delete('weight_changes/delete/{id}', 'WeightChangeController@destroy')->name('weight_changes.destroy');

            // Tai Chi Familiarity Routes
            Route::get('tai_chi_familiarities', 'TaiChiFamiliarityController@index')->name('tai_chi_familiarities');
            Route::get('tai_chi_familiarities/list', 'TaiChiFamiliarityController@list')->name('tai_chi_familiarities.list');
            Route::get('tai_chi_familiarities/create', 'TaiChiFamiliarityController@create')->name('tai_chi_familiarities.create');
            Route::get('tai_chi_familiarities/edit/{id}', 'TaiChiFamiliarityController@create')->name('tai_chi_familiarities.edit');
            Route::post('tai_chi_familiarities', 'TaiChiFamiliarityController@store')->name('tai_chi_familiarities.store');
            Route::delete('tai_chi_familiarities/delete/{id}', 'TaiChiFamiliarityController@destroy')->name('tai_chi_familiarities.destroy');

            // Workout Preference Routes
            Route::get('workout_preferences', 'WorkoutPreferenceController@index')->name('workout_preferences');
            Route::get('workout_preferences/list', 'WorkoutPreferenceController@list')->name('workout_preferences.list');
            Route::get('workout_preferences/create', 'WorkoutPreferenceController@create')->name('workout_preferences.create');
            Route::get('workout_preferences/edit/{id}', 'WorkoutPreferenceController@create')->name('workout_preferences.edit');
            Route::post('workout_preferences', 'WorkoutPreferenceController@store')->name('workout_preferences.store');
            Route::delete('workout_preferences/delete/{id}', 'WorkoutPreferenceController@destroy')->name('workout_preferences.destroy');

            // Training Frequency Routes
            Route::get('training_frequencies', 'TrainingFrequencyController@index')->name('training_frequencies');
            Route::get('training_frequencies/list', 'TrainingFrequencyController@list')->name('training_frequencies.list');
            Route::get('training_frequencies/create', 'TrainingFrequencyController@create')->name('training_frequencies.create');
            Route::get('training_frequencies/edit/{id}', 'TrainingFrequencyController@create')->name('training_frequencies.edit');
            Route::post('training_frequencies', 'TrainingFrequencyController@store')->name('training_frequencies.store');
            Route::delete('training_frequencies/delete/{id}', 'TrainingFrequencyController@destroy')->name('training_frequencies.destroy');

            // Workout Duration Routes
            Route::get('workout_durations', 'WorkoutDurationController@index')->name('workout_durations');
            Route::get('workout_durations/list', 'WorkoutDurationController@list')->name('workout_durations.list');
            Route::get('workout_durations/create', 'WorkoutDurationController@create')->name('workout_durations.create');
            Route::get('workout_durations/edit/{id}', 'WorkoutDurationController@create')->name('workout_durations.edit');
            Route::post('workout_durations', 'WorkoutDurationController@store')->name('workout_durations.store');
            Route::delete('workout_durations/delete/{id}', 'WorkoutDurationController@destroy')->name('workout_durations.destroy');

            // Water Intake Routes
            Route::get('water_intakes', 'WaterIntakeController@index')->name('water_intakes');
            Route::get('water_intakes/list', 'WaterIntakeController@list')->name('water_intakes.list');
            Route::get('water_intakes/create', 'WaterIntakeController@create')->name('water_intakes.create');
            Route::get('water_intakes/edit/{id}', 'WaterIntakeController@create')->name('water_intakes.edit');
            Route::post('water_intakes', 'WaterIntakeController@store')->name('water_intakes.store');
            Route::delete('water_intakes/delete/{id}', 'WaterIntakeController@destroy')->name('water_intakes.destroy');

            // Energy Level Routes
            Route::get('energy_levels', 'EnergyLevelController@index')->name('energy_levels');
            Route::get('energy_levels/list', 'EnergyLevelController@list')->name('energy_levels.list');
            Route::get('energy_levels/create', 'EnergyLevelController@create')->name('energy_levels.create');
            Route::get('energy_levels/edit/{id}', 'EnergyLevelController@create')->name('energy_levels.edit');
            Route::post('energy_levels', 'EnergyLevelController@store')->name('energy_levels.store');
            Route::delete('energy_levels/delete/{id}', 'EnergyLevelController@destroy')->name('energy_levels.destroy');

            // Sleep Hour Routes
            Route::get('sleep_hours', 'SleepHourController@index')->name('sleep_hours');
            Route::get('sleep_hours/list', 'SleepHourController@list')->name('sleep_hours.list');
            Route::get('sleep_hours/create', 'SleepHourController@create')->name('sleep_hours.create');
            Route::get('sleep_hours/edit/{id}', 'SleepHourController@create')->name('sleep_hours.edit');
            Route::post('sleep_hours', 'SleepHourController@store')->name('sleep_hours.store');
            Route::delete('sleep_hours/delete/{id}', 'SleepHourController@destroy')->name('sleep_hours.destroy');

            // Special Occasion Routes
            Route::get('special_occasions', 'SpecialOccasionController@index')->name('special_occasions');
            Route::get('special_occasions/list', 'SpecialOccasionController@list')->name('special_occasions.list');
            Route::get('special_occasions/create', 'SpecialOccasionController@create')->name('special_occasions.create');
            Route::get('special_occasions/edit/{id}', 'SpecialOccasionController@create')->name('special_occasions.edit');
            Route::post('special_occasions', 'SpecialOccasionController@store')->name('special_occasions.store');
            Route::delete('special_occasions/delete/{id}', 'SpecialOccasionController@destroy')->name('special_occasions.destroy');

            // Workout Routes
            Route::get('workouts', 'WorkoutController@index')->name('workouts.index');
            Route::get('workouts/list', 'WorkoutController@get_list')->name('workouts.list');
            Route::get('workouts/create', 'WorkoutController@create')->name('workouts.create');
            Route::get('workouts/edit/{id}', 'WorkoutController@create')->name('workouts.edit');
            Route::post('workouts', 'WorkoutController@store')->name('workouts.store');
            Route::delete('workouts/delete/{id}', 'WorkoutController@destroy')->name('workouts.destroy');


            // Vendor Routes
            Route::get('vendors', 'VendorController@index')->name('vendors');
            Route::get('vendors_report', 'VendorController@vendors_report')->name('vendors_report');
            Route::get('vendors/export', 'VendorController@export')->name('vendors.export');
            Route::get('vendors/list', 'VendorController@list')->name('vendors.list');
            Route::get('vendors/create', 'VendorController@create')->name('vendors.create');
            Route::get('vendors/edit/{id}', 'VendorController@create')->name('vendors.edit');
            Route::post('vendors', 'VendorController@store')->name('vendors.store');
            Route::delete('vendors/delete/{id}', 'VendorController@destroy')->name('vendors.destroy');
            Route::post('vendors/update-status', 'VendorController@updateStatus')->name('vendors.updateStatus');

            // Vendor Branch Routes
            Route::get('vendors/{vendor_detail_id}/branches', 'VendorBranchController@index')->name('vendors.branches');
            Route::get('vendors/{vendor_detail_id}/branches/list', 'VendorBranchController@list')->name('vendors.branches.list');
            Route::get('vendors/{vendor_detail_id}/branches/create', 'VendorBranchController@create')->name('vendors.branches.create');
            Route::get('vendors/{vendor_detail_id}/branches/edit/{id}', 'VendorBranchController@create')->name('vendors.branches.edit');
            Route::post('vendors/branches/store', 'VendorBranchController@store')->name('vendors.branches.store');
            Route::delete('vendors/branches/delete/{id}', 'VendorBranchController@destroy')->name('vendors.branches.destroy');

            // Voucher Routes
            Route::get('vouchers', 'VoucherController@index')->name('vouchers');
            Route::get('vouchers_report', 'VoucherController@vouchers_report')->name('vouchers_report');
            Route::get('vouchers/export', 'VoucherController@export')->name('vouchers.export');
            Route::get('vouchers/list', 'VoucherController@list')->name('vouchers.list');
            Route::get('vouchers/create', 'VoucherController@create')->name('vouchers.create');
            Route::get('vouchers/edit/{id}', 'VoucherController@create')->name('vouchers.edit');
            Route::post('vouchers', 'VoucherController@store')->name('vouchers.store');
            Route::delete('vouchers/delete/{id}', 'VoucherController@destroy')->name('vouchers.destroy');
            Route::get('vouchers/search-vendors', 'VoucherController@searchVendors')->name('vouchers.search_vendors');
            Route::get('vouchers/vendor-categories', 'VoucherController@getVendorCategories')->name('vouchers.vendor_categories');
            Route::get('vouchers/vendor-branches', 'VoucherController@getVendorBranches')->name('vouchers.vendor_branches');
            
            // Banner Routes
            Route::get('banners', 'BannerController@index')->name('banners');
            Route::get('banners/list', 'BannerController@list')->name('banners.list');
            Route::get('banners/create', 'BannerController@create')->name('banners.create');
            Route::get('banners/edit/{id}', 'BannerController@create')->name('banners.edit');
            Route::post('banners', 'BannerController@store')->name('banners.store');
            Route::delete('banners/delete/{id}', 'BannerController@destroy')->name('banners.destroy');

            // Public Notifications Routes
            Route::get('public_notifications', 'PublicNotificationController@index')->name('public_notifications');
            Route::get('public_notifications/list', 'PublicNotificationController@list')->name('public_notifications.list');
            Route::get('public_notifications/create', 'PublicNotificationController@create')->name('public_notifications.create');
            Route::post('public_notifications/store', 'PublicNotificationController@store')->name('public_notifications.store');
            Route::get('public_notifications/get-managers', 'PublicNotificationController@getManagers')->name('public_notifications.get_managers');
            Route::get('public_notifications/get-employees', 'PublicNotificationController@getEmployees')->name('public_notifications.get_employees');
            Route::get('public_notifications/get-staff', 'PublicNotificationController@getStaff')->name('public_notifications.get_staff');
            Route::post('public_notifications/send/{id}', 'PublicNotificationController@sendNotification')->name('public_notifications.send');
            Route::delete('public_notifications/delete/{id}', 'PublicNotificationController@destroy')->name('public_notifications.destroy');

            // Home Management Routes
            Route::get('home_sections', 'HomeSectionController@index')->name('home_sections');
            Route::get('home_sections/list', 'HomeSectionController@list')->name('home_sections.list');
            Route::get('home_sections/create', 'HomeSectionController@create')->name('home_sections.create');
            Route::get('home_sections/edit/{id}', 'HomeSectionController@create')->name('home_sections.edit');
            Route::post('home_sections', 'HomeSectionController@store')->name('home_sections.store');
            Route::delete('home_sections/delete/{id}', 'HomeSectionController@destroy')->name('home_sections.destroy');
            Route::get('home_sections/vouchers_by_type', 'HomeSectionController@getVouchersByType')->name('home_sections.vouchers_by_type');

            // Voucher Redemption Routes
            Route::get('redemptions', 'VoucherRedemptionController@index')->name('redemptions');
            Route::get('redemptions/list', 'VoucherRedemptionController@list')->name('redemptions.list');
            Route::get('redemptions/show/{id}', 'VoucherRedemptionController@show')->name('redemptions.show');

            // Settings Routes
            Route::get('settings', 'SettingsController@index')->name('settings');
            Route::post('settings', 'SettingsController@store')->name('settings.store');

            // Contact Us Routes
            Route::get('contact_us', 'ContactUsController@index')->name('contact_us');
            Route::get('contact_us/list', 'ContactUsController@list')->name('contact_us.list');
            Route::get('contact_us/show/{id}', 'ContactUsController@show')->name('contact_us.show');
            Route::post('contact_us/notes/{id}', 'ContactUsController@updateNotes')->name('contact_us.update_notes');
            Route::delete('contact_us/delete/{id}', 'ContactUsController@destroy')->name('contact_us.destroy');
        });
Route::get('/clear-cache', function () {
    $exitCode = Artisan::call('optimize:clear');
    // return what you want
});

Route::prefix('vendor')->name('vendor.')->group(function () {
    require_once base_path('routes/vendor.php');
});