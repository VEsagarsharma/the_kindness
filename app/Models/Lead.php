<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'about_page_url',
        'contact_page_url',
        'business_name',
        'location',
        'phone',
        'business_email',
        'contact_name',
        'instagram',
        'facebook',
        'linkedin',
        'x_com',
        'reachouts',
        'company_details',
    ];
}
