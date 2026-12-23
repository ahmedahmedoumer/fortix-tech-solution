@extends('layouts.app')

@section('title', $settings['meta_title'] ?? ($settings['company_name'] ?? 'Fortix Tech Solutions'))

@section('content')
@php
    $defaultServices = [
        ['name' => 'Software Development', 'description' => 'Build the systems your business needs with software designed for growth. From web platforms to enterprise tools, we create solutions that work for Ethiopian teams.', 'icon' => 'code-2'],
        ['name' => 'Mobile Applications', 'description' => 'Reach your customers wherever they are with mobile apps built for everyday use. We design smooth experiences for both iOS and Android.', 'icon' => 'smartphone'],
        ['name' => 'Cloud Solutions', 'description' => 'Run your products with confidence on modern cloud infrastructure. We help you set up, migrate, and manage systems that stay available and secure.', 'icon' => 'cloud'],
        ['name' => 'AI Integration', 'description' => 'Add practical intelligence to the tools your team already uses. We integrate AI features that save time and support better decisions.', 'icon' => 'sparkles'],
        ['name' => 'Cyber Security', 'description' => 'Protect your business with security practices built into every step. From audits to secure development, we help you stay safe as you grow.', 'icon' => 'shield'],
        ['name' => 'ERP Systems', 'description' => 'Bring your operations together in one clear ERP system. We build platforms for finance, inventory, HR, and reporting that fit how Ethiopian businesses actually work.', 'icon' => 'boxes'],
        ['name' => 'School Management', 'description' => 'Manage your campus with tools designed for schools and training centers. From academics to finance, we help institutions run more smoothly.', 'icon' => 'graduation-cap'],
        ['name' => 'IT Consultancy', 'description' => 'Make clearer technology decisions with guidance you can trust. We help you plan systems, architecture, and digital growth with confidence.', 'icon' => 'compass'],
        ['name' => 'Digital Transformation', 'description' => 'Move your business forward with technology that fits your goals. We guide the journey from idea to modern digital operations.', 'icon' => 'orbit'],
    ];

    $serviceIcons = ['code-2', 'smartphone', 'cloud', 'sparkles', 'shield', 'boxes', 'graduation-cap', 'compass', 'orbit', 'layers'];
    $displayServices = $services->isNotEmpty() ? $services : collect($defaultServices)->map(fn ($s) => (object) $s);

    $technologies = ['Laravel', 'React', 'Vue', 'Next.js', 'Flutter', 'Node.js', 'Docker', 'PostgreSQL', 'MySQL', 'AWS', 'Azure', 'Linux'];

    $industries = [
        ['title' => 'Retail & Inventory', 'desc' => 'Manage stock and sales with tools built for busy retail teams. Platforms like ZemenStock help you stay organized every day.', 'icon' => 'store'],
        ['title' => 'Education', 'desc' => 'Support learning with platforms designed for students and institutions. From skill training to school systems, we help education grow online.', 'icon' => 'book-open'],
        ['title' => 'E-Commerce', 'desc' => 'Sell online with storefronts that are simple to use and ready to scale. We help businesses reach more customers across Ethiopia.', 'icon' => 'shopping-bag'],
        ['title' => 'HR & Workforce', 'desc' => 'Organize people and payroll with HR systems that reduce daily friction. We build tools that keep your workforce information clear and usable.', 'icon' => 'users'],
        ['title' => 'Hospitality', 'desc' => 'Run restaurants and service businesses with software that keeps orders and operations moving. We design platforms that fit real hospitality workflows.', 'icon' => 'utensils'],
        ['title' => 'Enterprise', 'desc' => 'Grow with custom software shaped around your organization. We help larger teams modernize systems without losing what already works.', 'icon' => 'building-2'],
    ];

    $process = [
        ['step' => '01', 'title' => 'Discover', 'desc' => 'Start with a clear understanding of your goals and challenges. We listen first so every decision supports your business needs.'],
        ['step' => '02', 'title' => 'Design', 'desc' => 'Shape an experience that feels simple and professional. We turn ideas into clear flows before a single line of code is written.'],
        ['step' => '03', 'title' => 'Build', 'desc' => 'Develop reliable software with care and consistency. We ship in stages so you can see progress and stay involved.'],
        ['step' => '04', 'title' => 'Launch & Scale', 'desc' => 'Go live with confidence and keep improving. We support launch, measure results, and help your product grow over time.'],
    ];

    $whyItems = [
        ['title' => 'Practical products', 'desc' => 'Build with a team focused on real business outcomes. We create software people use every day, not just presentations.', 'icon' => 'rocket'],
        ['title' => 'Local understanding', 'desc' => 'Work with a partner based in Addis Ababa who understands Ethiopia. We combine local insight with modern international standards.', 'icon' => 'globe'],
        ['title' => 'Full support', 'desc' => 'Get help from strategy to support in one place. We stay with you through design, development, launch, and growth.', 'icon' => 'handshake'],
        ['title' => 'Proven results', 'desc' => 'Trust a team already serving 100+ clients and 1,000+ students. Our products show what careful delivery can achieve.', 'icon' => 'badge-check'],
    ];

    $testimonials = [
        ['quote' => 'Fortix helped us bring order to our inventory work. ZemenStock is reliable, easy to use, and built for the way our team operates.', 'name' => 'Operations Lead', 'role' => 'Retail Partner', 'company' => 'ZemenStock Client'],
        ['quote' => 'SkillXPlus made it easier to train our engineers with courses that feel practical. The platform is clear, useful, and ready for real learning.', 'name' => 'Training Coordinator', 'role' => 'Education Partner', 'company' => 'SkillXPlus'],
        ['quote' => 'Working with Fortix felt like true partnership from the first conversation. They listened carefully and delivered software that fits our business.', 'name' => 'Founder', 'role' => 'Hospitality Business', 'company' => 'Langan Berlin'],
    ];

    $faqs = [
        ['q' => 'What services does Fortix Tech Solutions provide?', 'a' => 'We help businesses grow with software development, digital marketing, SaaS products, cloud solutions, and IT consultancy. From first ideas to finished platforms, we support your digital journey.'],
        ['q' => 'Where are you located?', 'a' => 'Visit us at ' . ($settings['address'] ?? 'Megengna City Mall, 10th Floor') . ' in ' . ($settings['city'] ?? 'Addis Ababa') . ', ' . ($settings['country'] ?? 'Ethiopia') . '. We welcome partners and clients throughout the week.'],
        ['q' => 'What are your office hours?', 'a' => ($settings['office_hours'] ?? 'Monday – Saturday, 9:00 AM – 6:00 PM (Closed Sunday)') . ' We are happy to schedule a visit or consultation during these hours.'],
        ['q' => 'Do you build custom software and ERP systems?', 'a' => 'Yes. We design and build custom websites, mobile apps, ERP systems, and business platforms. For client projects like Adewire, Addis General Service, and Langan Berlin, the client receives full ownership of the system we deliver.'],
        ['q' => 'Can we start with a consultation?', 'a' => 'Absolutely. Send a message through the contact form or visit our office. We will listen to your needs and help you choose a clear next step.'],
    ];
