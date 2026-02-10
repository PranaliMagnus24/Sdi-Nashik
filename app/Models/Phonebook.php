<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Phonebook extends Model
{
    protected $table = 'phonebooks';
    protected $fillable = ['group_id','name','phone'];

    public function phonebookgroup()
    {
        return $this->belongsTo(PhonebookGroup::class, 'group_id');
    }
}