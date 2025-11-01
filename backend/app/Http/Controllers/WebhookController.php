<?php

namespace App\Http\Controllers;

use App\Models\CampaignMessage;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function whatsapp(Request $request)
    {
        $data = $request->validate([
            'campaign_message_id' => 'required|integer|exists:campaign_messages,id',
            'status' => 'required|string|in:delivered,failed',
        ]);

        $message = CampaignMessage::find($data['campaign_message_id']);

        $message->update([
            'status' => $data['status'],
            'delivered_at' => $data['status'] === 'delivered' ? now() : null,
        ]);

        Log::info("Webhook simulé reçu pour message {$message->id}: {$data['status']}");

        return response()->json(['success' => true]);
    }
}
