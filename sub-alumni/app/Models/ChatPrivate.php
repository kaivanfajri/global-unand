<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ChatPrivate extends Model
{
    use HasFactory;
    protected $fillable = [
        "from",
        "to",
        "message_type",
        "value",
        "size",
    	"isRead",
    ];

    public function sender()
    {
        return $this->belongsTo(User::class, 'from');
    }
}
