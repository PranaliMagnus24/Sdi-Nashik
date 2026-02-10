<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavigationMenu extends Model
{
     protected $table = 'navigation_menus';
   protected $fillable = [
        'title', 'route', 'url', 'roles', 'is_active', 'parent_id', 'order'
    ];

    public function children()
{
    return $this->hasMany(NavigationMenu::class, 'parent_id');
}
}