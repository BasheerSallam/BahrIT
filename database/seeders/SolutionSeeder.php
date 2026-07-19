<?php

namespace Database\Seeders;

use App\Models\Solution;
use Illuminate\Database\Seeder;

class SolutionSeeder extends Seeder
{
    public function run(): void
    {
        $solutions = [
            [
                'name' => ['ar' => 'أنظمة إدارة المؤسسات ERP', 'en' => 'Enterprise Resource Planning'],
                'description' => ['ar' => 'حلول متكاملة لإدارة موارد المؤسسات تشمل المحاسبة والموارد البشرية وسلسلة التوريد والمخزون والمبيعات، مع تقارير دقيقة تدعم اتخاذ القرار.', 'en' => 'Integrated ERP solutions covering accounting, HR, supply chain, inventory, and sales — with accurate reporting for better decision-making.'],
                'slug' => ['ar' => 'أنظمة-إدارة-المؤسسات', 'en' => 'enterprise-resource-planning'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>',
                'sort_order' => 1,
            ],
            [
                'name' => ['ar' => 'التجارة الإلكترونية', 'en' => 'E-Commerce Solutions'],
                'description' => ['ar' => 'منصات تجارة إلكترونية متطورة مع أنظمة دفع متعددة، إدارة المخزون، تتبع الشحنات، وتحليلات الأداء لتنمية مبيعاتك.', 'en' => 'Advanced e-commerce platforms with multi-payment gateways, inventory management, shipment tracking, and performance analytics to grow your sales.'],
                'slug' => ['ar' => 'التجارة-الإلكترونية', 'en' => 'e-commerce'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>',
                'sort_order' => 2,
            ],
            [
                'name' => ['ar' => 'تطبيقات الجوال', 'en' => 'Mobile Applications'],
                'description' => ['ar' => 'تطبيقات جوال احترافية لنظامي iOS و Android بتقنيات Flutter و React Native مع تجربة مستخدم سلسة وأداء عالي.', 'en' => 'Professional mobile apps for iOS and Android using Flutter and React Native, with seamless UX and high performance.'],
                'slug' => ['ar' => 'تطبيقات-الجوال', 'en' => 'mobile-applications'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>',
                'sort_order' => 3,
            ],
            [
                'name' => ['ar' => 'استضافة وحوسبة سحابية', 'en' => 'Cloud Hosting'],
                'description' => ['ar' => 'خدمات استضافة وحوسبة سحابية موثوقة وآمنة مع دعم فني متواصل، قابلية توسع عالية، ونسخ احتياطي تلقائي.', 'en' => 'Reliable and secure cloud hosting services with 24/7 support, high scalability, and automatic backups.'],
                'slug' => ['ar' => 'استضافة-وحوسبة-سحابية', 'en' => 'cloud-hosting'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>',
                'sort_order' => 4,
            ],
            [
                'name' => ['ar' => 'الأمن السيبراني', 'en' => 'Cybersecurity'],
                'description' => ['ar' => 'حلول أمن سيبراني متكاملة تشمل اختبار الاختراق، جدران الحماية، التشفير، ومراقبة التهديدات لحماية أصولك الرقمية.', 'en' => 'Integrated cybersecurity solutions including penetration testing, firewalls, encryption, and threat monitoring to protect your digital assets.'],
                'slug' => ['ar' => 'الأمن-السيبراني', 'en' => 'cybersecurity'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>',
                'sort_order' => 5,
            ],
            [
                'name' => ['ar' => 'الذكاء الاصطناعي', 'en' => 'Artificial Intelligence'],
                'description' => ['ar' => 'حلول ذكاء اصطناعي مخصصة تشمل تحليل البيانات الضخمة، تعلم الآلة، Chatbots الذكية، وأتمتة العمليات لتعزيز كفاءة أعمالك.', 'en' => 'Custom AI solutions including big data analytics, machine learning, intelligent chatbots, and process automation to enhance business efficiency.'],
                'slug' => ['ar' => 'الذكاء-الاصطناعي', 'en' => 'artificial-intelligence'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9V3m0 12v6m-6-6h12M3 12h6m6 0h6"/></svg>',
                'sort_order' => 6,
            ],
        ];

        foreach ($solutions as $solution) {
            Solution::create($solution);
        }
    }
}
