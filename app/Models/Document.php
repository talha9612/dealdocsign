<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends Model
{
    use HasFactory, SoftDeletes;



    protected $fillable = [
        'user_id',
        'folder_id',
        'primary_id',
        'resep_name',
        'resep_email',
        'document_name',
        'signature',
        'signatures',
        'draggable_inputs',
        'chosen_file_image',
        'message',
        'expires_at',
        'status',
    ];

    protected $dates = ['expires_at'];
}
