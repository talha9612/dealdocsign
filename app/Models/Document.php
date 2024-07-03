<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    

    protected $fillable = [
        'user_id',
        'primary_id',
        'resep_name',
        'resep_email',
        'document_name',
        'signature',
        'signatures',
        'draggable_inputs',
        'chosen_file_image',
        'message',
        'status',
    ];
}
