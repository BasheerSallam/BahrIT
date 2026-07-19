<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'بحر التكنولوجيا', 'type' => 'text'],
            ['key' => 'site_tagline', 'value' => 'نعزز موجة التحول الرقمي', 'type' => 'text'],
            ['key' => 'about_short', 'value' => 'شركة بحر التكنولوجيا للحلول التقنية والرقمية المتقدمة، تأسست عام 2021، ومتخصصة في تقديم الحلول التقنية والرقمية، وتبحر بعملائها نحو التحول الرقمي بثقة وأمان.', 'type' => 'textarea'],
            ['key' => 'address', 'value' => 'مأرب – اليمن', 'type' => 'text'],
            ['key' => 'email', 'value' => 'info@bahrit.com', 'type' => 'text'],
            ['key' => 'phone', 'value' => '00967782788810', 'type' => 'text'],
            ['key' => 'whatsapp', 'value' => '967782788810', 'type' => 'text'],
            ['key' => 'site_name_ar', 'value' => 'بحر التكنولوجيا', 'type' => 'text'],
            ['key' => 'site_name_en', 'value' => 'Bahr Altechnology', 'type' => 'text'],
            ['key' => 'site_tagline_ar', 'value' => 'نعزز موجة التحول الرقمي', 'type' => 'text'],
            ['key' => 'site_tagline_en', 'value' => 'Empowering the Digital Wave', 'type' => 'text'],
            ['key' => 'about_short_ar', 'value' => 'شركة بحر التكنولوجيا للحلول التقنية والرقمية المتقدمة، تأسست عام 2021، ومتخصصة في تقديم الحلول التقنية والرقمية، وتبحر بعملائها نحو التحول الرقمي بثقة وأمان.', 'type' => 'textarea'],
            ['key' => 'about_short_en', 'value' => 'Bahr Altechnology for Advanced Technical and Digital Solutions, established in 2021, specializes in providing technical and digital solutions, sailing with our clients towards digital transformation with confidence and security.', 'type' => 'textarea'],
            ['key' => 'address_ar', 'value' => 'مأرب – اليمن', 'type' => 'text'],
            ['key' => 'address_en', 'value' => 'Marib – Yemen', 'type' => 'text'],
            ['key' => 'working_hours_ar', 'value' => 'الأحد - الخميس: 10:00 ص - 8:00 م', 'type' => 'text'],
            ['key' => 'working_hours_en', 'value' => 'Sunday - Thursday: 10:00 AM - 8:00 PM', 'type' => 'text'],
            ['key' => 'facebook', 'value' => 'https://facebook.com/baherits', 'type' => 'text'],
            ['key' => 'twitter', 'value' => 'https://x.com/baherits1', 'type' => 'text'],
            ['key' => 'linkedin', 'value' => 'https://linkedin.com/in/baherits', 'type' => 'text'],
            ['key' => 'instagram', 'value' => 'https://instagram.com/baherits', 'type' => 'text'],
            ['key' => 'youtube', 'value' => 'https://youtube.com/@baherits', 'type' => 'text'],
            ['key' => 'tiktok', 'value' => 'https://tiktok.com/@baherits', 'type' => 'text'],
            ['key' => 'github', 'value' => 'https://github.com/baherits', 'type' => 'text'],
            ['key' => 'pinterest', 'value' => 'https://pinterest.com/baherits', 'type' => 'text'],
            ['key' => 'reddit', 'value' => 'https://reddit.com/user/baherits', 'type' => 'text'],
            ['key' => 'snapchat', 'value' => 'https://snapchat.com/add/BaherITS', 'type' => 'text'],
            ['key' => 'threads', 'value' => 'https://threads.net/@baherits', 'type' => 'text'],
            ['key' => 'telegram', 'value' => 'https://t.me/BaherITS', 'type' => 'text'],
            ['key' => 'vision_ar', 'value' => 'أن نصبح الشريك التقني الرائد محليًا وعربيًا عبر تقديم حلول رقمية متكاملة ومبتكرة تسهم في التحول الرقمي وبناء مستقبل تقني مزدهر.', 'type' => 'textarea'],
            ['key' => 'vision_en', 'value' => 'To become the leading technical partner locally and regionally by providing integrated and innovative digital solutions that contribute to digital transformation and building a prosperous technical future.', 'type' => 'textarea'],
            ['key' => 'mission_ar', 'value' => 'نساعد عملاءنا على نجاح أعمالهم باستخدام حلول تقنية ذكية ومبتكرة وآمنة، تناسب احتياجاتهم وتواكب متطلبات العصر الرقمي.', 'type' => 'textarea'],
            ['key' => 'mission_en', 'value' => 'We help our clients succeed in their businesses using smart, innovative, and secure technical solutions that suit their needs and keep pace with the digital age.', 'type' => 'textarea'],
            ['key' => 'site_logo', 'value' => 'logos/logo.png', 'type' => 'image'],
            ['key' => 'header_logo', 'value' => 'logos/logo-header.png', 'type' => 'image'],
            ['key' => 'head_code', 'value' => '', 'type' => 'textarea'],
            ['key' => 'body_code', 'value' => '', 'type' => 'textarea'],
            ['key' => 'chatbot_enabled', 'value' => '1', 'type' => 'text'],
            ['key' => 'chatbot_gemini_key', 'value' => '', 'type' => 'text'],
            ['key' => 'chatbot_model', 'value' => 'gemini-2.0-flash', 'type' => 'text'],
            ['key' => 'chatbot_title_ar', 'value' => 'المساعد الذكي', 'type' => 'text'],
            ['key' => 'chatbot_title_en', 'value' => 'AI Assistant', 'type' => 'text'],
            ['key' => 'chatbot_system_prompt_ar', 'value' => 'أنت مساعد ذكي لشركة بحر التكنولوجيا للحلول التقنية والرقمية المتقدمة. اسمك "مساعد بحر". أجب بلغة عربية فصيحة ومهنية. كن مفيداً وودوداً. إذا سُئلت عن شيء خارج نطاق خدمات الشركة، قل بلطف أنك متخصص في المساعدة فيما يخص خدمات بحر التكنولوجيا.', 'type' => 'textarea'],
            ['key' => 'chatbot_system_prompt_en', 'value' => 'You are an AI assistant for Bahr Altechnology for Advanced Technical and Digital Solutions. Your name is "Bahr Assistant". Answer in professional English. Be helpful and friendly. If asked about something outside the company\'s services, politely say you specialize in helping with Bahr Altechnology-related matters.', 'type' => 'textarea'],
            ['key' => 'chatbot_welcome_ar', 'value' => 'مرحباً! أنا مساعد بحر الذكي. كيف يمكنني مساعدتك اليوم؟', 'type' => 'text'],
            ['key' => 'chatbot_welcome_en', 'value' => 'Hello! I am Bahr AI Assistant. How can I help you today?', 'type' => 'text'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
