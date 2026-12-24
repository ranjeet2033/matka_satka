<?php

namespace Database\Seeders;

use App\Models\LudoSetting;
use App\Models\MatkaTip;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class MatkaDynamicContentSeeder extends Seeder
{
    public function run(): void
    {
        $today = Carbon::today();

        // Enable UPI & Payment Settings by default
        $paymentDefaults = [
            'upi_deposits_enabled' => 'on',
            'upi_id' => 'goldenmorning@upi',
            'upi_name' => 'Golden Morning Matka',
            'upi_min_deposit' => '100',
            'upi_max_deposit' => '50000',
            'min_withdrawal_amount' => '100',
            'max_withdrawal_amount' => '50000',
        ];
        foreach ($paymentDefaults as $key => $val) {
            if (LudoSetting::get($key) === null) {
                LudoSetting::set($key, $val);
            }
        }

        if (!MatkaTip::where('tip_type', 'site_settings')->exists()) {
            MatkaTip::create([
                'tip_type' => 'site_settings',
                'title' => 'Golden Mumbai Morning Site Settings',
                'tip_date' => $today,
                'payload' => [
                    'site_name' => 'GOLDEN MUMBAI MORNING',
                    'hero_word_left' => 'GOLDEN MUMBAI',
                    'hero_word_right' => 'MORNING',
                    'logo_url' => null,
                    'whatsapp_url' => 'https://wa.me/919999999999',
                    'telegram_url' => 'https://t.me/goldenmorningmatka',
                    'instagram_url' => 'https://instagram.com/goldenmorningmatka',
                    'youtube_url' => 'https://youtube.com/@goldenmorningmatka',
                    'facebook_url' => 'https://facebook.com/goldenmorningmatka',
                    'support_email' => 'support@goldenmorning.in',
                    'notice_text' => 'अपनी साइट या मार्केट का रिज़ल्ट पब्लिश करवाने के लिए एडमिन से संपर्क करें।',
                    'footer_text' => 'Disclaimer: Golden Morning provides live Matka results, historical Jodi/Panel charts, and mathematical guessing archives for informational & entertainment purposes.',
                ],
                'sort_order' => 1,
                'is_active' => true,
            ]);
        }

        if (!MatkaTip::where('tip_type', 'vip_plans')->exists()) {
            MatkaTip::create([
                'tip_type' => 'vip_plans',
                'title' => 'VIP Membership Plans',
                'tip_date' => $today,
                'payload' => [
                    'plans' => [
                        ['name' => 'Trial Plan', 'price' => '₹500', 'desc' => '1 Game Leak Tip'],
                        ['name' => 'Daily Plan', 'price' => '₹2,500', 'desc' => 'All Markets (1 Day)'],
                        ['name' => 'Weekly Plan', 'price' => '₹5,500', 'desc' => 'Early Tips (7 Days)'],
                        ['name' => 'Monthly Plan', 'price' => '₹11,500', 'desc' => 'Full VIP Access (30 Days)'],
                    ],
                ],
                'sort_order' => 1,
                'is_active' => true,
            ]);
        }

        if (!MatkaTip::where('tip_type', 'faq')->exists()) {
            $faqs = [
                ['Golden Morning Matka पर लाइव रिज़ल्ट कैसे देखें?', 'होमपेज पर ऊपर Live Updates बैनर और नीचे Mumbai/Delhi मार्केट कार्ड्स अपने आप अपडेट होते रहते हैं। आप दाईं तरफ के REFRESH बटन से भी तुरंत अपडेट कर सकते हैं।'],
                ['Jodi और Panel Chart कहाँ मिलेगा?', 'हर मार्केट कार्ड पर "Chart" बटन दिया गया है। उस पर क्लिक करके आप उस मार्केट का पूरा Mon–Sat Panel और Jodi चार्ट देख सकते हैं।'],
                ['Open Patti से Open Ank कैसे निकलता है?', '3-डिजिट पन्ना के तीनों अंकों को जोड़ने पर जो इकाई अंक (Last Digit) आता है, वही Open Ank होता है। जैसे 160 = 1+6+0 = 7।'],
                ['क्या मैं Guessing Forum में अपनी गेम पोस्ट कर सकता हूँ?', 'हाँ! Sign Up या Sign In करके आप Guessing Forum में किसी भी मार्केट के लिए अपना Open, Jodi और Patti पोस्ट कर सकते हैं।'],
            ];
            foreach ($faqs as $idx => $faq) {
                MatkaTip::create([
                    'tip_type' => 'faq',
                    'title' => $faq[0],
                    'tip_date' => $today,
                    'payload' => ['question' => $faq[0], 'answer' => $faq[1]],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);
            }
        }
    }
}
