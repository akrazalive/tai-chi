<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Password Reset Routes
Route::get('reset-password/success', 'App\Http\Controllers\Auth\PasswordResetController@success')->name('password.reset.success');
Route::get('reset-password/{token}', 'App\Http\Controllers\Auth\PasswordResetController@showResetForm')->name('password.reset');
Route::post('reset-password', 'App\Http\Controllers\Auth\PasswordResetController@reset')->name('password.update');

Route::get('/', 'App\Http\Controllers\vendor\AuthController@login')->name('login');
Route::post('vendor/check_login', 'App\Http\Controllers\vendor\AuthController@check_login')->name('check_login');
          Route::post('set_timezone', function (\Illuminate\Http\Request $request) {
                if ($request->has('timezone')) {
                    set_user_timezone($request->input('timezone'));
                    return response()->json(['status' => 'success']);
                }
                return response()->json(['status' => 'error'], 400);
            })->name('set_timezone');
  Route::middleware('vendor.auth')->group(function () {
            Route::get('settings', 'App\Http\Controllers\vendor\SettingsController@settings')->name('settings');
            Route::post('setting_store', 'App\Http\Controllers\vendor\SettingsController@setting_store')->name('setting_store');
            Route::get('dashboard', 'App\Http\Controllers\vendor\DashboardController@dashboard')->name('dashboard');
            Route::get('dashboard/earnings-performance-data', 'App\Http\Controllers\vendor\DashboardController@getEarningsPerformanceData')->name('dashboard.earnings_performance_data');
            Route::get('logout', 'App\Http\Controllers\vendor\AuthController@logout')->name('logout');

            Route::get('logs', 'App\Http\Controllers\vendor\DashboardController@login_track')->name('logs')->middleware('permission:customers');
            Route::get('logs/list', 'App\Http\Controllers\vendor\DashboardController@login_track_list')->name('logs.list')->middleware('permission:customers');

            Route::get("roles", "App\Http\Controllers\vendor\RolesController@index")->name("roles")->middleware('permission:roles');
            Route::get("roles/list", "App\Http\Controllers\vendor\RolesController@rolesList")->name("roles.list")->middleware('permission:roles');
            Route::get("roles/create", "App\Http\Controllers\vendor\RolesController@create")->name("roles.create")->middleware('permission:roles-create');
            Route::get("roles/edit/{id}", "App\Http\Controllers\vendor\RolesController@create")->name("roles.edit")->middleware('permission:roles-edit');
            Route::post("roles", "App\Http\Controllers\vendor\RolesController@store")->name("roles.store")->middleware('permission:roles-save');
            Route::delete("roles/delete/{id}", "App\Http\Controllers\vendor\RolesController@destroy")->name("roles.destroy")->middleware('permission:roles-delete');

            Route::get("users", "App\Http\Controllers\vendor\UsersController@index")->name("users")->middleware('permission:users');
            Route::get("users/create", "App\Http\Controllers\vendor\UsersController@create")->name("users.create")->middleware('permission:users-create');
            Route::get("users/edit/{id}", "App\Http\Controllers\vendor\UsersController@create")->name("users.edit")->middleware('permission:users-edit');
            Route::get("users/list", "App\Http\Controllers\vendor\UsersController@list")->name("users.list")->middleware('permission:users');
            Route::post("users", "App\Http\Controllers\vendor\UsersController@store")->name("users.store")->middleware('permission:users-save');
            Route::delete("users/delete/{id}", "App\Http\Controllers\vendor\UsersController@destroy")->name("users.destroy")->middleware('permission:users-delete');

            Route::get("customers", "App\Http\Controllers\vendor\CustomerController@index")->name("customers");
            Route::get("customers/list", "App\Http\Controllers\vendor\CustomerController@list")->name("customers.list");
             Route::get("customers/create", "App\Http\Controllers\vendor\CustomerController@create")->name("customers.create")->middleware('permission:users-create');
            Route::get("customers/edit/{id}", "App\Http\Controllers\vendor\CustomerController@create")->name("customers.edit")->middleware('permission:users-edit');
            Route::post("customers", "App\Http\Controllers\vendor\CustomerController@store")->name("customers.store")->middleware('permission:users-save');
            Route::post('customers/import', "App\Http\Controllers\vendor\CustomerController@importUsers" )->name('customers.import');

            // CMS Pages Routes
            Route::get('cms_pages', 'App\Http\Controllers\vendor\CmsPageController@index')->name('cms_pages');
            Route::get('cms_pages/list', 'App\Http\Controllers\vendor\CmsPageController@list')->name('cms_pages.list');
            Route::get('cms_pages/create', 'App\Http\Controllers\vendor\CmsPageController@create')->name('cms_pages.create');
            Route::get('cms_pages/edit/{id}', 'App\Http\Controllers\vendor\CmsPageController@create')->name('cms_pages.edit');
            Route::post('cms_pages', 'App\Http\Controllers\vendor\CmsPageController@store')->name('cms_pages.store');
            Route::delete('cms_pages/delete/{id}', 'App\Http\Controllers\vendor\CmsPageController@destroy')->name('cms_pages.destroy');

            // FAQ Routes
            Route::get('faqs', 'App\Http\Controllers\vendor\FaqController@index')->name('faqs');
            Route::get('faqs/list', 'App\Http\Controllers\vendor\FaqController@list')->name('faqs.list');
            Route::get('faqs/create', 'App\Http\Controllers\vendor\FaqController@create')->name('faqs.create');
            Route::get('faqs/edit/{id}', 'App\Http\Controllers\vendor\FaqController@create')->name('faqs.edit');
            Route::post('faqs', 'App\Http\Controllers\vendor\FaqController@store')->name('faqs.store');
            Route::delete('faqs/delete/{id}', 'App\Http\Controllers\vendor\FaqController@destroy')->name('faqs.destroy');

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


            // Vendor Routes
            Route::get('vendors', 'App\Http\Controllers\vendor\VendorController@index')->name('vendors');
            Route::get('vendors/list', 'App\Http\Controllers\vendor\VendorController@list')->name('vendors.list');
            Route::get('vendors/create', 'App\Http\Controllers\vendor\VendorController@create')->name('vendors.create');
            Route::get('vendors/edit', 'App\Http\Controllers\vendor\VendorController@create')->name('vendors.edit');
            Route::post('vendors', 'App\Http\Controllers\vendor\VendorController@store')->name('vendors.store');
            Route::delete('vendors/delete/{id}', 'App\Http\Controllers\vendor\VendorController@destroy')->name('vendors.destroy');
            Route::post('vendors/update-status', 'App\Http\Controllers\vendor\VendorController@updateStatus')->name('vendors.updateStatus');

            // Vendor Branch Routes
            Route::get('branches', 'App\Http\Controllers\vendor\VendorBranchController@index')->name('vendors.branches');
            Route::get('branches/list', 'App\Http\Controllers\vendor\VendorBranchController@list')->name('vendors.branches.list');
            Route::get('branches/create', 'App\Http\Controllers\vendor\VendorBranchController@create')->name('vendors.branches.create');
            Route::get('branches/edit/{id}', 'App\Http\Controllers\vendor\VendorBranchController@create')->name('vendors.branches.edit');
            Route::post('branches/store', 'App\Http\Controllers\vendor\VendorBranchController@store')->name('vendors.branches.store');
            Route::delete('vbranches/delete/{id}', 'App\Http\Controllers\vendor\VendorBranchController@destroy')->name('vendors.branches.destroy');

            // Voucher Routes
            Route::get('vouchers', 'App\Http\Controllers\vendor\VoucherController@index')->name('vouchers');
            Route::get('vouchers/list', 'App\Http\Controllers\vendor\VoucherController@list')->name('vouchers.list');
            Route::get('vouchers/create', 'App\Http\Controllers\vendor\VoucherController@create')->name('vouchers.create');
            Route::get('vouchers/edit/{id}', 'App\Http\Controllers\vendor\VoucherController@create')->name('vouchers.edit');
            Route::post('vouchers', 'App\Http\Controllers\vendor\VoucherController@store')->name('vouchers.store');
            Route::delete('vouchers/delete/{id}', 'App\Http\Controllers\vendor\VoucherController@destroy')->name('vouchers.destroy');
            Route::get('vouchers/search-vendors', 'App\Http\Controllers\vendor\VoucherController@searchVendors')->name('vouchers.search_vendors');
            Route::get('vouchers/vendor-categories', 'App\Http\Controllers\vendor\VoucherController@getVendorCategories')->name('vouchers.vendor_categories');
            Route::get('vouchers/vendor-branches', 'App\Http\Controllers\vendor\VoucherController@getVendorBranches')->name('vouchers.vendor_branches');
            
            // Banner Routes
            Route::get('banners', 'BannerController@index')->name('banners');
            Route::get('banners/list', 'BannerController@list')->name('banners.list');
            Route::get('banners/create', 'BannerController@create')->name('banners.create');
            Route::get('banners/edit/{id}', 'BannerController@create')->name('banners.edit');
            Route::post('banners', 'BannerController@store')->name('banners.store');
            Route::delete('banners/delete/{id}', 'BannerController@destroy')->name('banners.destroy');

            // Home Management Routes
            Route::get('home_sections', 'HomeSectionController@index')->name('home_sections');
            Route::get('home_sections/list', 'HomeSectionController@list')->name('home_sections.list');
            Route::get('home_sections/create', 'HomeSectionController@create')->name('home_sections.create');
            Route::get('home_sections/edit/{id}', 'HomeSectionController@create')->name('home_sections.edit');
            Route::post('home_sections', 'HomeSectionController@store')->name('home_sections.store');
            Route::delete('home_sections/delete/{id}', 'HomeSectionController@destroy')->name('home_sections.destroy');
            Route::get('home_sections/vouchers_by_type', 'HomeSectionController@getVouchersByType')->name('home_sections.vouchers_by_type');

            // Voucher Redemption Routes
            Route::get('redemptions', 'App\Http\Controllers\vendor\VoucherRedemptionController@index')->name('redemptions');
            Route::get('redemptions/list', 'App\Http\Controllers\vendor\VoucherRedemptionController@list')->name('redemptions.list');
            Route::get('redemptions/show/{id}', 'App\Http\Controllers\vendor\VoucherRedemptionController@show')->name('redemptions.show');

            // Settings Routes
            Route::get('settings', 'SettingsController@index')->name('settings');
            Route::post('settings', 'SettingsController@store')->name('settings.store');

            // Contact Us Routes
            Route::get('contact_us', 'ContactUsController@index')->name('contact_us');
            Route::get('contact_us/list', 'ContactUsController@list')->name('contact_us.list');
            Route::get('contact_us/show/{id}', 'ContactUsController@show')->name('contact_us.show');
            Route::post('contact_us/notes/{id}', 'ContactUsController@updateNotes')->name('contact_us.update_notes');
            Route::delete('contact_us/delete/{id}', 'ContactUsController@destroy')->name('contact_us.destroy');
            // Staff Routes
            Route::get('staff', 'App\Http\Controllers\vendor\StaffController@index')->name('staff');
            Route::get('staff/list', 'App\Http\Controllers\vendor\StaffController@list')->name('staff.list');
            Route::get('staff/create', 'App\Http\Controllers\vendor\StaffController@create')->name('staff.create');
            Route::get('staff/edit/{id}', 'App\Http\Controllers\vendor\StaffController@create')->name('staff.edit');
            Route::post('staff/store', 'App\Http\Controllers\vendor\StaffController@store')->name('staff.store');
            Route::delete('staff/delete/{id}', 'App\Http\Controllers\vendor\StaffController@destroy')->name('staff.destroy');
             });
       
Route::get('/clear-cache', function () {
    $exitCode = Artisan::call('optimize:clear');
    // return what you want
});