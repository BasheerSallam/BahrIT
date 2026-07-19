<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::truncate();

        $services = [
            [
                'name' => ['ar' => 'تصميم وتطوير المواقع الإلكترونية', 'en' => 'Website Design & Development'],
                'description' => ['ar' => 'نصمم ونطور مواقع إلكترونية احترافية متجاوبة مع جميع الأجهزة، باستخدام أحدث التقنيات لضمان تجربة مستخدم متميزة وأداء عالي. نوفر حلولاً مخصصة تناسب هوية علامتك التجارية وتحقق أهدافك الرقمية.', 'en' => 'We design and develop professional responsive websites using the latest technologies to ensure an exceptional user experience and high performance. We provide customized solutions that fit your brand identity and achieve your digital goals.'],
                'slug' => ['ar' => 'تصميم-وتطوير-المواقع-الإلكترونية', 'en' => 'website-design-development'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>',
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'name' => ['ar' => 'تصميم وتطوير الأنظمة المخصصة', 'en' => 'Custom Systems Design & Development'],
                'description' => ['ar' => 'نبني أنظمة مخصصة تلبي احتياجات عملك الفريدة، من أنظمة إدارة المحتوى إلى حلول المؤسسات المتكاملة. نستخدم أحدث الأطر البرمجية لتقديم أنظمة آمنة وقابلة للتطوير.', 'en' => 'We build custom systems that meet your unique business needs, from content management systems to integrated enterprise solutions. We use the latest frameworks to deliver secure, scalable systems.'],
                'slug' => ['ar' => 'تصميم-وتطوير-الأنظمة-المخصصة', 'en' => 'custom-systems-development'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>',
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'name' => ['ar' => 'تطوير تطبيقات الهواتف الذكية', 'en' => 'Mobile App Development'],
                'description' => ['ar' => 'نطور تطبيقات جوال أصلية ومتعددة المنصات لأجهزة iOS وAndroid، بتصميم عصري وأداء سريع. نركز على تجربة المستخدم ونقدم حلولاً مبتكرة تغطي مختلف القطاعات.', 'en' => 'We develop native and cross-platform mobile applications for iOS and Android, with modern design and fast performance. We focus on user experience and deliver innovative solutions across various sectors.'],
                'slug' => ['ar' => 'تطوير-تطبيقات-الهواتف-الذكية', 'en' => 'mobile-app-development'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>',
                'sort_order' => 3,
                'is_featured' => true,
            ],
            [
                'name' => ['ar' => 'حجز النطاقات واستضافة البريد الإلكتروني', 'en' => 'Domain Registration & Email Hosting'],
                'description' => ['ar' => 'نوفر خدمات حجز النطاقات بأنواعها واستضافة البريد الإلكتروني الاحترافي بأسعار تنافسية. نضمن لك أمان واستقرار اسم نطاقك مع دعم فني متكامل.', 'en' => 'We provide domain registration services and professional email hosting at competitive prices. We ensure the security and stability of your domain name with comprehensive technical support.'],
                'slug' => ['ar' => 'حجز-النطاقات-واستضافة-البريد', 'en' => 'domain-email-hosting'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9"/></svg>',
                'sort_order' => 4,
                'is_featured' => false,
            ],
            [
                'name' => ['ar' => 'تحسين محركات البحث (SEO)', 'en' => 'Search Engine Optimization (SEO)'],
                'description' => ['ar' => 'نساعدك في تحسين ظهور موقعك في محركات البحث من خلال استراتيجيات SEO متكاملة تشمل تحسين المحتوى والتقنيات وبناء الروابط، لزيادة الزوار المؤهلين لموقعك.', 'en' => 'We help improve your website visibility in search engines through comprehensive SEO strategies including content optimization, technical SEO, and link building to increase qualified traffic to your site.'],
                'slug' => ['ar' => 'تحسين-محركات-البحث', 'en' => 'search-engine-optimization'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>',
                'sort_order' => 5,
                'is_featured' => true,
            ],
            [
                'name' => ['ar' => 'إدارة وأتمتة وسائل التواصل الاجتماعي', 'en' => 'Social Media Management & Automation'],
                'description' => ['ar' => 'ندير حساباتك على منصات التواصل الاجتماعي باحترافية، ونقدم حلول أتمتة متقدمة لزيادة التفاعل والوصول. نخطط وننفذ استراتيجيات محتوى مخصصة تنمي علامتك التجارية.', 'en' => 'We professionally manage your social media accounts and provide advanced automation solutions to increase engagement and reach. We plan and execute customized content strategies to grow your brand.'],
                'slug' => ['ar' => 'إدارة-وأتمتة-التواصل-الاجتماعي', 'en' => 'social-media-management'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>',
                'sort_order' => 6,
                'is_featured' => false,
            ],
            [
                'name' => ['ar' => 'إدارة المتاجر الإلكترونية', 'en' => 'E-commerce Management'],
                'description' => ['ar' => 'نقدم خدمات شاملة لإدارة متجرك الإلكتروني من التصميم والتطوير إلى إدارة المنتجات والمخزون والشحن، مع تحليل الأداء لزيادة المبيعات وتحقيق النمو المستدام.', 'en' => 'We offer comprehensive e-commerce management services from design and development to product management, inventory, and shipping, with performance analysis to increase sales and achieve sustainable growth.'],
                'slug' => ['ar' => 'إدارة-المتاجر-الإلكترونية', 'en' => 'ecommerce-management'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>',
                'sort_order' => 7,
                'is_featured' => true,
            ],
            [
                'name' => ['ar' => 'إدارة الشبكات والأمن السيبراني', 'en' => 'Network Management & Cybersecurity'],
                'description' => ['ar' => 'نوفر حلول متكاملة لإدارة الشبكات وحماية البنية التحتية التقنية من التهديدات الإلكترونية. نشمل خدمات الاختراق الأخلاقي، جدران الحماية، التشفير، والمراقبة المستمرة.', 'en' => 'We provide integrated solutions for network management and protecting technical infrastructure from cyber threats. Services include ethical hacking, firewalls, encryption, and continuous monitoring.'],
                'slug' => ['ar' => 'إدارة-الشبكات-والأمن-السيبراني', 'en' => 'network-management-cybersecurity'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>',
                'sort_order' => 8,
                'is_featured' => true,
            ],
            [
                'name' => ['ar' => 'التسويق الرقمي وإدارة الحملات الإعلانية', 'en' => 'Digital Marketing & Ad Campaign Management'],
                'description' => ['ar' => 'نخطط وندير حملات إعلانية رقمية على منصات متعددة مثل Google Ads وFacebook Ads، مع استهداف دقيق وتحليل مستمر للأداء لتحقيق أعلى عائد على الاستثمار.', 'en' => 'We plan and manage digital ad campaigns across multiple platforms including Google Ads and Facebook Ads, with precise targeting and continuous performance analysis to achieve the highest return on investment.'],
                'slug' => ['ar' => 'التسويق-الرقمي-والحملات-الإعلانية', 'en' => 'digital-marketing-ad-campaigns'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>',
                'sort_order' => 9,
                'is_featured' => false,
            ],
            [
                'name' => ['ar' => 'الدعم التقني وحلول تكنولوجيا المعلومات', 'en' => 'Technical Support & IT Solutions'],
                'description' => ['ar' => 'نقدم خدمات الدعم التقني الشاملة للشركات والمؤسسات، بما في ذلك صيانة الأجهزة، إدارة الخوادم، حلول التخزين السحابي، واستعادة البيانات، مع فريق دعم فني متاح على مدار الساعة.', 'en' => 'We provide comprehensive technical support services for companies and institutions, including hardware maintenance, server management, cloud storage solutions, and data recovery, with a 24/7 technical support team.'],
                'slug' => ['ar' => 'الدعم-التقني-وحلول-تقنية-المعلومات', 'en' => 'technical-support-it-solutions'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636a9 9 0 11-12.728 0M12 2v7m-3 3h6"/></svg>',
                'sort_order' => 10,
                'is_featured' => true,
            ],
            [
                'name' => ['ar' => 'عمل دورات تقنية مخصصة', 'en' => 'Custom Technical Training'],
                'description' => ['ar' => 'نقدم دورات تدريبية تقنية مخصصة حسب احتياج فريق عملك، في مجالات البرمجة، الأمن السيبراني، تحليل البيانات، إدارة المشاريع التقنية، وغيرها من المهارات الرقمية المتقدمة.', 'en' => 'We offer customized technical training courses tailored to your team needs, in programming, cybersecurity, data analysis, technical project management, and other advanced digital skills.'],
                'slug' => ['ar' => 'دورات-تقنية-مخصصة', 'en' => 'custom-technical-training'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>',
                'sort_order' => 11,
                'is_featured' => false,
            ],
            [
                'name' => ['ar' => 'أنظمة الأمن والمنازل الذكية والذكاء الاصطناعي', 'en' => 'Security Systems, Smart Homes & AI'],
                'description' => ['ar' => 'نقدم حلولاً متكاملة لأنظمة الأمن الذكية والمنازل الذكية، بالإضافة إلى تطبيقات الذكاء الاصطناعي المخصصة. نشمل أنظمة المراقبة، التحكم الذكي، تحليل البيانات الضخمة، وتعليم الآلة.', 'en' => 'We provide integrated solutions for smart security systems and smart homes, in addition to custom artificial intelligence applications. Including surveillance systems, smart control, big data analytics, and machine learning.'],
                'slug' => ['ar' => 'أنظمة-الأمن-والمنازل-الذكية', 'en' => 'security-smart-homes-ai'],
                'icon' => '<svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>',
                'sort_order' => 12,
                'is_featured' => true,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
