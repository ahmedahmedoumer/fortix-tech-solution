<?php

/*
| One sessions array drives the public cards, the registration form,
| calendar links, and reminder emails. Add a session by appending an
| item here. No other code change is required.
|
| Required keys: id, title_am, title_en, start_iso, platform_link
| start_iso null keeps the session visible and skips countdown/calendar.
| TODO: replace placeholder platform links and seat text.
| All three classes run Ethiopian evening 2:00–4:00, which is 8:00–10:00 PM in Addis Ababa.
*/

return [

    // TODO: paste the real Telegram URL, for example https://t.me/fortix
    'telegram_url' => env('FORTIX_TELEGRAM_URL', ''),

    // TODO: paste the real WhatsApp number as digits only, for example 2519XXXXXXXX
    'whatsapp_phone' => env('FORTIX_WHATSAPP_PHONE', ''),

    'gift_spots' => 3,

    'business_types' => [
        'Import Export',
        'Manufacturing',
        'Electronics',
        'Accessories',
        'Other',
    ],

    'business_type_am' => [
        'Import Export' => 'ኢምፖርት ኤክስፖርት',
        'Manufacturing' => 'ማምረቻ',
        'Electronics' => 'ኤሌክትሮኒክስ',
        'Accessories' => 'አክሰሰሪ',
        'Other' => 'የራስዎን ንግድ ይጨምሩ',
    ],

    'pains' => [
        'Stock',
        'Orders',
        'Production',
        'Sales',
        'Website',
        'Not sure',
    ],

    'team_sizes' => [
        'Just me',
        '2–5 people',
        '6–20 people',
        'More than 20 people',
    ],

    'budgets' => [
        'Starting small',
        'Growing budget',
        'Ready to invest',
        'Not sure yet',
    ],

    'sessions' => [
        [
            'id' => 'choose-software',
            'title_am' => 'ሶፍትዌር ምንድን ነው እና የንግድ ባለቤት እንዴት ይጠቀምበታል',
            'title_en' => 'What software is, and how a business owner uses it',
            'date_label' => 'ታህሳስ 23',
            // ታህሳስ 23, 2019 EC is 1 January 2027. Ethiopian evening 2:00 is 8:00 PM EAT.
            'start_iso' => '2027-01-01T20:00:00+03:00',
            'platform_link' => '',
            'duration' => 'ማታ 2–4 ሰዓት · 8:00–10:00 PM',
            'duration_hours' => 2,
            'seats' => '[ADD SEATS LEFT]',
            'learn' => [
                'What software is, in plain language, for any business.',
                'How owners use it day to day in manufacturing, retail, furniture, kiosks, pharmacies, and services.',
                'Topics we will discuss: the daily problem, the work the software should do, and what to ask before you buy or build.',
            ],
            'learn_am' => [
                'ሶፍትዌር ምን እንደሆነ በቀላል ቋንቋ፣ ለማንኛውም ንግድ።',
                'የማምረቻ፣ የችርቻሮ፣ የቤት ዕቃ፣ የኪዮስክ፣ የፋርማሲ እና የአገልግሎት ንግድ ባለቤቶች በየቀኑ እንዴት እንደሚጠቀሙበት።',
                'የምንወያይባቸው ርዕሶች፦ የዕለት ተዕለት ችግር፣ ሶፍትዌሩ ሊሠራው የሚገባው ሥራ፣ እና ከመግዛት ወይም ከመገንባት በፊት ምን መጠየቅ እንዳለብዎ።',
            ],
        ],
        [
            'id' => 'website-stock',
            'title_am' => 'ለንግድዎ ነፃ ሶፍትዌር እንዴት ያገኛሉ እና ዋጋን እንዴት ያስተዳድራሉ',
            'title_en' => 'How to get free software for your business, manage price, and use it',
            'date_label' => 'ታህሳስ 24',
            // ታህሳስ 24, 2019 EC is 2 January 2027. Ethiopian evening 2:00 is 8:00 PM EAT.
            'start_iso' => '2027-01-02T20:00:00+03:00',
            'platform_link' => '',
            'duration' => 'ማታ 2–4 ሰዓት · 8:00–10:00 PM',
            'duration_hours' => 2,
            'seats' => '[ADD SEATS LEFT]',
            'learn' => [
                'How a business gets software for free, and what “free” includes.',
                'How to manage price: what you pay, what stays free, and how to compare offers.',
                'How to start using it in the business once you have it.',
            ],
            'learn_am' => [
                'ንግድ ነፃ ሶፍትዌር እንዴት እንደሚያገኝ እና “ነፃ” ምን እንደሚሸፍን።',
                'ዋጋን እንዴት ማስተዳደር እንደሚቻል፦ ምን ይከፈላል፣ ምን ነፃ ይቆያል፣ እና አቅርቦቶችን እንዴት ማወዳደር እንደሚቻል።',
                'አንዴ ካገኙት በኋላ በንግዱ ውስጥ እንዴት መጠቀም እንደሚጀመር።',
            ],
        ],
        [
            'id' => 'company-website',
            'title_am' => 'የኩባንያዎን ድረ-ገጽ በ AI ደረጃ በደረጃ እንዴት ይገነባሉ',
            'title_en' => 'Build your company website with AI, step by step',
            'date_label' => 'ታህሳስ 25',
            // ታህሳስ 25, 2019 EC is 3 January 2027. Ethiopian evening 2:00 is 8:00 PM EAT.
            'start_iso' => '2027-01-03T20:00:00+03:00',
            'platform_link' => '',
            'duration' => 'ማታ 2–4 ሰዓት · 8:00–10:00 PM',
            'duration_hours' => 2,
            'seats' => '[ADD SEATS LEFT]',
            'learn' => [
                'Build a company website with AI, one step at a time.',
                'A simple process any company can follow: manufacturing, retail, furniture, kiosks, and other businesses.',
                'How the website and the system present your business in one clear flow.',
            ],
            'learn_am' => [
                'የኩባንያ ድረ-ገጽን በ AI ደረጃ በደረጃ መገንባት።',
                'ለማንኛውም ኩባንያ የሚሠራ ቀላል ሂደት፦ ማምረቻ፣ ችርቻሮ፣ የቤት ዕቃ፣ ኪዮስክ እና ሌሎች ንግዶች።',
                'ድረ-ገጹ እና ስርዓቱ ንግድዎን በአንድ ግልጽ ፍሰት እንዴት እንደሚያቀርቡ።',
            ],
        ],
    ],

    // Names in the homepage "Trusted by" strip. Logo files are optional.
    'trusted' => [
        [
            'name' => 'Yisak Pharmacy',
            // TODO: supply public/images/clients/yisak-pharmacy-logo.webp
            'logo' => 'images/clients/yisak-pharmacy-logo.webp',
            'website' => null,
        ],
        [
            'name' => 'Addis General Service',
            // TODO: supply public/images/clients/addis-general-service-logo.webp
            'logo' => 'images/clients/addis-general-service-logo.webp',
            'website' => 'https://addisgeneralservice.com/',
        ],
        [
            'name' => 'Dome Interior and Architecture',
            // TODO: supply public/images/clients/dome-interior-logo.webp
            'logo' => 'images/clients/dome-interior-logo.webp',
            'website' => 'https://domeinterior.com',
        ],
        [
            'name' => 'SkillXPlus',
            'logo' => 'images/clients/skillxplus-logo.webp',
            'website' => 'https://skillxplus.com/',
        ],
        [
            'name' => 'Adewire',
            'logo' => 'images/clients/adewire-logo.webp',
            'website' => 'https://adewire.com/',
        ],
        [
            'name' => 'Abel Begena',
            'logo' => 'images/clients/abel-begena-logo.webp',
            'website' => 'https://abelbegena.com/',
        ],
        [
            'name' => 'ZemenStock',
            'logo' => 'images/clients/zemenstock-logo.webp',
            'website' => 'https://zemenstock.com/',
        ],
    ],

    'clients' => [
        [
            'id' => 'rama',
            'name' => 'Rama Manufacturing',
            'name_am' => 'ራማ ማኑፋክቸሪንግ',
            'industry_en' => 'Manufacturing',
            'industry_am' => 'ማምረቻ',
            'business_type' => 'Manufacturing',
            'logo' => 'images/clients/rama.png',
            'screenshot' => 'images/clients/rama.png',
            'screenshot_fit' => 'contain',
            'screenshot_bg' => 'white',
            'challenge_en' => 'Production, stock, and orders need to stay clear in one manufacturing workflow.',
            'challenge_am' => 'ምርት፣ ስቶክ እና ትዕዛዝ በአንድ የማምረቻ ስራ ላይ ግልጽ መሆን አለባቸው።',
            'solution_en' => 'Manufacturing software for production, stock, and orders.',
            'solution_am' => 'ለምርት፣ ለስቶክ እና ለትዕዛዝ የተዘጋጀ የማምረቻ ሶፍትዌር።',
            'result' => '[ADD RESULT]',
            'quote' => '[ADD CLIENT QUOTE]',
        ],
        [
            'id' => 'kiosk',
            'name' => 'Kiosk App',
            'name_am' => 'ኪዮስክ መተግበሪያ',
            'industry_en' => 'Kiosks',
            'industry_am' => 'ኪዮስክ',
            'business_type' => 'Kiosk',
            // TODO: supply public/images/clients/kiosk-logo.webp
            'logo' => 'images/clients/kiosk-logo.webp',
            'screenshot' => 'images/clients/kiosk.jpg',
            'screenshot_fit' => 'contain',
            'challenge_en' => 'Customers need a kiosk they can use on their own.',
            'challenge_am' => 'ደንበኞች በራሳቸው የሚጠቀሙበት ኪዮስክ ያስፈልጋቸዋል።',
            'solution_en' => 'A kiosk and self-service application.',
            'solution_am' => 'ኪዮስክ እና ራስን የማገልገያ መተግበሪያ።',
            'result' => '[ADD RESULT]',
            'quote' => '[ADD CLIENT QUOTE]',
        ],
        [
            'id' => 'taha',
            'name' => 'Taha Furniture',
            'name_am' => 'ታሃ ፈርኒቸር',
            'industry_en' => 'Furniture',
            'industry_am' => 'የቤት ዕቃ',
            'business_type' => 'Furniture',
            // TODO: supply public/images/clients/taha-logo.webp
            'logo' => 'images/clients/taha-logo.webp',
            'screenshot' => 'images/clients/taha.jpg',
            'screenshot_fit' => 'contain',
            'challenge_en' => 'Sales, stock, and orders for a furniture business need one system.',
            'challenge_am' => 'የቤት ዕቃዎች ንግድ ሽያጭ፣ ስቶክ እና ትዕዛዝ አንድ ስርዓት ይፈልጋሉ።',
            'solution_en' => 'A furniture business system for sales, stock, and orders.',
            'solution_am' => 'ለሽያጭ፣ ለስቶክ እና ለትዕዛዝ የቤት ዕቃዎች ንግድ ስርዓት።',
            'result' => '[ADD RESULT]',
            'quote' => '[ADD CLIENT QUOTE]',
        ],
    ],

];