@endphp

{{-- HERO --}}
<section id="home" class="relative overflow-hidden pt-16 lg:pt-24 pb-20 lg:pb-28 section-white">
    <div class="pointer-events-none absolute inset-0 overflow-hidden">
        <div class="hero-orb absolute -top-24 -left-24 h-96 w-96 rounded-full bg-fortix-emerald/10 blur-3xl"></div>
        <div class="hero-orb absolute top-40 right-0 h-80 w-80 rounded-full bg-fortix-gold/15 blur-3xl" style="animation-delay:1s"></div>
        <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(31,110,67,0.06),_transparent_55%)]"></div>
    </div>

    <div class="container-fortix relative">
        <div class="grid items-center gap-14 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <div class="reveal">
                    <span class="eyebrow mb-5">
                        <span class="h-1.5 w-1.5 rounded-full bg-fortix-gold"></span>
                        {{ $settings['tagline'] ?? 'Software and digital solutions designed for Ethiopia' }}
                    </span>
                </div>

                <h1 class="reveal heading mt-4 max-w-3xl !text-3xl md:!text-3xl lg:!text-5xl !leading-tight !font-bold" style="--i:1">
                    Build digital solutions that
                    <span class="gradient-text">move your business forward</span>
                </h1>

                <p class="reveal lead mt-6 max-w-xl" style="--i:2">
                    {{ $settings['hero_subtitle'] ?? 'Grow with software, products, and digital marketing designed for Ethiopia. From personal platforms to business systems, we provide the foundation your digital journey needs.' }}
                </p>

                <div class="reveal mt-9 flex flex-wrap gap-3" style="--i:3">
                    <a href="{{ $settings['hero_cta_link'] ?? '#contact' }}" class="btn-primary">
                        {{ $settings['hero_cta_text'] ?? 'Start your project' }}
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                    <a href="#products" class="btn-secondary">Explore our products</a>
                </div>

                <div class="reveal mt-12 flex flex-wrap items-center gap-6 border-t border-fortix-border pt-8" style="--i:4">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-fortix-muted">Trusted by teams across Ethiopia</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['ZemenStock', 'SkillXPlus', 'Adewire', 'Addis General Service', 'Langan Berlin'] as $brand)
                            <span class="rounded-full border border-fortix-border bg-fortix-bg px-3 py-1 text-xs font-medium text-fortix-muted">{{ $brand }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 relative">
                <div class="reveal-scale relative">
                    <div class="absolute -inset-4 rounded-[2rem] bg-gradient-to-br from-fortix-forest/10 via-fortix-emerald/5 to-fortix-gold/20 blur-2xl"></div>
                    <div class="relative card overflow-hidden p-6 sm:p-8">
                        <div class="float absolute -right-6 -top-6 h-28 w-28 rounded-3xl bg-fortix-gold/20"></div>
                        <div class="float-delayed absolute -bottom-8 -left-4 h-24 w-24 rounded-full bg-fortix-emerald/15"></div>

                        <div class="relative space-y-5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-fortix-forest text-white">
                                    <i data-lucide="cpu" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-fortix-text">Fortix product suite</p>
                                    <p class="text-xs text-fortix-muted">Software, SaaS, and digital growth</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                @foreach([
                                    ['label' => 'Clients', 'value' => $settings['clients_count'] ?? '100+'],
                                    ['label' => 'Students', 'value' => $settings['students_count'] ?? '1,000+'],
                                    ['label' => 'Products', 'value' => $settings['products_count'] ?? '5+'],
                                    ['label' => 'Experience', 'value' => $settings['years_experience'] ?? '5+'],
                                ] as $stat)
                                    <div class="rounded-2xl border border-fortix-border bg-fortix-bg p-4">
                                        <p class="stat-value text-2xl font-extrabold" data-counter="{{ $stat['value'] }}">0</p>
                                        <p class="mt-1 text-xs text-fortix-muted">{{ $stat['label'] }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <div class="rounded-2xl border border-dashed border-fortix-emerald/30 bg-fortix-tint p-4">
                                <p class="text-sm text-fortix-muted">Build reliable products for retail, education, HR, hospitality, and enterprise teams. We support the industries that keep Ethiopia moving.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- STATS BAR --}}
