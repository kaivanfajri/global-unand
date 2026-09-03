<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\DB;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
    public function tampildata()
    {
        return DB::table('users')->orderBy('id', 'Desc')->get();
    }
    public function ShowData($id)
    {
        return DB::table('users')->where('id', $id)->first();
    }
    public function AddData($data)
    {
        DB::table('users')->insert($data);
    }
    public function DeleteData($id)
    {
        DB::table('users')->where('id', $id)->delete();
    }
    public function EditData($id, $data)
    {
        DB::table('users')->where('id', $id)->update($data);
    }
}
