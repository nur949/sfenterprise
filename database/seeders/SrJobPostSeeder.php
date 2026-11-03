<?php

namespace Database\Seeders;

use App\Enums\EmploymentType;
use App\Models\JobPost;
use Illuminate\Database\Seeder;

/**
 * Client circular (2026-10-28): commission based SRs across Bangladesh. Created once, so admin edits are kept.
 *
 *   php artisan db:seed --class=SrJobPostSeeder
 */
class SrJobPostSeeder extends Seeder
{
    public function run(): void
    {
        JobPost::firstOrCreate(['slug' => 'sales-representative-sr'], [
            'title' => 'সেলস রিপ্রেজেন্টেটিভ (SR)',
            'department' => 'Sales, কমিশন ভিত্তিক',
            'location' => 'সারা বাংলাদেশ',
            'employment_type' => EmploymentType::Commission,
            'salary' => 'বেতন + কমিশন + টার্গেট ইনসেনটিভ',
            'summary' => implode("\n", [
                'সারা বাংলাদেশে কমিশন ভিত্তিক SR নিয়োগ দেওয়া হবে। নিজের এলাকায় Pollo Supreme ও Nexcell ব্যাটারি বিক্রি করে নিয়মিত আয় করুন, টার্গেট পূরণ করলে বাড়তি ইনসেনটিভ ও প্রফিট বোনাস।',
                '',
                'বিস্তারিত জানতে কল করুন 01865-016801 (সকাল ১০টা থেকে বিকেল ৫টা)। সিভি পাঠাতে পারেন sf.enterprisebty@gmail.com ঠিকানায়, অথবা নিচের ফর্মে সরাসরি আবেদন করুন।',
            ]),
            'responsibilities' => implode("\n", [
                'নিজের এলাকার ব্যাটারির দোকান, গ্যারেজ ও ইজি বাইক মালিকদের কাছে আমাদের ব্যাটারি পরিচিত করা ও অর্ডার নেওয়া',
                'নতুন ডিলার ও দোকান খুঁজে বের করা',
                'বর্তমান ডিলারদের সাথে নিয়মিত যোগাযোগ, স্টক ও পেমেন্ট ফলো-আপ করা',
                'মাসিক বিক্রয় টার্গেট পূরণ করা এবং অফিসে নিয়মিত রিপোর্ট দেওয়া',
            ]),
            'requirements' => implode("\n", [
                'শিক্ষাগত যোগ্যতা: এস এস সি / এইচ এস সি',
                'বয়স: ২৫ বছরের নিচে',
                'ইজি বাইক ব্যাটারি সম্পর্কে ধারণা থাকতে হবে',
                'পরিশ্রম করার মানসিকতা থাকতে হবে',
            ]),
            'benefits' => implode("\n", [
                'বেতন',
                'টার্গেট ইনসেনটিভ',
                'ঈদ বোনাস',
                'যাতায়াত খরচ',
                'মোবাইল বিল',
                'প্রফিট বোনাস',
            ]),
            'is_active' => true,
        ]);
    }
}
