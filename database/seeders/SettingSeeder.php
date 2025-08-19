<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

          Setting::truncate();

        Setting::create([
            'about_us'         => 'مبادرة "زيرو تسوس أسنان" هي برنامج توعوي شامل يهدف لنشر الوعي الصحي السليم للعناية بالأسنان والوقاية من التسوس منذ الطفولة المبكرة وحتى مراحل العمر المتقدمة.
نقدم محتوى علمي موثوق بأسلوب مبسط وجذاب من خلال تطبيقنا ومنصاتنا الرقمية، ونعمل على تنظيم حملات توعوية ميدانية بالتعاون مع المؤسسات التعليمية والصحية.',
            'about_us_image'   => 'assets/about.jpeg',
            'join_team_link'   => 'https://docs.google.com/forms/d/e/1FAIpQLScb_Z4J1J9cPeE9-XyR2hb_DU2W_s6OPDW9M7AjqYVh4ezBJg/viewform',
            'app_android_link' => 'https://play.google.com/store/apps/details?id=com.mormdn.dentalDinar&utm_source=emea_Med',
            'app_android_image' => 'assets/image1.webp',
            'app_ios_link'     => 'https://apps.apple.com/tr/app/dental-dinar/id6738743722',
            'app_ios_image'    => 'assets/image2.webp',
            'email'            => 'info@zero-caries.com',
            'phone'            => '+905319508522',
            'facebook'         => 'https://web.facebook.com/profile.php?id=61566827234110&_rdc=1&_rdr#',
            'instagram'        => 'https://www.instagram.com/lavaneers1/',
            'twitter'          => 'https://x.com/Lavaneers7',
            'youtube'          => 'https://www.youtube.com/@lavaneers-b3y',
        ]);
    }
}
