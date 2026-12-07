<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Conversation;
use App\Models\Lead;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Demo data: a phone repair shop with a filled knowledge base, a few conversations
 * (with agent traces), tickets and leads, so every screen has something to show.
 *
 * Login: demo@agentdesk.test / password   (change or delete before going live)
 */
class AgentDeskSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@agentdesk.test'],
            ['name' => 'Nimal Perera', 'password' => Hash::make('password')]
        );

        $b = Business::firstOrCreate(
            ['user_id' => $user->id],
            [
                'name' => 'Lanka Phone Fix',
                'slug' => 'lanka-phone-fix',
                'agent_name' => 'Asha',
                'tagline' => 'Phone and laptop repairs in Kandy since 2016',
                'greeting' => 'Hi, I am Asha from Lanka Phone Fix. Ask about repairs, prices or pickup.',
                'tone' => 'Friendly, plain words, short answers',
                'languages' => 'English, Tamil, Sinhala',
                'brand_color' => '#2446F5',
                'escalation_email' => 'help@lankaphonefix.example',
                'starter_prompts' => ['How much is a screen repair?', 'Do you give a warranty?', 'What are your opening hours?'],
            ]
        );

        if ($b->knowledgeItems()->count() === 0) {
            $items = [
                ['Opening hours', 'We are open Monday to Saturday, 9:00 am to 6:00 pm. We are closed on Sundays and on poya days. Walk-ins are welcome, but booking ahead means no waiting.'],
                ['Screen replacement prices', 'Screen replacement starts at Rs. 8,500 for most Android phones and Rs. 18,000 for recent iPhones. Final price depends on the model. Send us the model name and we will confirm the price before we start. Original-quality panels cost more than standard ones.'],
                ['Repair warranty', 'Every repair has a 90 day warranty on the replaced part and on our workmanship. Water damage and new physical damage are not covered. Keep your repair receipt, because the warranty needs it.'],
                ['Battery replacement', 'Battery replacement takes about 45 minutes while you wait. Prices start at Rs. 3,500. We test battery health before and after, and you can see the numbers.'],
                ['Pickup and delivery', 'Free pickup and delivery within Kandy city limits for repairs above Rs. 10,000. For smaller repairs the delivery charge is Rs. 500. Outside Kandy we send parcels by courier, and the courier fee is paid by the customer.'],
                ['Repair time', 'Most screen and battery repairs are done the same day if you bring the phone before 2:00 pm. Motherboard repairs take 3 to 7 working days. We message you as soon as the phone is ready.'],
                ['Data safety', 'We do not need your passwords. For most repairs your data stays on the phone. We still recommend a backup before any repair. We never open personal photos or messages.'],
                ['Payment methods', 'We accept cash, bank transfer, and card payments at the shop. We do not take payments through links sent by chat, so please ignore messages that ask for that.'],
            ];
            foreach ($items as [$title, $body]) {
                $b->knowledgeItems()->create(['title' => $title, 'body' => $body, 'source' => 'manual']);
            }
        }

        if ($b->conversations()->count() === 0) {
            $this->conversation($b, 'ai', false, 1, [
                ['visitor', 'How much for a screen replacement on a Samsung A34?'],
                ['agent', 'Screen replacement starts at Rs. 8,500 for most Android phones. Send me the exact model and I will confirm the price before any work starts.',
                    [['step' => 'search', 'query' => 'How much for a screen replacement on a Samsung A34?', 'hits' => ['Screen replacement prices', 'Repair warranty'], 'confidence' => 0.67],
                     ['step' => 'answer', 'mode' => 'claude', 'ms' => 1840]], ['Screen replacement prices'], 0.67],
            ]);

            $this->conversation($b, 'ai', false, 3, [
                ['visitor', 'Is there a warranty after repair?'],
                ['agent', 'Yes. Every repair has a 90 day warranty on the new part and our work. Water damage and new physical damage are not covered, and you need the receipt to claim it.',
                    [['step' => 'search', 'query' => 'Is there a warranty after repair?', 'hits' => ['Repair warranty'], 'confidence' => 1.0],
                     ['step' => 'answer', 'mode' => 'claude', 'ms' => 1520]], ['Repair warranty'], 1.0],
            ]);

            $c = $this->conversation($b, 'ai', true, 4, [
                ['visitor', 'Do you repair MacBook keyboards? Mine has two keys stuck.'],
                ['agent', 'I am not sure we cover MacBook keyboards, so I have passed this to the team. Could you share your name and email so they can reply?',
                    [['step' => 'search', 'query' => 'Do you repair MacBook keyboards? Mine has two keys stuck.', 'hits' => [], 'confidence' => 0.0],
                     ['step' => 'tool', 'name' => 'create_ticket', 'detail' => 'MacBook keyboard repair enquiry'],
                     ['step' => 'answer', 'mode' => 'claude', 'ms' => 2310]], [], 0.0],
                ['visitor', 'Sure, Kavindu Silva, kavindu@example.com'],
                ['agent', 'Thank you, Kavindu. The team will email you at kavindu@example.com.',
                    [['step' => 'search', 'query' => 'Sure, Kavindu Silva, kavindu@example.com', 'hits' => [], 'confidence' => 0.0],
                     ['step' => 'tool', 'name' => 'capture_lead', 'detail' => 'Kavindu Silva'],
                     ['step' => 'answer', 'mode' => 'claude', 'ms' => 1760]], [], 0.0],
            ], 'Kavindu Silva', 'kavindu@example.com');
            Ticket::create([
                'business_id' => $b->id, 'conversation_id' => $c->id, 'subject' => 'MacBook keyboard repair enquiry',
                'summary' => 'Customer asks if we repair MacBook keyboards (two keys stuck).', 'priority' => 'normal',
                'status' => 'open', 'customer_name' => 'Kavindu Silva', 'customer_email' => 'kavindu@example.com',
            ]);
            Lead::create([
                'business_id' => $b->id, 'conversation_id' => $c->id, 'name' => 'Kavindu Silva',
                'email' => 'kavindu@example.com', 'interest' => 'MacBook keyboard repair',
            ]);

            $c2 = $this->conversation($b, 'human', true, 6, [
                ['visitor', 'My phone fell in water yesterday and will not switch on. Is it urgent?'],
                ['agent', 'Water damage can get worse with time. I have flagged this as urgent for the team. Please do not charge the phone, and bring it in as soon as you can.',
                    [['step' => 'search', 'query' => 'My phone fell in water yesterday and will not switch on', 'hits' => ['Repair warranty'], 'confidence' => 0.25],
                     ['step' => 'tool', 'name' => 'create_ticket', 'detail' => 'Water damaged phone, urgent'],
                     ['step' => 'answer', 'mode' => 'claude', 'ms' => 2050]], ['Repair warranty'], 0.25],
                ['human', 'Hi, this is Nimal from the shop. Bring it today before 6 pm and we will look at it first.'],
            ], 'Dinesh', null);
            Ticket::create([
                'business_id' => $b->id, 'conversation_id' => $c2->id, 'subject' => 'Water damaged phone, urgent',
                'summary' => 'Phone dropped in water yesterday and will not power on.', 'priority' => 'high',
                'status' => 'working', 'customer_name' => 'Dinesh',
            ]);

            $this->conversation($b, 'closed', false, 8, [
                ['visitor', 'What time do you close today?'],
                ['agent', 'We are open Monday to Saturday, 9:00 am to 6:00 pm, and closed on Sundays and poya days.',
                    [['step' => 'search', 'query' => 'What time do you close today?', 'hits' => ['Opening hours'], 'confidence' => 1.0],
                     ['step' => 'answer', 'mode' => 'claude', 'ms' => 1290]], ['Opening hours'], 1.0],
            ]);

            $this->conversation($b, 'ai', true, 10, [
                ['visitor', 'Do you buy old phones?'],
                ['agent', 'I do not have an answer on buying old phones yet, so I have passed it to the team.',
                    [['step' => 'search', 'query' => 'Do you buy old phones?', 'hits' => [], 'confidence' => 0.0],
                     ['step' => 'answer', 'mode' => 'claude', 'ms' => 1410]], [], 0.0],
            ]);
        }
    }

    private function conversation(Business $b, string $status, bool $unresolved, int $daysAgo, array $messages, ?string $name = null, ?string $email = null): Conversation
    {
        $at = now()->subDays($daysAgo)->setTime(rand(9, 17), rand(0, 59));

        $c = Conversation::create([
            'business_id' => $b->id,
            'public_id' => Str::random(32),
            'visitor_name' => $name,
            'visitor_email' => $email,
            'status' => $status,
            'unresolved' => $unresolved,
            'last_message_at' => $at,
            'created_at' => $at,
            'updated_at' => $at,
        ]);

        foreach ($messages as $i => $m) {
            $when = (clone $at)->addMinutes($i * 2);
            $c->messages()->create([
                'role' => $m[0],
                'body' => $m[1],
                'trace' => $m[2] ?? null,
                'sources' => $m[3] ?? null,
                'confidence' => $m[4] ?? null,
                'created_at' => $when,
                'updated_at' => $when,
            ]);
            $c->last_message_at = $when;
        }
        $c->save();

        return $c;
    }
}
