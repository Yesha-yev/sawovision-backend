<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassificationHistory extends Model
{
    //
    protected $table = 'classification_histories';
    public $timestamps = false;
    protected $fillable = ['user_id', 'result', 'image_path', 'confidence', 'classified_at'];
    protected $casts = ['classified_at' => 'datetime', 'confidence' => 'decimal:2'];

    public function user() { return $this->belongsTo(User::class); }
    public function disease() { return $this->belongsTo(Disease::class, 'result', 'name'); }
}
