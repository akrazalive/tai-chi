<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class VendorDetail extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'business_name',
        'business_description',
        'business_type_id',
        'vat_number',
        'contact_person_role',
        'address',
        'website',
        'social_media_links',
        'facebook_url',
        'instagram_url',
        'linkedin_url',
        'food_hygiene_rating',
        'food_hygiene_rating_id',
        'need_for_approval',
        'documents',
        'status',
        'logo',
        'banner',
        'created_by',
        'updated_by',
        'country_id',
        'company_registration_number',
        'tax_id',
        'pricing_service_catalogue',
        'certificate_of_incorporation',
        'proof_of_business_address',
        'government_photo_id',
        'food_hygiene_certificate',
        'public_liability_insurance',
        'trade_license',
        'halal_certification'
    ];

    protected $casts = [
        'social_media_links' => 'array',
        'documents' => 'array',
    ];

    protected $appends = [
        'logo_url', 
        'banner_url',
        'pricing_service_catalogue_url',
        'certificate_of_incorporation_url',
        'proof_of_business_address_url',
        'government_photo_id_url',
        'food_hygiene_certificate_url',
        'public_liability_insurance_url',
        'trade_license_url',
        'halal_certification_url'
    ];

    public function getLogoUrlAttribute()
    {
        // Try vendor logo first, then fallback to user_image
        $logo = $this->logo ?: ($this->user->user_image ?? '');
        return get_uploaded_image_url($logo, 'vendor_docs_upload_dir');
    }

    public function getBannerUrlAttribute()
    {
        return get_uploaded_image_url($this->banner, 'vendor_docs_upload_dir');
    }

    public function getPricingServiceCatalogueUrlAttribute()
    {
        return get_uploaded_image_url($this->pricing_service_catalogue, 'vendor_docs_upload_dir');
    }

    public function getCertificateOfIncorporationUrlAttribute()
    {
        return get_uploaded_image_url($this->certificate_of_incorporation, 'vendor_docs_upload_dir');
    }

    public function getProofOfBusinessAddressUrlAttribute()
    {
        return get_uploaded_image_url($this->proof_of_business_address, 'vendor_docs_upload_dir');
    }

    public function getGovernmentPhotoIdUrlAttribute()
    {
        return get_uploaded_image_url($this->government_photo_id, 'vendor_docs_upload_dir');
    }

    public function getFoodHygieneCertificateUrlAttribute()
    {
        return get_uploaded_image_url($this->food_hygiene_certificate, 'vendor_docs_upload_dir');
    }

    public function getPublicLiabilityInsuranceUrlAttribute()
    {
        return get_uploaded_image_url($this->public_liability_insurance, 'vendor_docs_upload_dir');
    }

    public function getTradeLicenseUrlAttribute()
    {
        return get_uploaded_image_url($this->trade_license, 'vendor_docs_upload_dir');
    }

    public function getHalalCertificationUrlAttribute()
    {
        return get_uploaded_image_url($this->halal_certification, 'vendor_docs_upload_dir');
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function businessType()
    {
        return $this->belongsTo(BusinessType::class)->withTrashed();
    }

    public function foodHygieneRating()
    {
        return $this->belongsTo(FoodHygieneRating::class)->withTrashed();
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'vendor_categories', 'vendor_detail_id', 'category_id')->withTimestamps();
    }

    public function openingHours()
    {
        return $this->hasMany(VendorOpeningHour::class);
    }

    public function vendorDocuments()
    {
        return $this->hasMany(VendorDocument::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by')->withTrashed();
    }

    public function branches()
    {
        return $this->hasMany(VendorBranch::class)->withTrashed();
    }

    public function vouchers()
    {
        return $this->hasMany(Voucher::class)->withTrashed();
    }

    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }
}
