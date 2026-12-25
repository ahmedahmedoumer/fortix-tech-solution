<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\JobOpening;
use App\Models\NavigationItem;
use App\Models\NewsItem;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class WebsiteSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();
        $this->seedNavigation();
        $this->seedServices();
        $this->seedProducts();
        $this->seedAnnouncements();
        $this->seedPromotions();
        $this->seedNews();
        $this->seedJobs();
    }

    private function seedSettings(): void
    {
        $settings = [
            ['group' => 'general', 'key' => 'company_name', 'value' => 'Fortix Tech Solutions', 'type' => 'text', 'label' => 'Company Name'],
            ['group' => 'general', 'key' => 'tagline', 'value' => 'Software and digital solutions designed for Ethiopia', 'type' => 'text', 'label' => 'Tagline'],
            ['group' => 'general', 'key' => 'description', 'value' => 'Build your digital presence with technology designed for Ethiopia. From software products to marketing and training, we provide the foundation your business journey needs.', 'type' => 'textarea', 'label' => 'Description'],
            ['group' => 'hero', 'key' => 'hero_title', 'value' => 'Build digital solutions that move your business forward', 'type' => 'text', 'label' => 'Hero Title'],
            ['group' => 'hero', 'key' => 'hero_subtitle', 'value' => 'Grow with software, products, and digital marketing designed for Ethiopia. From personal platforms to business systems, we provide the foundation your digital journey needs.', 'type' => 'textarea', 'label' => 'Hero Subtitle'],
            ['group' => 'hero', 'key' => 'hero_cta_text', 'value' => 'Start your project', 'type' => 'text', 'label' => 'Hero CTA Text'],
            ['group' => 'hero', 'key' => 'hero_cta_link', 'value' => '#contact', 'type' => 'text', 'label' => 'Hero CTA Link'],
            ['group' => 'about', 'key' => 'about_title', 'value' => 'Grow with a technology partner built for Ethiopia', 'type' => 'text', 'label' => 'About Title'],
            ['group' => 'about', 'key' => 'about_content', 'value' => "Visit us at Megengna City Mall on the 10th floor in Addis Ababa. From this home, we help businesses grow with software, digital marketing, and practical technology support.\n\nBuild lasting platforms with a team that understands local needs. We create products for inventory, education, e-commerce, HR, and hospitality so your operations stay clear and connected.\n\nStart your next step with people who care about real results. Whether you need a new system, a stronger online presence, or team training, we provide the foundation your digital journey needs.", 'type' => 'textarea', 'label' => 'About Content'],
            ['group' => 'stats', 'key' => 'clients_count', 'value' => '100+', 'type' => 'text', 'label' => 'Clients Count'],
            ['group' => 'stats', 'key' => 'students_count', 'value' => '1,000+', 'type' => 'text', 'label' => 'Students Count'],
            ['group' => 'stats', 'key' => 'products_count', 'value' => '5+', 'type' => 'text', 'label' => 'Products Count'],
            ['group' => 'stats', 'key' => 'years_experience', 'value' => '5+', 'type' => 'text', 'label' => 'Years Experience'],
            ['group' => 'contact', 'key' => 'address', 'value' => 'Megengna City Mall, 10th Floor', 'type' => 'text', 'label' => 'Address'],
            ['group' => 'contact', 'key' => 'city', 'value' => 'Addis Ababa', 'type' => 'text', 'label' => 'City'],
            ['group' => 'contact', 'key' => 'country', 'value' => 'Ethiopia', 'type' => 'text', 'label' => 'Country'],
            ['group' => 'contact', 'key' => 'office_hours', 'value' => 'Monday – Saturday, 9:00 AM – 6:00 PM (Closed Sunday)', 'type' => 'text', 'label' => 'Office Hours'],
            ['group' => 'contact', 'key' => 'phone', 'value' => '', 'type' => 'text', 'label' => 'Phone'],
            ['group' => 'contact', 'key' => 'email', 'value' => 'info@fortixtechsolution.com', 'type' => 'text', 'label' => 'Email'],
            ['group' => 'social', 'key' => 'telegram', 'value' => 'https://t.me/skillxplus', 'type' => 'text', 'label' => 'Telegram'],
            ['group' => 'seo', 'key' => 'meta_title', 'value' => 'Fortix Tech Solutions | Software and digital solutions in Addis Ababa', 'type' => 'text', 'label' => 'Meta Title'],
            ['group' => 'seo', 'key' => 'meta_description', 'value' => 'Build your digital presence with Fortix Tech Solutions. From software products to marketing and training, we provide the foundation your business journey needs in Addis Ababa, Ethiopia.', 'type' => 'textarea', 'label' => 'Meta Description'],
        ];

        foreach ($settings as $setting) {
            SiteSetting::query()->updateOrCreate(['key' => $setting['key']], $setting);
        }
    }

    private function seedNavigation(): void
    {
        $items = [
            ['label' => 'Home', 'anchor' => 'home', 'location' => 'header', 'sort_order' => 1],
            ['label' => 'About', 'anchor' => 'about', 'location' => 'header', 'sort_order' => 2],
            ['label' => 'Services', 'anchor' => 'services', 'location' => 'header', 'sort_order' => 3],
            ['label' => 'Products', 'anchor' => 'products', 'location' => 'header', 'sort_order' => 4],
            ['label' => 'News', 'url' => '/news', 'location' => 'header', 'sort_order' => 5],
            ['label' => 'Careers', 'url' => '/careers', 'location' => 'header', 'sort_order' => 6],
            ['label' => 'Contact', 'anchor' => 'contact', 'location' => 'header', 'sort_order' => 7],
            ['label' => 'About Us', 'anchor' => 'about', 'location' => 'footer', 'sort_order' => 1],
            ['label' => 'Our Products', 'anchor' => 'products', 'location' => 'footer', 'sort_order' => 2],
            ['label' => 'News', 'url' => '/news', 'location' => 'footer', 'sort_order' => 3],
            ['label' => 'Careers', 'url' => '/careers', 'location' => 'footer', 'sort_order' => 4],
            ['label' => 'Contact', 'anchor' => 'contact', 'location' => 'footer', 'sort_order' => 5],
        ];

        foreach ($items as $item) {
            NavigationItem::query()->updateOrCreate(
                ['label' => $item['label'], 'location' => $item['location']],
                array_merge($item, ['is_active' => true])
            );
        }
    }

    private function seedServices(): void
    {
        $services = [
            ['name' => 'Software Development', 'description' => 'Build the systems your business needs with software designed for growth. From web platforms to enterprise tools, we create solutions that work for Ethiopian teams.', 'icon' => '💻', 'sort_order' => 1],
            ['name' => 'Digital Marketing', 'description' => 'Grow your brand with marketing designed for real audiences in Ethiopia. From social media to search and content, we help more people find your business.', 'icon' => '📈', 'sort_order' => 2],
            ['name' => 'SaaS Products', 'description' => 'Run your operations on subscription platforms built for daily work. From inventory to HR and e-commerce, we provide tools that stay useful as you grow.', 'icon' => '☁️', 'sort_order' => 3],
            ['name' => 'Tech Consulting', 'description' => 'Make clearer technology decisions with guidance you can trust. We help you plan systems, architecture, and digital growth with confidence.', 'icon' => '🎯', 'sort_order' => 4],
            ['name' => 'Training & Education', 'description' => 'Build practical software skills through SkillXPlus. From beginners to growing engineers, we support learning that prepares people for real work.', 'icon' => '🎓', 'sort_order' => 5],
        ];

        foreach ($services as $service) {
            Service::query()->updateOrCreate(
                ['name' => $service['name']],
                array_merge($service, ['is_active' => true])
            );
        }
    }

    private function seedProducts(): void
    {
        $products = [
            [
                'name' => 'ZemenStock',
                'slug' => 'zemenstock',
                'description' => 'Manage inventory with a subscription platform trusted by over 100 businesses in Ethiopia. ZemenStock helps teams stay organized and ready for growth.',
                'url' => 'https://zemenstock.com',
                'category' => 'Fortix Product · Inventory',
                'product_type' => 'fortix',
                'stat_label' => 'Trusted Clients',
                'stat_value' => '100+',
                'sort_order' => 1,
                'is_featured' => true,
            ],
            [
                'name' => 'SkillXPlus',
                'slug' => 'skillxplus',
                'description' => 'Learn software engineering through a teaching platform built for real skills. SkillXPlus supports more than 1,000 students on their learning journey.',
                'url' => 'https://skillxplus.com',
                'category' => 'Fortix Product · Education',
                'product_type' => 'fortix',
                'stat_label' => 'Students',
                'stat_value' => '1,000+',
                'sort_order' => 2,
                'is_featured' => true,
            ],
            [
                'name' => 'Adewire',
                'slug' => 'adewire',
                'description' => 'Sell online with an e-commerce platform we built for our client with full ownership. Adewire helps businesses present products clearly and reach more customers.',
                'url' => 'https://adewire.com',
                'category' => 'Client Solution · E-Commerce',
                'product_type' => 'client',
                'sort_order' => 3,
                'is_featured' => true,
            ],
            [
                'name' => 'Addis General Service',
                'slug' => 'addis-general-service',
                'description' => 'Organize people and payroll with an HR and ERP system built for our client with full ownership. Addis General Service keeps workforce information clear and useful.',
                'url' => 'https://addisgeneralservice.com',
                'category' => 'Client Solution · HR & ERP',
                'product_type' => 'client',
                'sort_order' => 4,
            ],
            [
                'name' => 'Langan Berlin',
                'slug' => 'langan-berlin',
                'description' => 'Run restaurant operations with a platform we built for our client with full ownership. Langan Berlin helps hospitality teams manage menus, orders, and daily service.',
                'url' => 'https://langanoberlin.com',
                'category' => 'Client Solution · Restaurant',
                'product_type' => 'client',
                'sort_order' => 5,
            ],
        ];

        foreach ($products as $product) {
            Product::query()->updateOrCreate(
                ['slug' => $product['slug']],
                array_merge($product, ['is_active' => true])
            );
        }
    }

    private function seedAnnouncements(): void
    {
        Announcement::query()->updateOrCreate(
            ['title' => 'Welcome to Fortix Tech Solutions'],
            [
                'content' => 'Visit us at Megengna City Mall, 10th Floor. We are open Monday to Saturday from 9 AM to 6 PM to support your next digital step.',
                'type' => 'info',
                'is_active' => true,
                'show_on_homepage' => true,
                'sort_order' => 1,
            ]
        );
    }

    private function seedPromotions(): void
    {
        Promotion::query()->updateOrCreate(
            ['title' => 'Start your free trial on ZemenStock'],
            [
                'description' => 'Manage inventory with a platform trusted by over 100 businesses. Join today and give your team a clearer way to work.',
                'template' => 'banner',
                'link' => 'https://zemenstock.com',
                'button_text' => 'Try ZemenStock',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        Promotion::query()->updateOrCreate(
            ['title' => 'Learn software engineering with SkillXPlus'],
            [
                'description' => 'Build practical skills with courses designed for real work. Join more than 1,000 students on their learning journey.',
                'template' => 'hero',
                'link' => 'https://skillxplus.com',
                'button_text' => 'Enroll now',
                'is_active' => true,
                'sort_order' => 2,
            ]
        );
    }

    private function seedNews(): void
    {
        NewsItem::query()->updateOrCreate(
            ['slug' => 'fortix-expands-product-portfolio'],
            [
                'title' => 'Fortix expands products that support Ethiopian businesses',
                'excerpt' => 'Grow with platforms that serve more than 100 clients and 1,000 students. Our product family continues to expand across Ethiopia.',
                'content' => '<p>Grow with Fortix Tech Solutions as we expand the products that support businesses and learners across Ethiopia. Through ZemenStock, we help more than 100 trusted clients manage inventory with confidence.</p><p>Build skills for the future with SkillXPlus, where more than 1,000 students learn practical software engineering. From Addis Ababa, we continue providing the foundation your digital journey needs.</p>',
                'published_at' => now()->subDays(7),
                'is_active' => true,
                'is_featured' => true,
            ]
        );

        NewsItem::query()->updateOrCreate(
            ['slug' => 'new-office-megengna-city-mall'],
            [
                'title' => 'Visit our office at Megengna City Mall',
                'excerpt' => 'Meet our team on the 10th floor of Megengna City Mall in Addis Ababa. We welcome partners and clients throughout the week.',
                'content' => '<p>Visit Fortix Tech Solutions at our office on the 10th floor of Megengna City Mall in Addis Ababa. Our team is available Monday through Saturday from 9:00 AM to 6:00 PM.</p><p>Start a conversation about software, digital marketing, or training. We look forward to welcoming you and helping you take the next step.</p>',
                'published_at' => now()->subDays(14),
                'is_active' => true,
            ]
        );
    }

    private function seedJobs(): void
    {
        JobOpening::query()->updateOrCreate(
            ['title' => 'Full Stack Developer'],
            [
                'department' => 'Engineering',
                'location' => 'Addis Ababa, Ethiopia',
                'employment_type' => 'full-time',
                'description' => '<p>Build products that support businesses across Ethiopia with our engineering team. You will work on SaaS platforms such as ZemenStock, Adewire, and internal tools that people use every day.</p>',
                'requirements' => '<ul><li>3+ years experience with Laravel and PHP</li><li>Comfortable with JavaScript and modern frontend tools</li><li>Experience with MySQL or PostgreSQL</li><li>Clear communication and strong problem-solving skills</li></ul>',
                'apply_email' => 'careers@fortixtechsolution.com',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );

        JobOpening::query()->updateOrCreate(
            ['title' => 'Digital Marketing Specialist'],
            [
                'department' => 'Marketing',
                'location' => 'Addis Ababa, Ethiopia',
                'employment_type' => 'full-time',
                'description' => '<p>Grow Fortix brands and products through clear digital marketing. You will help more people discover our platforms and services across Ethiopia.</p>',
                'requirements' => '<ul><li>Experience with SEO, social media, and content marketing</li><li>Comfortable with analytics and simple reporting</li><li>Creative thinking with careful attention to detail</li></ul>',
                'apply_email' => 'careers@fortixtechsolution.com',
                'is_active' => true,
                'sort_order' => 2,
            ]
        );
    }
}
