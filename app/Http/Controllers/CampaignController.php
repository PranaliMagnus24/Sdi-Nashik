<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;
use Yajra\DataTables\Facades\DataTables;
use Carbon\Carbon;
use App\Models\Phonebook;
use App\Models\PhonebookGroup;
use App\Models\ScheduleCampaign;

class CampaignController extends Controller
{
    public function campaignList(Request $request)
    {
         if ($request->ajax()){
            $campaign = Campaign::query()->orderBy('created_at', 'desc');
            return DataTables::eloquent($campaign)
            ->addIndexColumn()
            ->editColumn('campaign_name', fn($campaign) => ucfirst($campaign->campaign_name))
            ->editColumn('start_date', function ($campaign) {
                    return Carbon::parse($campaign->start_date)->format('d F Y');
                })
            ->editColumn('end_date', function ($campaign) {
                    return Carbon::parse($campaign->end_date)->format('d F Y');
                })
            ->editColumn('status', fn($campaign) => ucfirst($campaign->status))
            ->addColumn('action', function ($campaign) {
                $editUrl = route('campaign.edit', $campaign->id);
                $deleteUrl = route('campaign.delete', $campaign->id);

                $buttons = '';
                    $buttons .= '<a href="' . $editUrl . '" class="btn btn-success btn-sm"><i class="bi bi-pencil-square"></i></a> ';

                    $buttons .= '<a href="' . $deleteUrl . '" class="btn btn-danger delete-btn"><i class="bi bi-trash3-fill"></i></a>';
                return $buttons;
            })
            ->rawColumns(['action'])
            ->make(true);
           };
        return view('campaign.campaigns.index');
    }

    public function campaignCreate()
    {
        return view('campaign.campaigns.create');
    }

    public function campaignStore(Request $request)
    {
        $request->validate([
            'campaign_name' => 'required|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'campaign_message' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        Campaign::create([
             'campaign_name' => $request->campaign_name,
             'start_date' => $request->start_date,
             'end_date' => $request->end_date,
             'campaign_message' => $request->campaign_message,
             'status' => $request->status,
        ]);
        return redirect()->route('campaign.list')->with('success', 'Campaign created successfully!');

    }

    public function campaignEdit($id)
    {
        $campaign = Campaign::findOrFail($id);
        return view('campaign.campaigns.edit', compact('campaign'));
    }

    public function campaignUpdate(Request $request, $id)
    {
        $request->validate([
            'campaign_name' => 'required|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'campaign_message' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        $campaign = Campaign::findOrFail($id);
        $campaign->update([
             'campaign_name' => $request->campaign_name,
             'start_date' => $request->start_date,
             'end_date' => $request->end_date,
             'campaign_message' => $request->campaign_message,
             'status' => $request->status,
        ]);
        return redirect()->route('campaign.list')->with('success', 'Campaign updated successfully!');

    }

    public function campaignDelete($id)
    {
        $campaign = Campaign::findOrFail($id);
        $campaign->delete();
        return redirect()->route('campaign.list')->with('success', 'Campaign updated successfully!');

    }


/////////////Schedule Campaign
    public function sendCampaign()
    {
        $campaigns = Campaign::where('status', 'active')->get();
         $phonebookGroups = PhonebookGroup::where('status', 'active')->get();
        return view('campaign.send_campaign.create', compact('campaigns', 'phonebookGroups'));
    }

    public function getCampaignMessage($id)
{
    $campaign = Campaign::find($id);

    if ($campaign) {
        return response()->json(['message' => $campaign->campaign_message]);
    } else {
        return response()->json(['message' => '']);
    }
}


    public function sendCampaignStore(Request $request)
    {
        $request->validate([
          'campaign_id' => 'required|integer',
          'mobile' => 'required|string',
          'send_campaign_message' => 'required|string',
          'status' => 'required|string',
        ]);
        ScheduleCampaign::create([
            'campaign_id' => $request->campaign_id,
            'mobile' => $request->mobile,
            'send_campaign_message' => $request->send_campaign_message,
            'status' => $request->status,
        ]);
        return redirect()->route('send.campaign')->with('success', 'ScheduleCampaign created successfully');

    }

    public function getPhoneNumbers($groupId)
{
    $phones = Phonebook::where('group_id', $groupId)->pluck('phone')->toArray();
    return response()->json($phones);
}


}
