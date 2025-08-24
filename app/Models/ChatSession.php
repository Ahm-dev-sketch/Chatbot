<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ChatSession extends Model
{
    use HasUuids;

    protected $fillable = ['id', 'user_id', 'title', 'model', 'meta'];
    protected $casts = ['meta' => 'array'];
    public $incrementing = false;
    protected $keyType = 'string';

    public function messages()
    {
        return $this->hasMany(ChatMessage::class, 'chat_session_id')->orderBy('id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
