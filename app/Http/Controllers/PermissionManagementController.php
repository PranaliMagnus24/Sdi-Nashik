<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use App\Models\Module;

class PermissionManagementController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:list-permission|create-permission|edit-permission|permission-delete', ['only' => ['index','store']]);
         $this->middleware('permission:create-permission', ['only' => ['create','store']]);
         $this->middleware('permission:update-permission', ['only' => ['edit','update']]);
         $this->middleware('permission:delete-permission', ['only' => ['destroy']]);
    }
    public function permissionList(Request $request)
    {
        if ($request->ajax()){
            $permissions = Permission::query()->orderBy('created_at', 'desc');
            return DataTables::eloquent($permissions)
            ->addIndexColumn()
            ->addColumn('action', function ($user) {
                $editUrl = route('permissions.edit', $user->id);
                $deleteUrl = route('permissions.delete', $user->id);

                $buttons = '';
                if (Auth::user()->can('update-permission')) {
                    $buttons .= '<a href="' . $editUrl . '" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></a> ';
                }
                if (Auth::user()->can('delete-permission')) {
                    $buttons .= '<a href="' . $deleteUrl . '" class="btn btn-danger btn-sm delete-form"><i class="bi bi-trash3-fill"></i></a>';
                 }

                return $buttons;
            })
            ->rawColumns(['action'])
            ->make(true);
           };
        return view('permission.list_permission');
    }

    public function permissionCreate()
    {
        $modules = Module::all();
        return view('permission.create_permission', compact('modules'));
    }

    public function permissionStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:permissions,name',
           ]);

           Permission::create([
            'name' => $request->name
           ]);
           return redirect('permissions')->with('success','Permission created successfully!');

    }
// public function permissionStore(Request $request)
// {
//     $request->validate([
//         'name' => 'required|string|unique:permissions,name',
//         'module_id' => 'required|exists:modules,id',
//     ]);

//     Permission::create([
//         'name' => $request->name,
//         'guard_name' => 'web',
//         'module_id' => $request->module_id,
//     ]);

//     return redirect('permissions')->with('success', 'Permission created successfully!');
// }
    public function permissionEdit($id)
    {
        $permission = Permission::findOrFail($id);
        return view('permission.edit_permission', compact('permission'));
    }

    public function permissionUpdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|unique:permissions,name,' . $id,
        ]);

        $permission = Permission::findOrFail($id);
        $permission->update([
            'name' => $request->name,
        ]);

        return redirect('permissions')->with('success', 'Permission updated successfully!');

    }

    public function permissionDelete($id)
    {
        $permission = Permission::findOrFail($id);
        $permission->delete();
        return redirect('permissions')->with('success', 'Permission deleted successfully!');

    }
}
