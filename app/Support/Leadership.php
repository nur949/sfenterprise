<?php

namespace App\Support;

/**
 * Leadership messages (Chairman, MD, GM) stored in settings, with demo defaults
 * until the client fills them in from Admin > Site Settings > Leadership Messages.
 */
class Leadership
{
    // Client's choice: the Managing Director's message opens first, then the Chairman's.
    public const ROLES = ['md', 'chairman', 'gm'];

    private const DEFAULTS = [
        'chairman' => [
            'label' => 'Chairman',
            'name' => 'Md. Shahidul Islam',
            'photo' => 'images/sf/leaders/chairman-photo.jpg',
            'title' => 'Chairman, SF Enterprise',
            'quote' => 'A battery is a promise of power when it is needed most. We only put our name on batteries that keep that promise.',
            'message' => "When we started SF Enterprise in Arambagh, the idea was simple: people in Bangladesh deserve batteries that last through load shedding, long drives and long working days, and a seller who stands behind them.\n\nThat is why we chose to market Pollo Supreme and Nexcell. Every model we sell carries a printed warranty, and every claim is handled by our own team, not passed from shop to shop.\n\nOur dealers, mechanics and installers are the backbone of this business. We will keep supplying them with fresh, dry charged stock at fair prices, and we will keep listening to the customers who use our batteries every day.\n\nThank you for trusting SF Enterprise.",
        ],
        'md' => [
            'label' => 'Managing Director',
            'name' => 'Md Suzahul Haque Mia Foysal',
            'photo' => 'images/sf/leaders/md-foysal.jpg',
            'title' => 'Managing Director, SF Enterprise',
            'quote' => 'Our job does not end when a battery leaves the warehouse. It ends when the customer has the backup or starting power they paid for.',
            'message' => "Every day our team matches batteries to real needs: an IPS in a Dhaka flat, a jeep in Chattogram, a solar system in a village, an easy bike that runs from morning to night.\n\nWe keep the range focused on capacities that work for these jobs, from 45Ah car batteries to 230Ah tall tubular IPS batteries, and we explain the difference honestly so nobody pays for more than they need.\n\nThis year we are improving delivery across the country, making warranty claims faster and giving our dealers better tools to order and track stock. If something is not right with your battery, call us. We want to hear it.",
        ],
        'gm' => [
            'label' => 'General Manager',
            'name' => 'Eng. Md Zahirul Islam',
            'photo' => 'images/sf/leaders/gm-zahirul.jpg',
            'title' => 'General Manager, SF Enterprise',
            'quote' => 'Fresh stock, correct advice and quick support. That is what we check every single day.',
            'message' => "My team looks after the daily work: receiving stock, keeping batteries dry charged until they are sold, packing orders and making sure each one reaches the right address.\n\nBefore an order is confirmed we call the customer to check the model against their IPS, vehicle or solar setup. It takes a few minutes, and it saves a lot of trouble later.\n\nFor dealers we keep regular stock of the fast moving models and clear delivery schedules. For warranty, bring the battery and the invoice, and we will test it and sort it out quickly.\n\nWe are always reachable on our hotline during business hours.",
        ],
    ];

    /** @return array<string, array{label:string,name:string,title:string,quote:string,message:string,photo:string,lang:string}> */
    public static function all(): array
    {
        $out = [];
        foreach (self::ROLES as $role) {
            $d = self::DEFAULTS[$role];
            $message = setting("leader_{$role}_message") ?: $d['message'];
            $out[$role] = [
                'label' => $d['label'],
                'name' => setting("leader_{$role}_name") ?: $d['name'],
                'title' => setting("leader_{$role}_title") ?: $d['title'],
                'quote' => setting("leader_{$role}_quote") ?: $d['quote'],
                'message' => $message,
                'photo' => asset(setting("leader_{$role}_photo") ?: ($d['photo'] ?? "images/sf/leaders/{$role}.jpg")),
                // Messages written in Bangla get lang="bn" so they use the Bangla font settings.
                'lang' => preg_match('/\p{Bengali}/u', $message) ? 'bn' : 'en',
            ];
        }

        return $out;
    }

    public static function enabled(): bool
    {
        return setting('leaders_enabled', '1') === '1';
    }

    /** Settings keys the admin form saves as plain text. */
    public static function textKeys(): array
    {
        $keys = ['leaders_enabled', 'leaders_heading'];
        foreach (self::ROLES as $role) {
            foreach (['name', 'title', 'quote', 'message'] as $field) {
                $keys[] = "leader_{$role}_{$field}";
            }
        }

        return $keys;
    }
}
