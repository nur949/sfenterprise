<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * Client instructions (2026-10-28): first charge and daily care for the Nexcell easy bike and Mishuk batteries,
 * kept in the product's usage guide ("ব্যবহারবিধি" tab). Re-running is safe and keeps a guide the admin edited.
 *
 *   php artisan db:seed --class=NexcellUsageSeeder
 */
class NexcellUsageSeeder extends Seeder
{
    private const SLUGS = ['nexcell-6-dga-12v-235', 'nexcell-mishuk'];

    private const USAGE = '<h3 lang="bn">ব্যবহারবিধি: প্রথমবার চার্জ</h3>'
        .'<ol lang="bn">'
        .'<li>ব্যাটারিতে অবশ্যই <strong>১.২৮০ গ্রাভিটির এসিড</strong> দিতে হবে।</li>'
        .'<li>এরপর একটানা <strong>১২ ঘণ্টা</strong> চার্জ দিন।</li>'
        .'<li>২ ঘণ্টা রেখে ঠান্ডা করুন, তারপর আবার একটানা ১২ ঘণ্টা চার্জ দিন।</li>'
        .'<li>আবারও ২ ঘণ্টা ঠান্ডা করে একটানা ১২ ঘণ্টা চার্জ দিন।</li>'
        .'<li>এসিড গ্রাভিটি <strong>১.৩০০</strong> উঠেছে কিনা মেপে দেখুন।</li>'
        .'<li>ব্যাটারি ঠান্ডা হলে তারপর ব্যবহার শুরু করুন।</li>'
        .'</ol>'
        .'<h3 lang="bn">প্রতিদিনের ব্যবহার</h3>'
        .'<ul lang="bn">'
        .'<li>প্রতিদিন ফুল চার্জ করে তারপর গাড়ি চালাবেন।</li>'
        .'<li>প্রথম ১৫ দিন অল্প অল্প চালাবেন, এতে ব্যাটারির লাইফটাইম বেশি পাবেন।</li>'
        .'<li>পানির লেভেল কমে গেলে বাজার থেকে কেনা <strong>ডি-মিনারেল ওয়াটার</strong> দিন।</li>'
        .'</ul>'
        .'<p class="prose-warn" lang="bn"><strong>সতর্কতা: ব্যাটারিতে দ্বিতীয়বার কখনও এসিড দেবেন না।</strong> পানি কমলে শুধু ডি-মিনারেল ওয়াটার দিন।</p>';

    public function run(): void
    {
        Product::whereIn('slug', self::SLUGS)->get()->each(function (Product $product) {
            // The steps now live in their own "ব্যবহারবিধি" tab: take them out of the description if an
            // earlier run put them there, and fill the usage guide unless the admin already wrote one.
            $product->description = str_replace(self::USAGE, '', (string) $product->description);
            if (trim((string) $product->usage_guide) === '') {
                $product->usage_guide = str_replace('ব্যবহারবিধি: প্রথমবার চার্জ', 'প্রথমবার চার্জ', self::USAGE);
            }
            $product->save();
        });
    }
}
