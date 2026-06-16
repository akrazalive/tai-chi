<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::
        namespace('App\Http\Controllers\api\v1')->middleware(['auth_trusted_app'])->prefix('v1')->name('api.v1.')->group(function () {
            Route::post('/get_home_data', 'HomeController@get_home_data')->name('get_home_data');
            Route::post('/get_home_sections', 'HomeController@get_home_sections')->name('get_home_sections');
            Route::post('/global_search', 'HomeController@global_search')->name('global_search');
            Route::post('/login', 'AuthController@login_with_username')->name('login');
            Route::post('/register', 'UserRegistrationController@register')->name('register');
            Route::post('/verify_registration_otp', 'UserRegistrationController@verifyOtp')->name('verify_registration_otp');
            Route::post('/resend_registration_otp', 'UserRegistrationController@resendOtp')->name('resend_registration_otp');
            Route::post('/get_user_profile', 'UserRegistrationController@get_user_profile')->name('get_user_profile');
            Route::post('/update_profile', 'UserRegistrationController@update_profile')->name('update_profile');
            Route::post('/update_cover_image', 'UserRegistrationController@update_cover_image')->name('update_cover_image');
            Route::post('/update_notification_settings', 'UserRegistrationController@update_notification_settings')->name('update_notification_settings');
            Route::post('/update_profile_image', 'UserRegistrationController@update_profile_image')->name('update_profile_image');
            Route::post('/verify_email_update', 'UserRegistrationController@verify_email_update')->name('verify_email_update');
            Route::post('/resend_email_update_otp', 'UserRegistrationController@resend_email_update_otp')->name('resend_email_update_otp');
            Route::post('/get_notification_preferences', 'UserRegistrationController@get_notification_preferences')->name('get_notification_preferences');
            Route::post('/update_notification_preferences', 'UserRegistrationController@update_notification_preferences')->name('update_notification_preferences');
            Route::post('/delete_account', 'UserRegistrationController@delete_account')->name('delete_account');
            Route::post('/change_password', 'UserRegistrationController@change_password')->name('change_password');
            Route::post('/check_social_login', 'UserRegistrationController@check_social_login')->name('check_social_login');
            Route::post('/social_register', 'UserRegistrationController@SocialRegister')->name('social_register');
            Route::post('/biometric_login', 'AuthController@biometric_login')->name('biometric_login');
            Route::post('/logout', 'AuthController@logout')->name('logout');
            Route::post('/verify_otp', 'AuthController@verify_otp')->name('verify_otp');
            Route::post('/recover_username', 'AuthController@recover_username')->name('recover_username');
            Route::post('/forgot_password', 'AuthController@forgot_password')->name('forgot_password');
            Route::post('update_device_token', 'AuthController@update_device_token')->name('update_device_token');
            Route::post('/enable_biometric_login', 'ManagerDashboardController@enable_biometric_login')->name('enable_biometric_login');

            // Master Data Routes
            Route::post('/master/food_hygiene_ratings', 'MasterDataController@getFoodHygieneRatings')->name('master.food_hygiene_ratings');
            Route::post('/master/business_types', 'MasterDataController@getBusinessTypes')->name('master.business_types');
            Route::post('/master/categories', 'MasterDataController@getCategories')->name('master.categories');
            Route::post('/master/countries', 'MasterDataController@getCountries')->name('master.countries');

            // Vendor Registration Route
            Route::post('/vendor/register', 'VendorRegistrationController@register')->name('vendor.register');


           
            Route::post('/get_membership_plans', 'MembershipController@get_plans')->name('get_membership_plans');
            Route::post('/membership_payment_init', 'MembershipController@membership_payment_init')->name('membership_payment_init');
            Route::post('/complete_membership_payment', 'MembershipController@complete_membership_payment')->name('complete_membership_payment');

            // CMS Pages Routes
            Route::post('cms/get_page_by_slug', 'CmsController@get_page_by_slug')->name('cms.get_page_by_slug');
            Route::post('faqs', 'CmsController@getFaqsList')->name('cms.faqs');
            Route::post('contact_us', 'CmsController@contact_us')->name('cms.contact_us');
            
            // Categories Route
            Route::post('/get_categories', 'CategoryController@get_categories')->name('get_categories');
            Route::post('/get_offers', 'OfferController@get_offers')->name('get_offers');
            Route::post('/get_offers_listing', 'OfferController@get_offers_listing')->name('get_offers_listing');
            Route::post('/toggle_favourite', 'OfferController@toggle_favourite')->name('toggle_favourite');
            Route::post('/get_favourite_offers', 'OfferController@get_favourite_offers')->name('get_favourite_offers');
            Route::post('/get_category_details', 'OfferController@get_category_details')->name('get_category_details');
            Route::post('/get_offer_details', 'OfferController@get_offer_details')->name('get_offer_details');
            Route::post('/get_coupon_details', 'OfferController@get_offer_details')->name('get_coupon_details');
            Route::post('/get_vendors', 'VendorController@get_vendors')->name('get_vendors');
            Route::post('/get_vendor_details', 'VendorController@get_vendor_details')->name('get_vendor_details');
            Route::post('/get_vendor_profile', 'VendorController@get_vendor_profile')->name('get_vendor_profile');
            Route::post('/update_vendor_profile', 'VendorController@update_vendor_profile')->name('update_vendor_profile');
            Route::post('/delete_vendor_document', 'VendorController@delete_vendor_document')->name('delete_vendor_document');
            Route::post('/get_vendor_offers', 'VendorController@get_vendor_offers')->name('get_vendor_offers');

            // Staff CRUD Routes
            Route::post('/staff/list', 'StaffController@index')->name('staff.list');
            Route::post('/staff/store', 'StaffController@store')->name('staff.store');
            Route::post('/staff/details', 'StaffController@show')->name('staff.details');
            Route::post('/staff/update', 'StaffController@update')->name('staff.update');
            Route::post('/staff/delete', 'StaffController@destroy')->name('staff.delete');

            Route::post('/generate_redemption_qr', 'VoucherRedemptionController@generate_redemption_qr')->name('generate_redemption_qr');
            Route::post('/scan_voucher_code', 'VoucherRedemptionController@scan_voucher_code')->name('scan_voucher_code');
            Route::post('/redeem_voucher', 'VoucherRedemptionController@redeem_voucher')->name('redeem_voucher');
            Route::post('/get_redeemed_list', 'VoucherRedemptionController@get_redeemed_list')->name('get_redeemed_list');
            Route::post('/get_vendor_redeemed_list', 'VoucherRedemptionController@get_vendor_redeemed_list')->name('get_vendor_redeemed_list');
            Route::post('/get_redemption_details', 'VoucherRedemptionController@get_redemption_details')->name('get_redemption_details');
            Route::post('/get_redemption_details_new', 'VoucherRedemptionController@get_redemption_details_new')->name('get_redemption_details_new');
            Route::post('/get_customer_redemption_details', 'VoucherRedemptionController@get_customer_redemption_details')->name('get_customer_redemption_details');
            Route::post('/get_vendor_offers', 'OfferController@get_vendor_offers')->name('get_vendor_offers');
            Route::post('/get_vendor_redeemed_offers', 'OfferController@get_vendor_redeemed_offers')->name('get_vendor_redeemed_offers');

            // Contact Us
            Route::post('/submit_contact_form', 'ContactController@submit_contact_form')->name('submit_contact_form');

            Route::post('cms/get_all_pages', 'CmsController@get_all_pages')->name('cms.get_all_pages');

            
        });

