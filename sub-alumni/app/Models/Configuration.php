<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Configuration extends Model
{
    use HasFactory;

    protected $fillable = [
        "is_maintenance",
        "logo",
        "logo2",
        "pinned_news_id",
        "view_telp",
        "url_telp",
        "view_website",
        "url_website",
        "view_alamat",
        "url_alamat",
        "url_facebook",
        "url_instagram",
        "url_twitter",
        "url_whatsapp",
        "embed_map",
        "profile",
    ];
}
