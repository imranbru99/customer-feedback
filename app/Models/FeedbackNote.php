<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedbackNote extends Model
{
    protected $table = 'feedback_notes';

    protected $fillable = ['customer', 'said', 'score', 'replied'];

    protected $casts = ['replied' => 'boolean'];
}
