<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Models\Permission;
use App\Helpers\EncryptionHelper;
use App\Models\TrainingUserAttempt;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, softDeletes, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'vendor_user_id',
        'name',
        'username',
        'email',
        'password',
        'timezone',
        'membership_plan_id',
        'membership_started_at',
        'membership_expiry_date',
        'membership_paid_amount',
        'delete_reason',
        'pending_email',
        'otp_expires_at',
        'device_model',
        'location_name',
        'latitude',
        'longitude',
        'dial_code',
        'phone',
        'role',
        'status',
        'user_image',
        'body_type_id',
        'bothering_issues',
        'main_goals',
        'best_shape_id',
        'weight_change_id',
        'tai_chi_familiarity_id',
        'workout_preference_id',
        'training_frequency_id',
        'workout_duration_id',
        'water_intake_id',
        'energy_level_id',
        'sleep_hour_id',
        'special_occasion_id',
        'current_weight',
        'target_weight',
        'height',
    ];

    public function membershipPlan()
    {
        return $this->belongsTo(MembershipPlan::class, 'membership_plan_id');
    }

    public function vendorDetail()
    {
        return $this->hasOne(VendorDetail::class);
    }

    public function notificationPreference()
    {
        return $this->hasOne(UserNotificationPreference::class);
    }

    public function onboarding()
    {
        return $this->hasOne(UserOnboarding::class);
    }

    public function onboardingAnswers()
    {
        return $this->hasMany(UserOnboardingAnswer::class);
    }

    public function bodyType() { return $this->belongsTo(BodyType::class, 'body_type_id'); }
    public function bestShape() { return $this->belongsTo(BestShape::class, 'best_shape_id'); }
    public function weightChange() { return $this->belongsTo(WeightChange::class, 'weight_change_id'); }
    public function taiChiFamiliarity() { return $this->belongsTo(TaiChiFamiliarity::class, 'tai_chi_familiarity_id'); }
    public function workoutPreference() { return $this->belongsTo(WorkoutPreference::class, 'workout_preference_id'); }
    public function trainingFrequency() { return $this->belongsTo(TrainingFrequency::class, 'training_frequency_id'); }
    public function workoutDuration() { return $this->belongsTo(WorkoutDuration::class, 'workout_duration_id'); }
    public function waterIntake() { return $this->belongsTo(WaterIntake::class, 'water_intake_id'); }
    public function energyLevel() { return $this->belongsTo(EnergyLevel::class, 'energy_level_id'); }
    public function sleepHour() { return $this->belongsTo(SleepHour::class, 'sleep_hour_id'); }
    public function specialOccasion() { return $this->belongsTo(SpecialOccasion::class, 'special_occasion_id'); }

    public function bothering_issues() { return $this->belongsToMany(BotheringIssue::class, 'user_bothering_issues'); }
    public function main_goals() { return $this->belongsToMany(MainGoal::class, 'user_main_goals'); }
    public function special_occasions() { return $this->belongsToMany(SpecialOccasion::class, 'user_special_occasions'); }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public $appends = ['format_created_at', 'user_image_url', 'cover_image_url', 'trade_licence_url'];
    public function getUserImageUrlAttribute()
    {
        return get_uploaded_image_url($this->user_image, 'user_image_upload_dir', 'admin_assets/assets/images/users/avatar-1.jpg');
    }
    
    public function getCoverImageUrlAttribute()
    {
        return get_uploaded_image_url($this->user_cover_image, 'user_image_upload_dir', 'admin_assets/assets/images/users/avatar-1.jpg');
    }
    public function getTradeLicenceUrlAttribute()
    {
        return get_uploaded_image_url($this->trade_licence, 'user_image_upload_dir', '');
    }
    public function getFormatCreatedAtAttribute()
    {
        return web_date_in_timezone($this->created_at, 'd M, Y, h:i A');
        //return \Carbon\Carbon::parse($this->created_at)->format('d M, Y, h:i A');
    }
    public function getEmailAttribute($value)
    {
        return EncryptionHelper::decrypt($value);
    }
    public function getPhoneAttribute($value)
    {
        return EncryptionHelper::decrypt($value);
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'dial_code', 'dial_code');
    }

    public function company()
    {
        return $this->belongsTo(User::class, 'company_id')->withDefault(['id' => "", "name" => ""]);
    }

    public function activeSubscription()
    {
        return $this->hasOne(CompanySubscription::class, 'company_id')->where('status', 1)->latest();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public static function get_user_profile_data($user_id)
    {
        $user = User::with(['membershipPlan.categories'])->find($user_id);
        if ($user) {
            $data = $user->toArray();
            
            $categories_unlocked = 0;
            if ($user->membershipPlan) {
                $categories_unlocked = $user->membershipPlan->categories->count();
                $data['membership_plan_title'] = $user->membershipPlan->title;
                $data['membership_plan_price'] = $user->membership_paid_amount ?? $user->membershipPlan->price;
            } else {
                $data['membership_plan'] = (object)[];
                $data['membership_plan_title'] = "No Plan";
                $data['membership_plan_price'] = "0.00";
            }
            
            $total_categories = Category::where('status', 1)->count();
            
            $data['categories_unlocked_count'] = $categories_unlocked;
            $data['total_categories_count'] = $total_categories;
            $data['categories_unlocked_text'] = $categories_unlocked . ' of ' . $total_categories;

            // Membership Duration Dates
            $data['member_since'] = $user->created_at ? date('d M Y', strtotime($user->created_at)) : '';
            $data['membership_expiry_date_formatted'] = $user->membership_expiry_date ? date('d M Y', strtotime($user->membership_expiry_date)) : '';
            
            $days_remaining = 0;
            if ($user->membership_expiry_date) {
                $now = time();
                $expiry = strtotime($user->membership_expiry_date);
                $diff = $expiry - $now;
                $days_remaining = max(0, ceil($diff / (60 * 60 * 24)));
            }
            $data['days_remaining'] = $days_remaining;
            $data['days_remaining_text'] = $days_remaining . ' days';

            $has_active_plan = '0';
            if ($user->membership_plan_id && (!$user->membership_expiry_date || $user->membership_expiry_date >= date('Y-m-d'))) {
                $has_active_plan = '1';
            }
            $data['has_active_plan'] = $has_active_plan;
            
            // Analytics Data
            $currency = config('global.default_currency_code', '£');
            $redemptions = VoucherRedemption::where('user_id', $user_id);
            $total_redemptions = $redemptions->count();
            $total_savings = $redemptions->sum('amount_saved');

            $top_category = \Illuminate\Support\Facades\DB::table('voucher_redemptions')
                ->join('voucher_categories', 'voucher_redemptions.voucher_id', '=', 'voucher_categories.voucher_id')
                ->join('categories', 'voucher_categories.category_id', '=', 'categories.id')
                ->where('voucher_redemptions.user_id', $user_id)
                ->whereNull('voucher_redemptions.deleted_at')
                ->select('categories.title', \Illuminate\Support\Facades\DB::raw('count(*) as count'))
                ->groupBy('categories.id', 'categories.title')
                ->orderBy('count', 'desc')
                ->first();

            $data['total_redemptions'] = (string)$total_redemptions;
            $data['total_savings'] = $currency . number_format($total_savings, 2);
            $data['total_savings_value'] = (string)$total_savings;
            $data['top_category_name'] = $top_category->title ?? "None";
            $data['member_since_text'] = $user->created_at ? $user->created_at->format('F Y') : 'N/A';

            return convert_all_elements_to_string($data, true);
        }
        return [];
    }
    public function hasPermissionTo($permission, $guardName = null): bool
    {
        if ($this->id === 1) { // Super Admin bypass
            return true;
        }

        if (is_string($permission)) {
            $permission = Permission::findByName($permission, $guardName ?? $this->getDefaultGuardName());
        }

        return $this->hasDirectPermission($permission) || $this->hasPermissionViaRole($permission);
    }

    

    public static function checkSubscriptionLimit($company_id, $user_id = 0)
    {
        $company = self::with(['activeSubscription.subscription'])->find($company_id);

        if (!$company || $company->role != 6) {
            return ['status' => false, 'message' => 'Invalid company selected.'];
        }

        $activeSub = $company->activeSubscription;

        if (!$activeSub || $activeSub->status != 1) {
            return ['status' => false, 'message' => 'The selected company does not have an active subscription. Please allot a subscription plan first.'];
        }

        if ($activeSub->end_date && \Carbon\Carbon::parse($activeSub->end_date)->isPast()) {
            return ['status' => false, 'message' => 'The company subscription has expired. Please renew the subscription.'];
        }

        $allowedUsers = (int)($activeSub->subscription->no_of_users_allowed ?? 0);

        // Count managers (role 2) and employees (role 3) for this company
        $currentUsersCount = self::where('company_id', $company_id)
            ->whereIn('role', [2, 3])
            ->where('id', '!=', $user_id)
            ->count();

        if ($currentUsersCount >= $allowedUsers) {
            return ['status' => false, 'message' => "Subscription limit reached. This company is allowed only {$allowedUsers} users (Managers + Employees)."];
        }

        return ['status' => true];
    }
}
