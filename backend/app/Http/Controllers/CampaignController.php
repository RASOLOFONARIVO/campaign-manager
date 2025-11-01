<?php

namespace App\Http\Controllers;

use App\Models\Campaign;
use App\Models\Customer;
use App\Models\CampaignMessage;
use Illuminate\Http\Request;
use App\Jobs\SendCampaignJob;
use Carbon\Carbon;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CampaignController extends Controller
{
    public function index(Request $r)
    {
        $perPage = $r->query('per_page', 10);
        return Campaign::with(['user'])->withCount('messages')->paginate($perPage);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string',
            'message' => 'required|string',
            'tags' => 'nullable|array'
        ]);
        $data['user_id'] = Auth::user()->id;
        $data['status'] = isset($data['scheduled_at']) ? 'scheduled' : 'draft';
        DB::beginTransaction();
        try{
            $campaign = Campaign::create($data);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Erreur lors de la création de la campagne.'], 500);
        }
        
        SendCampaignJob::dispatch($campaign->id, $data['tags'] ?? []);
        
        return response()->json($campaign, 201);
    }

    public function show($id)
    {
        $campaign = Campaign::with(['user', 'messages' => fn($q) => $q->with(['customer'])])->findOrFail($id);

        return response()->json(['campaign' => $campaign]);
    }

    public function stats()
    {
        $stats = CampaignMessage::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        return response()->json(['stats' => $stats]);
    }
}
