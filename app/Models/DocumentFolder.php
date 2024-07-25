<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DocumentFolder extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function document(){
        return $this->belongsTo(Document::class);
    }


    public function folder(){
        return $this->belongsTo(Folder::class);
    }
}
