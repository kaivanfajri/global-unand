<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NavbarModel extends Model
{
  use HasFactory;
  protected $table = 'tb_navbar';
  protected $filetable = [
    'navbar_id',
    'parent_id',
    'title',
    'url'
  ];
}
