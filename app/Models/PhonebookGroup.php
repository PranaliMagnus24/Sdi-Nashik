<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhonebookGroup extends Model
{
     protected $table = 'phonebook_group';
    protected $fillable = ['group_name', 'status'];
}