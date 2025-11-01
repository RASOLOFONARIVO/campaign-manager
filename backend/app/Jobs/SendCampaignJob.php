<?php

namespace App\Jobs;

use App\Models\Campaign;
use App\Models\Customer;
use App\Models\CampaignMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendCampaignJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $campaignId;
    protected $tags;

    public function __construct($campaignId, $tags = [])
    {
        $this->campaignId = $campaignId;
        $this->tags = $tags;
    }

    public function handle()
    {
        $campaign = Campaign::find($this->campaignId);
        if (!$campaign) return;

        $campaign->update(['status' => 'sending']);

        foreach ($this->tags as $tagData) {
            $customerIds = $tagData['customer_ids'] ?? [];
            $customers = Customer::whereIn('id', $customerIds)->get();
            foreach ($customers as $customer) {
                CampaignMessage::create([
                    'campaign_id' => $campaign->id,
                    'customer_id' => $customer->id,
                    'status' => 'pending',
                    'sent_at' => now(),
                    'delivered_at' => null
                ]);
                $customer->update([
                    'tags' => collect($customer->tags)->push($tagData['tag'])->unique()->values()->all()
                ]);
                // Simuler l'envoi WhatsApp
                Log::info("Message envoyé à {$customer->phone} pour campagne {$campaign->name}");

                // Délai aléatoire 1-3 sec
                sleep(rand(1, 3));
            }
        }
        Log::info("Campagne {$campaign->name} terminée.");
        $campaign->update(['status' => 'completed']);
    }
}