<section class="section-tint border-y border-fortix-border">
    <div class="container-fortix py-12">
        <div class="grid grid-cols-2 gap-8 md:grid-cols-4 stagger">
            @foreach([
                ['value' => $settings['clients_count'] ?? '100+', 'label' => 'Trusted Clients'],
                ['value' => $settings['students_count'] ?? '1,000+', 'label' => 'Students Taught'],
                ['value' => $settings['products_count'] ?? '5+', 'label' => 'Products Built'],
                ['value' => $settings['years_experience'] ?? '5+', 'label' => 'Years Experience'],
            ] as $i => $stat)
                <div class="reveal text-center" style="--i:{{ $i }}">
                    <div class="stat-value text-3xl lg:text-4xl font-extrabold" data-counter="{{ $stat['value'] }}">0</div>
                    <div class="mt-1 text-sm text-fortix-muted">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ABOUT --}}
<section id="about" class="section section-white">
    <div class="container-fortix">
        <div class="grid items-center gap-12 lg:grid-cols-2">
            <div class="reveal-left">
                <span class="eyebrow">About Fortix</span>
                <h2 class="heading mt-4">{{ $settings['about_title'] ?? 'Grow with a technology partner built for Ethiopia' }}</h2>
                <div class="lead mt-6 space-y-4 whitespace-pre-line">{{ $settings['about_content'] ?? 'Build lasting digital systems with a team based in Addis Ababa. From software products to marketing and training, we help businesses move forward with clarity.' }}</div>
                @if(isset($sections['about']) && $sections['about']->content)
                    <div class="prose-fortix mt-4">{!! $sections['about']->content !!}</div>
                @endif
            </div>
            <div class="reveal stagger grid gap-4 sm:grid-cols-2">
                <div class="card card-hover p-6" style="--i:0">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-fortix-emerald/15 text-fortix-emerald">
                        <i data-lucide="map-pin" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-semibold text-fortix-text">Our Location</h3>
                    <p class="mt-2 text-sm text-fortix-muted">{{ $settings['address'] ?? 'Megengna City Mall, 10th Floor' }}<br>{{ $settings['city'] ?? 'Addis Ababa' }}, {{ $settings['country'] ?? 'Ethiopia' }}</p>
                </div>
                <div class="card card-hover p-6 sm:mt-8" style="--i:1">
                    <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-xl bg-fortix-gold/20 text-fortix-gold">
                        <i data-lucide="clock" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-semibold text-fortix-text">Office Hours</h3>
                    <p class="mt-2 text-sm text-fortix-muted">{{ $settings['office_hours'] ?? 'Mon–Sat, 9:00 AM – 6:00 PM' }}</p>
                </div>
                <div class="card card-hover p-6 sm:col-span-2" style="--i:2">
                    <div class="flex flex-wrap items-center gap-4">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-fortix-emerald/10 text-fortix-emerald">
                            <i data-lucide="mail" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-semibold text-fortix-text">Talk to our team</h3>
                            <a href="mailto:{{ $settings['email'] ?? 'info@fortixtech.com' }}" class="text-sm text-fortix-emerald hover:text-emerald-300">{{ $settings['email'] ?? 'info@fortixtech.com' }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- WHY FORTIX --}}
