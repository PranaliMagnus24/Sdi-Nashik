<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Phonebook;
use App\Models\PhonebookGroup;
use Yajra\DataTables\Facades\DataTables;
use App\Imports\PhonebookImport;
use Maatwebsite\Excel\Facades\Excel;

class PhonebookController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()){
            $phonebooks = Phonebook::with('phonebookgroup')->orderBy('created_at', 'desc');
            return DataTables::eloquent($phonebooks)
            ->addIndexColumn()
            ->editColumn('group_id', function ($phonebook) {
                return $phonebook->phonebookgroup->group_name;
            })
            ->editColumn('name', fn($phonebook) => ucfirst($phonebook->name))
            ->addColumn('action', function ($phonebook) {
                $editUrl = route('phonebook.edit', $phonebook->id);
                $deleteUrl = route('phonebook.delete', $phonebook->id);

                $buttons = '';
                    $buttons .= '<a href="' . $editUrl . '" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></a> ';

                    $buttons .= '<a href="' . $deleteUrl . '" class="btn btn-danger delete-btn"><i class="bi bi-trash3-fill"></i></a>';
                return $buttons;
            })
            ->rawColumns(['action'])
            ->make(true);
           };
        $phonebookgroups = PhonebookGroup::where('status', 'active')->get();
        $editphonebook = null;
        return view('campaign.phonebook.index', compact('editphonebook','phonebookgroups'));
    }

    public function phonebookStore(Request $request)
    {
        $request->validate([
            'group_id' => 'required|integer',
            'name' => 'required|array',
            'name.*' => 'required|string',
            'phone' => 'required|array',
            'phone.*' => 'required|digits:10',
        ]);

        foreach ($request->name as $index => $name) {
            Phonebook::create([
                'group_id' => $request->group_id,
                'name' => $name,
                'phone' => $request->phone[$index],
            ]);
        }
        return redirect()->back()->with('success', 'Phonebook created successfully!');
    }

    public function phonebookEdit($id)
    {
         $phonebooks = Phonebook::all();
         $editphonebook = Phonebook::findOrFail($id);
         $phonebookgroups = PhonebookGroup::where('status', 'active')->get();
        return view('campaign.phonebook.index', compact('phonebooks', 'editphonebook', 'phonebookgroups'));
    }

    public function phonebookUpdate(Request $request, $id)
    {
        $request->validate([
            'group_id' => 'required|integer',
            'name' => 'required|string',
            'phone' => 'required|integer|digits:10',
        ]);

        $phonebook = Phonebook::findOrFail($id);
        $phonebook->update([
            'group_id' => $request->group_id,
            'name' => $request->name,
            'phone' => $request->phone,
        ]);
         return redirect()->back()->with('success', 'Phonebook updated successfully!');
    }

    public function phonebookDelete($id)
    {
        $phonebook = Phonebook::findOrFail($id);
        $phonebook->delete();
        return redirect()->back()->with('success', 'Phonebook deleted successfully!');

    }

    ///////////////////Phone book group
    public function groupindex(Request $request)
    {
        if ($request->ajax()){
            $groups = PhonebookGroup::query()->orderBy('created_at', 'desc');
            return DataTables::eloquent($groups)
            ->addIndexColumn()
            ->editColumn('group_name', fn($group) => ucfirst($group->group_name))
            ->editColumn('status', fn($group) => ucfirst($group->status))
            ->addColumn('action', function ($group) {
                $editUrl = route('group.edit', $group->id);
                $deleteUrl = route('group.delete', $group->id);

                $buttons = '';
                    $buttons .= '<a href="' . $editUrl . '" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></a> ';

                    $buttons .= '<a href="' . $deleteUrl . '" class="btn btn-danger delete-btn"><i class="bi bi-trash3-fill"></i></a>';
                return $buttons;
            })
            ->rawColumns(['action'])
            ->make(true);
           };
        $editgroup = null;
        return view('campaign.phonebook.group', compact('editgroup'));
    }

    public function groupStore(Request $request)
    {
        $request->validate([
            'group_name' => 'required|string',
            'status' => 'required|string',
        ]);

         PhonebookGroup::create([
            'group_name' => $request->group_name,
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Group created successfully!');

    }

    public function groupEdit($id)
    {
         $groups = PhonebookGroup::all();
         $editgroup = PhonebookGroup::findOrFail($id);
        return view('campaign.phonebook.group', compact('groups', 'editgroup'));
    }

    public function groupUpdate(Request $request, $id)
    {
        $request->validate([
            'group_name' => 'required|string',
            'status' => 'required|string',
        ]);

        $group = PhonebookGroup::findOrFail($id);
        $group->update([
            'group_name' => $request->group_name,
            'status' => $request->status,
        ]);
         return redirect()->back()->with('success', 'Group updated successfully!');
    }

    public function groupDelete($id)
    {
        $group = PhonebookGroup::findOrFail($id);
        $group->delete();
        return redirect()->back()->with('success', 'Group deleted successfully!');

    }

    /////Phone book import
    public function phonebookimport(Request $request)
{
    $request->validate([
        'group_id' => 'required|exists:phonebook_group,id',
        'file' => 'required|mimes:xlsx,xls,csv'
    ]);

    Excel::import(new PhonebookImport($request->group_id), $request->file('file'));

    return redirect()->back()->with('success', 'Phonebook imported successfully!');
}


}
