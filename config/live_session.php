<?php

/*
| Free live session: every word, date, link and person shown on the homepage.
|
| How to use this file
| - Every text has an 'en' and an 'am' version.
| - Anything left as null, '' or [] is hidden on the website. Nothing invented is shown.
| - After editing on the server, run: php artisan optimize:clear && php artisan optimize
| - For a NEW session, change 'id'. The same phone can then register again.
*/

return [

    // false removes the session from the homepage and brings back the normal company hero.
    'enabled' => true,

    // Letters, numbers and dashes. Registrations are grouped by this value.
    'id' => 'live-session-1',

    // TODO: write the real session name.
    'name' => [
        'en' => 'Free Live Session: Software and AI',
        'am' => 'ነፃ የቀጥታ ሴሽን፦ ሶፍትዌር እና AI',
    ],

    /*
    | TODO: set the date. Addis Ababa time, 24-hour clock: 'YYYY-MM-DD HH:MM'.
    | Both clocks are calculated from this one value:
    |   '2027-01-10 14:00' shows 2:00 PM and 8:00 ከሰዓት
    |   '2027-01-10 20:00' shows 8:00 PM and 2:00 ምሽት
    | While this is null the site says "date coming soon" and hides the countdown.
    */
    'starts_at' => null,

    'duration_minutes' => 120,

    // TODO: 'platform' is the name people see. 'join_url' is shown only after registration.
    'platform' => ['en' => 'Online', 'am' => 'በኦንላይን'],
    'join_url' => null,

    'price' => ['en' => 'Free', 'am' => 'ነፃ'],

    'hero' => [
        'eyebrow' => ['en' => 'Free live session', 'am' => 'ነፃ የቀጥታ ሴሽን'],
        'headline' => [
            'en' => 'Turn your idea into software.',
            'am' => 'ሀሳብዎን ወደ ሶፍትዌር ይቀይሩ።',
        ],
        'sub' => [
            'en' => 'A free live session: Is learning software still worth it today? Where do I start? How do I use AI?',
            'am' => 'ነፃ የቀጥታ ሴሽን፦ ሶፍትዌር መማር ዛሬም ያዋጣል? ከየት ልጀምር? AI እንዴት ልጠቀም?',
        ],
        'register' => ['en' => 'Register Free', 'am' => 'ነፃ ይመዝገቡ'],
        'services' => ['en' => 'Our Services', 'am' => 'አገልግሎቶቻችን'],
        'note' => [
            'en' => 'Takes less than 30 seconds.',
            'am' => 'ከ30 ሰከንድ በታች ይወስዳል።',
        ],
    ],

    'labels' => [
        'date' => ['en' => 'Date', 'am' => 'ቀን'],
        'time' => ['en' => 'Time', 'am' => 'ሰዓት'],
        'where' => ['en' => 'Where', 'am' => 'ቦታ'],
        'price' => ['en' => 'Price', 'am' => 'ዋጋ'],
        'starts_in' => ['en' => 'Starts in', 'am' => 'ለመጀመር የቀረው'],
        'days' => ['en' => 'days', 'am' => 'ቀን'],
        'hours' => ['en' => 'hours', 'am' => 'ሰዓት'],
        'minutes' => ['en' => 'min', 'am' => 'ደቂቃ'],
        'seconds' => ['en' => 'sec', 'am' => 'ሰከንድ'],
        'live_now' => ['en' => 'We are live now', 'am' => 'አሁን በቀጥታ ላይ ነን'],
        'ended' => [
            'en' => 'This session has ended. Join our Telegram channel to hear about the next one.',
            'am' => 'ይህ ሴሽን አልቋል። ስለ ቀጣዩ ለመስማት የቴሌግራም ቻናላችንን ይቀላቀሉ።',
        ],
        'date_soon' => [
            'en' => 'The date will be announced soon. Register now and we will let you know.',
            'am' => 'ቀኑ በቅርቡ ይገለጻል። አሁን ይመዝገቡ፣ እናሳውቅዎታለን።',
        ],
    ],

    // 'role' is the option this card preselects in the form (see form.roles).
    'audience' => [
        'title' => ['en' => 'Who is this for?', 'am' => 'ይህ ለማን ነው?'],
        'cards' => [
            [
                'role' => 'business_owner',
                'icon' => 'briefcase',
                'title' => ['en' => 'Business owners and entrepreneurs', 'am' => 'የንግድ ባለቤቶች እና ሥራ ፈጣሪዎች'],
                'text' => [
                    'en' => 'See how AI can help you build and test your idea quickly and at a lower cost.',
                    'am' => 'AI በመጠቀም ሀሳብዎን በፍጥነት እና በአነስተኛ ወጪ እንዴት መገንባት እና መሞከር እንደሚችሉ ይመልከቱ።',
                ],
                'points' => [
                    ['en' => 'Turn an idea into a first website or system', 'am' => 'ሀሳብን ወደ መጀመሪያ ድረ-ገጽ ወይም ሲስተም መቀየር'],
                    ['en' => 'Know what AI can do, and where you need an expert', 'am' => 'AI ምን እንደሚሠራ እና ባለሙያ የት እንደሚያስፈልግ ማወቅ'],
                    ['en' => 'Ask the right questions before you spend money', 'am' => 'ገንዘብ ከማውጣትዎ በፊት ትክክለኛ ጥያቄዎችን መጠየቅ'],
                ],
                'button' => ['en' => 'Register as a business owner', 'am' => 'እንደ ንግድ ባለቤት ይመዝገቡ'],
            ],
            [
                'role' => 'student',
                'icon' => 'graduation-cap',
                'title' => ['en' => 'Students, job seekers and freelancers', 'am' => 'ተማሪዎች፣ ሥራ ፈላጊዎች እና ፍሪላንሰሮች'],
                'text' => [
                    'en' => 'Learn full-stack development the proper way, and build skills you can use for jobs, freelancing or your own product.',
                    'am' => 'ፉል-ስታክ ሶፍትዌር ልማትን በትክክለኛው መንገድ ይማሩ። ለሥራ፣ ለፍሪላንስ ወይም ለራስዎ ምርት የሚጠቅም ክህሎት ይገንቡ።',
                ],
                // The learning path, shown as small steps.
                'path' => ['Requirements', 'SRS', 'HLD / LLD', 'Frontend', 'Backend', 'DevOps'],
                'points' => [
                    ['en' => 'Know where to start and what to learn next', 'am' => 'ከየት እንደሚጀምሩ እና ቀጥሎ ምን እንደሚማሩ ማወቅ'],
                    ['en' => 'See how real teams plan before they code', 'am' => 'እውነተኛ ቡድኖች ኮድ ከመጻፋቸው በፊት እንዴት እንደሚያቅዱ ማየት'],
                ],
                'button' => ['en' => 'Register as a student', 'am' => 'እንደ ተማሪ ይመዝገቡ'],
            ],
        ],
        'services_line' => [
            'en' => 'Need it built for you? Fortix builds software, ERP systems, mobile apps and AI integration for businesses.',
            'am' => 'እኛ እንድንሠራልዎት ይፈልጋሉ? ፎርቲክስ ለንግዶች ሶፍትዌር፣ ERP ሲስተም፣ የሞባይል መተግበሪያ እና የAI ውህደት ይሠራል።',
        ],
        'services_button' => ['en' => 'Talk to us', 'am' => 'ያነጋግሩን'],
    ],

    'learn' => [
        'title' => ['en' => 'What you will learn', 'am' => 'ምን ይማራሉ?'],
        'items' => [
            [
                'icon' => 'lightbulb',
                'title' => ['en' => 'Is software still worth learning?', 'am' => 'ሶፍትዌር መማር አሁንም ያዋጣል?'],
                'text' => ['en' => 'An honest look at what AI changes and what it does not.', 'am' => 'AI ምን እንደሚቀይር እና ምን እንደማይቀይር በግልጽ እንወያያለን።'],
            ],
            [
                'icon' => 'compass',
                'title' => ['en' => 'Where to start', 'am' => 'ከየት መጀመር እንዳለብዎ'],
                'text' => ['en' => 'First steps for complete beginners, without wasting time.', 'am' => 'ለጀማሪዎች ጊዜ ሳያባክኑ የሚወሰዱ የመጀመሪያ እርምጃዎች።'],
            ],
            [
                'icon' => 'sparkles',
                'title' => ['en' => 'AI for websites and systems', 'am' => 'AI ለድረ-ገጽ እና ለሲስተም'],
                'text' => ['en' => 'How to use AI tools to build websites and business systems.', 'am' => 'ድረ-ገጽ እና የንግድ ሲስተም ለመገንባት AI እንዴት እንደሚጠቀሙ።'],
            ],
            [
                'icon' => 'briefcase',
                'title' => ['en' => 'Job and business opportunities', 'am' => 'የሥራ እና የንግድ ዕድሎች'],
                'text' => ['en' => 'Where software skills are useful: jobs, freelancing or your own product.', 'am' => 'የሶፍትዌር ክህሎት የት እንደሚጠቅም፦ ለሥራ፣ ለፍሪላንስ ወይም ለራስዎ ምርት።'],
            ],
            [
                'icon' => 'map',
                'title' => ['en' => 'Roadmap and tools', 'am' => 'የመማሪያ ካርታ እና መሣሪያዎች'],
                'text' => ['en' => 'What to learn, in which order, and with which tools.', 'am' => 'ምን፣ በምን ቅደም ተከተል እና በየትኞቹ መሣሪያዎች እንደሚማሩ።'],
            ],
            [
                'icon' => 'message-circle',
                'title' => ['en' => 'Live Q&A', 'am' => 'የቀጥታ ጥያቄ እና መልስ'],
                'text' => ['en' => 'Ask your own question and get an answer live.', 'am' => 'ጥያቄዎን ይጠይቁ፣ በቀጥታ መልስ ያግኙ።'],
            ],
        ],
    ],

    /*
    | TODO: add the teachers. The section stays hidden while this list is empty.
    | [
    |     'name' => ['en' => 'Full Name', 'am' => 'ሙሉ ስም'],
    |     'role' => ['en' => 'Senior Software Engineer', 'am' => 'ከፍተኛ የሶፍትዌር መሐንዲስ'],
    |     'company' => 'Company name',
    |     'years' => 8,                            // years of experience, or null
    |     'photo' => 'images/teachers/name.webp',  // inside public/, square, about 320x320, or null
    | ],
    */
    'teachers_title' => ['en' => 'Meet your teachers', 'am' => 'አስተማሪዎችዎን ይተዋወቁ'],
    'teachers_years' => ['en' => 'years of experience', 'am' => 'ዓመት ልምድ'],
    'teachers' => [],

    /*
    | TODO: only gifts you can really deliver. Hidden while empty.
    | ['en' => 'Free roadmap PDF for everyone who registers', 'am' => '...'],
    */
    'gifts_title' => ['en' => 'For everyone who joins', 'am' => 'ለሚሳተፉ ሁሉ'],
    'gifts' => [],

    /*
    | Real quotes only, used with the person's permission. Hidden while empty.
    | [
    |     'quote' => ['en' => '...', 'am' => '...'],
    |     'name' => 'Full Name',
    |     'role' => ['en' => 'Shop owner', 'am' => 'የሱቅ ባለቤት'],
    |     'photo' => null,
    | ],
    */
    'testimonials' => [],

    'process' => [
        'title' => ['en' => 'How real software gets built', 'am' => 'እውነተኛ ሶፍትዌር እንዴት ይሠራል?'],
        'steps' => [
            [
                'title' => ['en' => 'Discover', 'am' => 'ማጥናት'],
                'text' => ['en' => 'Understand the problem and write the requirements.', 'am' => 'ችግሩን መረዳት እና መስፈርቶቹን መጻፍ።'],
            ],
            [
                'title' => ['en' => 'Design', 'am' => 'ዲዛይን'],
                'text' => ['en' => 'Plan the screens and the system before coding.', 'am' => 'ኮድ ከመጻፍ በፊት ገጾቹን እና ሲስተሙን ማቀድ።'],
            ],
            [
                'title' => ['en' => 'Build', 'am' => 'ግንባታ'],
                'text' => ['en' => 'Develop in small steps and test each one.', 'am' => 'በትንንሽ ደረጃዎች መገንባት እና እያንዳንዱን መሞከር።'],
            ],
            [
                'title' => ['en' => 'Launch', 'am' => 'ሥራ ማስጀመር'],
                'text' => ['en' => 'Go live, support users and keep improving.', 'am' => 'ወደ ሥራ ማስገባት፣ ተጠቃሚዎችን መደገፍ እና ማሻሻል።'],
            ],
        ],
    ],

    'form' => [
        'title' => ['en' => 'Register for the free session', 'am' => 'ለነፃው ሴሽን ይመዝገቡ'],
        'intro' => ['en' => 'Just your name, phone and one tap.', 'am' => 'ስምዎን እና ስልክዎን ብቻ ያስገቡ።'],
        'name' => ['en' => 'Full name', 'am' => 'ሙሉ ስም'],
        'phone' => ['en' => 'Phone number', 'am' => 'ስልክ ቁጥር'],
        'phone_hint' => ['en' => 'Example: 0912345678 or +251912345678', 'am' => 'ለምሳሌ፦ 0912345678 ወይም +251912345678'],
        'role' => ['en' => 'I am a...', 'am' => 'እኔ...'],
        // The keys are saved in the database. Change the texts freely, not the keys.
        'roles' => [
            'student' => ['en' => 'Student', 'am' => 'ተማሪ'],
            'business_owner' => ['en' => 'Business owner', 'am' => 'የንግድ ባለቤት'],
            'employee' => ['en' => 'Employee', 'am' => 'ተቀጣሪ'],
            'freelancer' => ['en' => 'Freelancer', 'am' => 'ፍሪላንሰር'],
        ],
        'optional' => ['en' => 'Add more details (optional)', 'am' => 'ተጨማሪ መረጃ ይጨምሩ (አማራጭ)'],
        'email' => ['en' => 'Email', 'am' => 'ኢሜይል'],
        'telegram' => ['en' => 'Telegram username', 'am' => 'የቴሌግራም ስም (username)'],
        'goal' => ['en' => 'What do you want to learn?', 'am' => 'ምን መማር ይፈልጋሉ?'],
        'consent' => [
            'en' => 'Fortix may contact me about this session and send me reminders.',
            'am' => 'ፎርቲክስ ስለዚህ ሴሽን እንዲያገኘኝ እና ማስታወሻ እንዲልክልኝ እስማማለሁ።',
        ],
        'submit' => ['en' => 'Register Free', 'am' => 'ነፃ ይመዝገቡ'],
        'sending' => ['en' => 'Sending...', 'am' => 'በመላክ ላይ...'],
    ],

    'errors' => [
        'name_required' => ['en' => 'Please enter your full name.', 'am' => 'እባክዎ ሙሉ ስምዎን ያስገቡ።'],
        'phone_required' => ['en' => 'Please enter your phone number.', 'am' => 'እባክዎ ስልክ ቁጥርዎን ያስገቡ።'],
        'phone_invalid' => ['en' => 'This phone number does not look right. Try 0912345678 or +251912345678.', 'am' => 'ስልክ ቁጥሩ ትክክል አይመስልም። 0912345678 ወይም +251912345678 በሚለው መልክ ይሞክሩ።'],
        'role_required' => ['en' => 'Please choose the one that fits you.', 'am' => 'እባክዎ እርስዎን የሚገልጸውን ይምረጡ።'],
        'email_invalid' => ['en' => 'This email does not look right. You can also leave it empty.', 'am' => 'ኢሜይሉ ትክክል አይመስልም። ባዶ መተውም ይችላሉ።'],
        'telegram_invalid' => ['en' => 'This Telegram username does not look right. You can also leave it empty.', 'am' => 'የቴሌግራም ስሙ ትክክል አይመስልም። ባዶ መተውም ይችላሉ።'],
        'goal_long' => ['en' => 'Please keep this to one short line.', 'am' => 'እባክዎ በአንድ አጭር መስመር ይጻፉ።'],
        'consent_required' => ['en' => 'Please tick this box so we can send you the session details.', 'am' => 'የሴሽኑን መረጃ እንድንልክልዎ እባክዎ ይህን ይምረጡ።'],
        'too_many' => ['en' => 'Too many tries. Please wait one minute and try again.', 'am' => 'ብዙ ጊዜ ሞክረዋል። እባክዎ አንድ ደቂቃ ጠብቀው እንደገና ይሞክሩ።'],
        'expired' => ['en' => 'The page was open for a long time. Please press the button again.', 'am' => 'ገጹ ለረጅም ጊዜ ክፍት ነበር። እባክዎ ቁልፉን እንደገና ይጫኑ።'],
        'failed' => ['en' => 'We could not save your registration. Please try again.', 'am' => 'ምዝገባዎን ማስቀመጥ አልቻልንም። እባክዎ እንደገና ይሞክሩ።'],
        'closed' => ['en' => 'Registration for this session is closed.', 'am' => 'የዚህ ሴሽን ምዝገባ ተዘግቷል።'],
    ],

    'success' => [
        'title' => ['en' => 'You are registered!', 'am' => 'ተመዝግበዋል!'],
        'text' => ['en' => 'Thank you. Your place in the free session is saved.', 'am' => 'እናመሰግናለን። በነፃው ሴሽን ቦታዎ ተይዟል።'],
        'already' => ['en' => 'This phone number was already registered. You are all set.', 'am' => 'ይህ ስልክ ቁጥር አስቀድሞ ተመዝግቧል። ሌላ ምንም አያስፈልግም።'],
        'telegram' => ['en' => 'Join our Telegram channel', 'am' => 'የቴሌግራም ቻናላችንን ይቀላቀሉ'],
        'google' => ['en' => 'Google Calendar', 'am' => 'Google Calendar ላይ ይጨምሩ'],
        'ics' => ['en' => 'Add to calendar', 'am' => 'ወደ ካላንደር ይጨምሩ'],
        'join' => ['en' => 'Open the live link', 'am' => 'የቀጥታ ሊንኩን ይክፈቱ'],
        'join_soon' => ['en' => 'We will share the live link on our Telegram channel before the session.', 'am' => 'የቀጥታ ሊንኩን ከሴሽኑ በፊት በቴሌግራም ቻናላችን እናጋራለን።'],
        'share' => ['en' => 'Share with a friend', 'am' => 'ለጓደኛዎ ያጋሩ'],
        'share_message' => ['en' => 'Join me at this free live session about software and AI.', 'am' => 'ስለ ሶፍትዌር እና AI በሚደረገው ነፃ የቀጥታ ሴሽን አብረን እንሳተፍ።'],
        'another' => ['en' => 'Register another person', 'am' => 'ሌላ ሰው ይመዝግቡ'],
    ],

    'email' => [
        'subject' => ['en' => 'You are registered for the free live session', 'am' => 'ለነፃው የቀጥታ ሴሽን ተመዝግበዋል'],
        'greeting' => ['en' => 'Hello', 'am' => 'ሰላም'],
    ],

    'faq' => [
        ['q' => ['en' => 'Is the session really free?', 'am' => 'ሴሽኑ በእርግጥ ነፃ ነው?'], 'a' => ['en' => 'Yes. Registration and the live session are both free.', 'am' => 'አዎ። ምዝገባውም ሆነ የቀጥታ ሴሽኑ ነፃ ናቸው።']],
        ['q' => ['en' => 'Do I need to know programming?', 'am' => 'ፕሮግራሚንግ ማወቅ አለብኝ?'], 'a' => ['en' => 'No. We start from the basics and explain in simple language.', 'am' => 'አይ። ከመሠረቱ ጀምረን በቀላል ቋንቋ እናብራራለን።']],
        ['q' => ['en' => 'How do I join?', 'am' => 'እንዴት እሳተፋለሁ?'], 'a' => ['en' => 'The session is online. After you register you will see the live link, or we will share it on our Telegram channel before we start.', 'am' => 'ሴሽኑ በኦንላይን ነው። ከተመዘገቡ በኋላ ሊንኩን ያያሉ፣ ወይም ከመጀመራችን በፊት በቴሌግራም ቻናላችን እናጋራዋለን።']],
        ['q' => ['en' => 'Can I join from my phone?', 'am' => 'በስልኬ መሳተፍ እችላለሁ?'], 'a' => ['en' => 'Yes. A phone and an internet connection are enough.', 'am' => 'አዎ። ስልክ እና ኢንተርኔት በቂ ናቸው።']],
        ['q' => ['en' => 'I own a business. Is this useful for me?', 'am' => 'የንግድ ባለቤት ነኝ። ይጠቅመኛል?'], 'a' => ['en' => 'Yes. We show how AI can help you test an idea quickly, and when it is better to work with a software team.', 'am' => 'አዎ። AI ሀሳብዎን በፍጥነት ለመሞከር እንዴት እንደሚረዳ እና ከሶፍትዌር ቡድን ጋር መሥራት መቼ እንደሚሻል እናሳያለን።']],
    ],

    'seo' => [
        'title' => 'ነፃ የቀጥታ ሴሽን · Free Live Session on Software and AI | Fortix',
        'description' => 'ሀሳብዎን ወደ ሶፍትዌር ይቀይሩ። ነፃ የቀጥታ ሴሽን ለተማሪዎች እና ለንግድ ባለቤቶች። Free online session for students and business owners in Ethiopia: where to start, how to use AI, and live Q&A.',
        // 1200x630. Replace the file when the headline changes.
        'image' => 'images/og-live-session.jpg',
    ],

    /*
    | Used when Web Settings in the admin panel has no real value.
    | Placeholder phones are never shown.
    */
    'contact' => [
        'email' => 'info@fortixtechsolution.com',
        // TODO: real office phone, for example '+251 9XX XXX XXX'. Hidden while null.
        'phone' => null,
        'telegram' => 'https://t.me/skillxplus',
    ],
];