<section id="why" class="section section-tint">
    <div class="container-fortix">
        <div class="mx-auto max-w-2xl text-center reveal">
            <span class="eyebrow">Why Fortix</span>
            <h2 class="heading mt-4">Choose a partner focused on clarity and results</h2>
            <p class="lead mt-4">Build with a team that values reliability, simple communication, and products that work in real life. Every project is designed to help your business move forward.</p>
        </div>
        <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-4 stagger">
            @foreach($whyItems as $i => $item)
                <div class="card card-hover reveal p-6" style="--i:{{ $i }}">
                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-fortix-forest text-white">
                        <i data-lucide="{{ $item['icon'] }}" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-lg font-bold tracking-tight text-fortix-text">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-fortix-muted">{{ $item['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- SERVICES --}}
<section id="services" class="section section-white">
    <div class="container-fortix">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between reveal">
            <div class="max-w-2xl">
                <span class="eyebrow">Services</span>
                <h2 class="heading mt-4">Explore technology services designed for growth</h2>
                <p class="lead mt-4">From software and mobile apps to cloud, security, and digital transformation, we provide the foundation your digital journey needs.</p>
            </div>
            <a href="#contact" class="btn-secondary self-start">Discuss your needs</a>
        </div>

        <div class="mt-14 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 stagger">
            @foreach($displayServices as $i => $service)
                @php $icon = $service->icon ?? ($serviceIcons[$i % count($serviceIcons)] ?? 'layers'); @endphp
                <article class="card card-hover group reveal flex flex-col p-6 lg:p-7" style="--i:{{ $i }}">
                    <div class="mb-5 flex h-12 w-12 items-center justify-center rounded-2xl bg-fortix-emerald/10 text-fortix-emerald transition-colors group-hover:bg-fortix-emerald group-hover:text-fortix-bg">
                        @if(strlen($icon) <= 3)
                            <span class="text-xl">{{ $icon }}</span>
                        @else
                            <i data-lucide="{{ $icon }}" class="w-5 h-5"></i>
                        @endif
                    </div>
                    <h3 class="text-lg font-bold tracking-tight text-fortix-text">{{ $service->name }}</h3>
                    <p class="mt-3 flex-1 text-sm leading-relaxed text-fortix-muted">{{ $service->description }}</p>
                    <a href="#contact" class="btn-ghost mt-6 self-start px-0">
                        Learn more
                        <i data-lucide="arrow-right" class="w-4 h-4 transition-transform group-hover:translate-x-1"></i>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- INDUSTRIES --}}
<section id="industries" class="section section-muted">
    <div class="container-fortix">
        <div class="mx-auto max-w-2xl text-center reveal">
            <span class="eyebrow">Industries</span>
            <h2 class="heading mt-4">Support the industries that shape Ethiopia</h2>
            <p class="lead mt-4">Work with a team that understands retail, education, hospitality, and enterprise needs. We build tools for the sectors that keep businesses moving.</p>
        </div>
        <div class="mt-14 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 stagger">
            @foreach($industries as $i => $industry)
                <div class="card card-hover reveal flex items-start gap-4 p-5" style="--i:{{ $i }}">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-fortix-emerald/10 text-fortix-emerald">
                        <i data-lucide="{{ $industry['icon'] }}" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-fortix-text">{{ $industry['title'] }}</h3>
                        <p class="mt-1 text-sm text-fortix-muted">{{ $industry['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- PROCESS --}}
<section id="process" class="section section-white">
    <div class="container-fortix">
        <div class="mx-auto max-w-2xl text-center reveal">
            <span class="eyebrow">Development process</span>
            <h2 class="heading mt-4">Follow a clear path from idea to launch</h2>
            <p class="lead mt-4 max-w-2xl mx-auto">Start with discovery and finish with a product ready to grow. Our process keeps every step simple, transparent, and focused on your goals.</p>
        </div>
        <div class="mt-14 grid gap-5 md:grid-cols-2 lg:grid-cols-4 stagger">
            @foreach($process as $i => $step)
                <div class="reveal relative card p-6" style="--i:{{ $i }}">
                    <span class="font-display text-4xl font-extrabold text-white/10">{{ $step['step'] }}</span>
                    <h3 class="mt-3 text-lg font-bold text-fortix-text">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-sm text-fortix-muted">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- TECHNOLOGIES --}}
<section id="technologies" class="section section-tint">
    <div class="container-fortix">
        <div class="mx-auto max-w-2xl text-center reveal">
            <span class="eyebrow">Technologies</span>
            <h2 class="heading mt-4">Build with modern tools you can trust</h2>
            <p class="lead mt-4">Choose technology that is secure, maintainable, and ready to scale. We use proven stacks to support your digital journey for the long term.</p>
        </div>
        <div class="mt-12 flex flex-wrap justify-center gap-3 reveal stagger">
            @foreach($technologies as $i => $tech)
                <span class="tech-badge reveal-scale" style="--i:{{ $i }}">
                    <span class="h-1.5 w-1.5 rounded-full bg-fortix-emerald"></span>
                    {{ $tech }}
                </span>
            @endforeach
        </div>
    </div>
</section>

{{-- FORTIX PRODUCTS --}}
@if($fortixProducts->isNotEmpty() || $clientSolutions->isNotEmpty())
<section id="products" class="section">
    <div class="container-fortix">
        @if($fortixProducts->isNotEmpty())
        <div class="reveal mb-16">
            <span class="eyebrow">Fortix products</span>
            <h2 class="heading mt-4">Platforms we own and operate</h2>
            <p class="lead mt-4 max-w-2xl">Build with subscription products created and maintained by Fortix Tech Solutions. From inventory to education, each platform supports a clear digital journey.</p>
        </div>
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 stagger mb-20">
            @foreach($fortixProducts as $i => $product)
                @include('components.product-card', ['product' => $product, 'index' => $i])
            @endforeach
        </div>
        @endif

        {{-- ERP highlight --}}
        <div class="erp-highlight reveal mb-16">
            <div class="grid gap-8 lg:grid-cols-2 items-center">
                <div>
                    <span class="eyebrow">ERP solutions</span>
                    <h2 class="heading mt-4 !text-2xl sm:!text-3xl">Bring your operations together in one system</h2>
                    <p class="lead mt-4">Build ERP platforms designed for how Ethiopian businesses actually work. From finance and inventory to HR and reporting, we create systems that keep your team aligned every day.</p>
                </div>
                <ul class="space-y-3 text-base text-white/80">
                    <li class="flex gap-3"><i data-lucide="check-circle" class="w-5 h-5 text-fortix-emerald shrink-0 mt-0.5"></i>Inventory, finance, and workforce in one place</li>
                    <li class="flex gap-3"><i data-lucide="check-circle" class="w-5 h-5 text-fortix-emerald shrink-0 mt-0.5"></i>Custom modules shaped around your business process</li>
                    <li class="flex gap-3"><i data-lucide="check-circle" class="w-5 h-5 text-fortix-emerald shrink-0 mt-0.5"></i>Scalable architecture ready for long-term growth</li>
                </ul>
            </div>
        </div>

        @if($clientSolutions->isNotEmpty())
        <div class="reveal mb-12" id="client-solutions">
            <span class="eyebrow">Client solutions</span>
            <h2 class="heading mt-4">Systems built for our clients — with full ownership</h2>
            <p class="lead mt-4 max-w-3xl">These platforms were designed and delivered by Fortix for our clients. Each client receives full ownership of their system, including Adewire, Addis General Service, and Langan Berlin.</p>
        </div>
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 stagger">
            @foreach($clientSolutions as $i => $product)
                @include('components.product-card', ['product' => $product, 'index' => $i])
            @endforeach
        </div>
        @endif
    </div>
</section>
@endif

{{-- PROMOTIONS --}}
@if($promotions->isNotEmpty())
<section class="section-muted py-10">
    <div class="container-fortix space-y-4">
        @foreach($promotions as $promotion)
            @includeIf('components.promotion.' . $promotion->template, ['promotion' => $promotion])
        @endforeach
    </div>
</section>
@endif

{{-- TESTIMONIALS --}}
<section id="testimonials" class="section section-white overflow-hidden">
    <div class="container-fortix">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between reveal">
            <div>
                <span class="eyebrow">Testimonials</span>
                <h2 class="heading mt-4">Hear what our partners say</h2>
                <p class="lead mt-4 max-w-xl">Learn how teams across Ethiopia use Fortix products and services to move their work forward with confidence.</p>
            </div>
            <div class="flex gap-2">
                <button id="testimonial-prev" type="button" class="flex h-11 w-11 items-center justify-center rounded-full border border-fortix-border bg-white/5 text-white hover:bg-white/10" aria-label="Previous">
                    <i data-lucide="chevron-left" class="w-5 h-5"></i>
                </button>
                <button id="testimonial-next" type="button" class="flex h-11 w-11 items-center justify-center rounded-full border border-fortix-border bg-white/5 text-white hover:bg-white/10" aria-label="Next">
                    <i data-lucide="chevron-right" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <div class="reveal mt-10 overflow-hidden">
            <div id="testimonial-track" class="testimonial-track">
                @foreach($testimonials as $t)
                    <div class="min-w-full px-1">
                        <div class="glass-card mx-auto max-w-3xl p-8 lg:p-12 text-center">
                            <i data-lucide="quote" class="mx-auto mb-6 h-8 w-8 text-fortix-gold"></i>
                            <p class="font-display text-xl lg:text-2xl font-medium leading-relaxed tracking-tight text-fortix-text">“{{ $t['quote'] }}”</p>
                            <div class="mt-8">
                                <p class="font-semibold text-fortix-gold">{{ $t['name'] }}</p>
                                <p class="text-sm text-fortix-muted">{{ $t['role'] }} · {{ $t['company'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-6 flex justify-center gap-2">
                @foreach($testimonials as $i => $t)
                    <button type="button" data-testimonial-dot class="h-2 w-2 rounded-full {{ $i === 0 ? 'bg-fortix-emerald' : 'bg-white/20' }}" aria-label="Go to slide {{ $i + 1 }}"></button>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- NEWS --}}
@if($news->isNotEmpty())
<section id="news" class="section section-tint">
    <div class="container-fortix">
        <div class="flex items-end justify-between gap-4 reveal">
            <div>
                <span class="eyebrow">Insights</span>
                <h2 class="heading mt-4">Stay updated with our latest news</h2>
                <p class="lead mt-4">Follow announcements and stories from Fortix Tech Solutions. We share updates that help you stay connected to our work.</p>
            </div>
            <a href="{{ route('news.index') }}" class="btn-ghost hidden sm:inline-flex">View all <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3 stagger">
            @foreach($news as $i => $item)
                <a href="{{ route('news.show', $item->slug) }}" class="card card-hover group reveal overflow-hidden" style="--i:{{ $i }}">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" loading="lazy" class="h-44 w-full object-cover transition duration-500 group-hover:scale-105">
                    @endif
                    <div class="p-6">
                        <time class="text-xs font-medium text-fortix-emerald">{{ $item->published_at?->format('M d, Y') }}</time>
                        <h3 class="mt-2 font-bold text-fortix-text group-hover:text-fortix-emerald transition-colors">{{ $item->title }}</h3>
                        <p class="mt-2 text-sm text-fortix-muted">{{ Str::limit($item->excerpt ?? strip_tags($item->content), 100) }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CAREERS TEASER --}}
@if($jobs->isNotEmpty())
<section id="careers" class="section section-white">
    <div class="container-fortix">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between reveal">
            <div>
                <span class="eyebrow">Careers</span>
                <h2 class="heading mt-4">Build your career with Fortix</h2>
                <p class="lead mt-4">Join a team creating technology for Ethiopia. From engineering to marketing, we welcome people ready to grow with us.</p>
            </div>
            <a href="{{ route('careers.index') }}" class="btn-secondary">View all openings</a>
        </div>
        <div class="mt-10 space-y-4 stagger">
            @foreach($jobs as $i => $job)
                <div class="card card-hover reveal flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between" style="--i:{{ $i }}">
                    <div>
                        <h3 class="text-lg font-bold text-fortix-text">{{ $job->title }}</h3>
                        <p class="mt-1 text-sm text-fortix-muted">
                            @if($job->department){{ $job->department }} · @endif
                            {{ $job->location ?? 'Addis Ababa' }} · {{ ucfirst(str_replace('-', ' ', $job->employment_type)) }}
                        </p>
                    </div>
                    @if($job->apply_email)
                        <a href="mailto:{{ $job->apply_email }}?subject=Application: {{ $job->title }}" class="btn-primary shrink-0">Apply now</a>
                    @elseif($job->apply_link)
                        <a href="{{ $job->apply_link }}" target="_blank" class="btn-primary shrink-0">Apply now</a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- FAQ --}}
<section id="faq" class="section section-muted">
    <div class="container-fortix max-w-3xl">
        <div class="text-center reveal">
            <span class="eyebrow">FAQ</span>
            <h2 class="heading mt-4">Find answers to common questions</h2>
            <p class="lead mt-4">Learn more about our services, location, and how we work. Clear answers help you take the next step with confidence.</p>
        </div>
        <div class="mt-12 space-y-3">
            @foreach($faqs as $i => $faq)
                <details class="faq-item card reveal group" style="--i:{{ $i }}">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 p-5 sm:p-6">
                        <span class="font-semibold text-fortix-text">{{ $faq['q'] }}</span>
                        <span class="faq-icon flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-fortix-emerald/10 text-fortix-emerald transition-transform duration-300">
                            <i data-lucide="plus" class="w-4 h-4"></i>
                        </span>
                    </summary>
                    <div class="border-t border-fortix-border px-5 pb-5 pt-4 text-sm leading-relaxed text-fortix-muted sm:px-6">
                        {{ $faq['a'] }}
                    </div>
                </details>
            @endforeach
        </div>
    </div>
</section>

{{-- CONTACT --}}
<section id="contact" class="section section-white">
    <div class="container-fortix">
        <div class="grid gap-10 lg:grid-cols-2">
            <div class="reveal-left">
                <span class="eyebrow">Contact</span>
                <h2 class="heading mt-4">Start a conversation with our team</h2>
                <p class="lead mt-4">Visit us at Megengna City Mall or send a message online. We are ready to listen and help you take the next step in your digital journey.</p>

                <div class="mt-8 space-y-4">
                    <div class="flex gap-3 text-sm text-fortix-muted">
                        <i data-lucide="map-pin" class="mt-0.5 h-5 w-5 text-fortix-emerald"></i>
                        <span>{{ $settings['address'] ?? 'Megengna City Mall, 10th Floor' }}, {{ $settings['city'] ?? 'Addis Ababa' }}</span>
                    </div>
                    <div class="flex gap-3 text-sm text-fortix-muted">
                        <i data-lucide="mail" class="mt-0.5 h-5 w-5 text-fortix-emerald"></i>
                        <a href="mailto:{{ $settings['email'] ?? 'info@fortixtech.com' }}" class="hover:text-emerald-300">{{ $settings['email'] ?? 'info@fortixtech.com' }}</a>
                    </div>
                    <div class="flex gap-3 text-sm text-fortix-muted">
                        <i data-lucide="phone" class="mt-0.5 h-5 w-5 text-fortix-emerald"></i>
                        <a href="tel:{{ $settings['phone'] ?? '' }}" class="hover:text-emerald-300">{{ $settings['phone'] ?? '+251 XXX XXX XXX' }}</a>
                    </div>
                </div>

                <div class="mt-8 overflow-hidden rounded-2xl border border-fortix-border shadow-sm">
                    <iframe
                        title="Fortix Tech Solutions location"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        class="h-64 w-full grayscale-[20%] contrast-[1.05]"
                        src="https://www.google.com/maps?q=Megenagna+City+Mall+Addis+Ababa&output=embed">
                    </iframe>
                </div>
            </div>

            <div class="reveal">
                <form id="contact-form" data-email="{{ $settings['email'] ?? 'info@fortixtech.com' }}" class="card p-6 sm:p-8 space-y-4">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-fortix-muted">Name</label>
                            <input type="text" name="name" required class="form-input" placeholder="Your name">
                        </div>
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-fortix-muted">Email</label>
                            <input type="email" name="email" required class="form-input" placeholder="you@company.com">
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-fortix-muted">Subject</label>
                        <input type="text" name="subject" class="form-input" placeholder="How can we help?">
                    </div>
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-fortix-muted">Message</label>
                        <textarea name="message" rows="5" required class="form-input resize-none" placeholder="Tell us about your project..."></textarea>
                    </div>
                    <button type="submit" class="btn-primary w-full sm:w-auto">
                        Send message
                        <i data-lucide="send" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
