<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    /**
     * The attributes that are mass assignable.
     * 
     * We included 'skill' so the Volunteer form dropdown 
     * data can be saved alongside the standard contact info.
     */
    protected $fillable = [
        'subject',        // "Partnership Inquiry" or "Volunteer Application"
        'contact_person', // Mapped from 'name' or 'contact_person' in forms
        'email',
        'company',        // Optional for Volunteers, Required for Partners
        'skill',          // Specific to Volunteers
        'message',
    ];
}