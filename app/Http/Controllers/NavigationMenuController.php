<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NavigationMenu;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;
class NavigationMenuController extends Controller
{
   public function index(Request $request)
{
    if ($request->ajax()) {
        $menus = NavigationMenu::query()->orderBy('created_at', 'desc');

        return DataTables::eloquent($menus)
            ->addIndexColumn()
            ->addColumn('action', function ($menu) {
                $editUrl = route('navigation.edit', $menu->id);
                $deleteUrl = route('navigation.delete', $menu->id);

                return '<a href="' . $editUrl . '" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></a>
                        <a href="' . $deleteUrl . '" class="btn btn-danger delete-btn"><i class="bi bi-trash3-fill"></i></a>';
            })
            ->editColumn('route', function ($menu) {
                return $menu->route ?? $menu->url ?? '-';
            })
            ->editColumn('roles', function ($menu) {
                $roles = json_decode($menu->roles, true);
                return $roles ? implode(', ', $roles) : '-';
            })
            ->editColumn('is_active', function ($menu) {
                return $menu->is_active
                    ? '<span class="badge bg-success">Active</span>'
                    : '<span class="badge bg-danger">Inactive</span>';
            })

            ->rawColumns(['action', 'is_active'])
            ->make(true);
    }

    $roles = Role::all();
    $menus = NavigationMenu::with('children')->whereNull('parent_id')->get();
    return view('navigation.index', compact('menus', 'roles'));
}


public function create()
{
    $roles = Role::all();
    $parents = NavigationMenu::all();
    return view('navigation.create', compact('parents', 'roles'));
}

public function store(Request $request)
{
   $validated = $request->validate([
        'title' => 'required|string',
        'route' => 'nullable|string',
        'url' => 'nullable|string',
        'roles' => 'nullable|array',
        'roles.*' => 'string',
        'parent_id' => 'nullable|exists:navigation_menus,id',
        'is_active' => 'required|boolean',
    ]);


    NavigationMenu::create([
        'title' => $request->title,
        'route' => $request->route,
        'url' => $request->url,
        'roles' => json_encode($request->roles),
        'parent_id' => $request->parent_id,
        'is_active' => $request->is_active,
    ]);

    return redirect()->route('navigation.index')->with('success', 'Menu added');
}

// Edit Menu
public function edit($id)
{
    $menu = NavigationMenu::findOrFail($id);
    $roles = Role::all();
    $parents = NavigationMenu::whereNull('parent_id')->where('id', '!=', $id)->get(); // Avoid self as parent
    $selectedRoles = json_decode($menu->roles, true) ?? [];

    return view('navigation.edit', compact('menu', 'roles', 'parents', 'selectedRoles'));
}

// Update Menu
public function update(Request $request, $id)
{
    $validated = $request->validate([
        'title' => 'required|string',
        'route' => 'nullable|string',
        'url' => 'nullable|string',
        'roles' => 'nullable|array',
        'roles.*' => 'string',
        'parent_id' => 'nullable|exists:navigation_menus,id',
        'is_active' => 'required|boolean',
    ]);

    $menu = NavigationMenu::findOrFail($id);
    $menu->update([
        'title' => $request->title,
        'route' => $request->route,
        'url' => $request->url,
        'roles' => json_encode($request->roles),
        'parent_id' => $request->parent_id,
        'is_active' => $request->is_active,
    ]);

    return redirect()->route('navigation.index')->with('success', 'Menu updated');
}

// Delete Menu
public function destroy($id)
{
    $menu = NavigationMenu::findOrFail($id);
    $menu->delete();

    return redirect()->route('navigation.index')->with('success', 'Menu deleted');
}


}