Route::
        namespace('App\Http\Controllers\api\v2')->middleware(['auth_trusted_app'])->prefix('v2')->name('api.v2.')->group(function () {
            // Master Data Routes
            Route::post('/master/body_types', 'MasterDataController@getBodyTypes')->name('master.body_types');
            Route::post('/master/bothering_issues', 'MasterDataController@getBotheringIssues')->name('master.bothering_issues');
            Route::post('/master/main_goals', 'MasterDataController@getMainGoals')->name('master.main_goals');
            Route::post('/master/best_shapes', 'MasterDataController@getBestShapes')->name('master.best_shapes');
            Route::post('/master/weight_changes', 'MasterDataController@getWeightChanges')->name('master.weight_changes');
            Route::post('/master/tai_chi_familiarities', 'MasterDataController@getTaiChiFamiliarities')->name('master.tai_chi_familiarities');
            Route::post('/master/workout_preferences', 'MasterDataController@getWorkoutPreferences')->name('master.workout_preferences');
            Route::post('/master/training_frequencies', 'MasterDataController@getTrainingFrequencies')->name('master.training_frequencies');
            Route::post('/master/workout_durations', 'MasterDataController@getWorkoutDurations')->name('master.workout_durations');
            Route::post('/master/water_intakes', 'MasterDataController@getWaterIntakes')->name('master.water_intakes');
            Route::post('/master/energy_levels', 'MasterDataController@getEnergyLevels')->name('master.energy_levels');
            Route::post('/master/sleep_hours', 'MasterDataController@getSleepHours')->name('master.sleep_hours');
            Route::post('/master/special_occasions', 'MasterDataController@getSpecialOccasions')->name('master.special_occasions');
            
            // Login
            Route::post('/login', 'AuthController@login')->name('login');

            // Signup Flow Routes
            Route::post('/signup/init', 'SignupController@initSignup')->name('signup.init');
            Route::post('/signup/step', 'SignupController@saveOnboardingStep')->name('signup.step');
            Route::post('/signup/state', 'SignupController@getSignupState')->name('signup.state');
            Route::post('/signup/bmi-insights', 'SignupController@getBmiAndInsights')->name('signup.bmi_insights');
            Route::post('/signup/health-analytics', 'SignupController@getHealthAnalytics')->name('signup.health_analytics');
            Route::post('/signup/complete', 'SignupController@completeSignup')->name('signup.complete');

            // Subscriptions & Plans
            Route::post('/plans', 'SubscriptionController@getPlans')->name('plans.get');
            Route::post('/subscriptions/start-trial', 'SubscriptionController@startTrial')->name('subscriptions.start_trial');

            // Instant Payments
            Route::post('/payment/init', 'SubscriptionController@initPayment')->name('payment.init');
            Route::post('/payment/complete', 'SubscriptionController@completePayment')->name('payment.complete');

            // Workouts
            Route::post('/workouts/list', 'WorkoutController@list')->name('workouts.list');
            Route::post('/workouts/details', 'WorkoutController@details')->name('workouts.details');
            Route::post('/workouts/toggle-favorite', 'WorkoutController@toggleFavorite')->name('workouts.toggle_favorite');
            Route::post('/workouts/favorite-list', 'WorkoutController@favoriteList')->name('workouts.favorite_list');

            // Protected User Routes (Token passed in body as access_token)
            Route::post('/profile/view', 'UserController@viewProfile')->name('profile.view');
            Route::post('/profile/set-workout-reminder', 'UserController@setWorkoutReminder')->name('profile.set_workout_reminder');

            // 30-Day Personalized Plan
            Route::post('/my-plan/overview',   'PlanController@overview')->name('plan.overview');
            Route::post('/my-plan/day',         'PlanController@day')->name('plan.day');
            Route::post('/my-plan/complete',    'PlanController@complete')->name('plan.complete');
            Route::post('/my-plan/progress',    'PlanController@progress')->name('plan.progress');
            Route::post('/my-plan/regenerate',  'PlanController@regenerate')->name('plan.regenerate');
        });

        Route::namespace('App\Http\Controllers\api\v2')->prefix('v2')->name('api.v2.webhooks.')->group(function () {
            Route::post('/webhooks/stripe', 'StripeWebhookController@handle')->name('stripe');
        });
