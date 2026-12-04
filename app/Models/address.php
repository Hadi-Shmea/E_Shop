<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class address extends Model
{
    use HasFactory, SoftDeletes;
    
    protected $fillable =[
        'user_id',
        'title',
        'receiver_name',
        'receiver_phone',
        'county',
        'city',
        'state',
        'postal_code',
        'address_line1',
        'address_line2',
        'both',
        'type',
    ];
    protected $casts = [
        'user_id' => 'integer',
        'title' => 'string',
        'receiver_name' => 'string',
        'receiver_phone' => 'string',
        'county' => 'string',
        'city' => 'string',
        'state' => 'string',
        'postal_code' => 'string',
        'address_line1' => 'string',
        'address_line2' => 'string',
        'is_default' => 'boolean',
        'type' => 'string',
    ];
    
    
    
    public function user()
    {
        return $this->belongsTo(User::class);
        }
        
}