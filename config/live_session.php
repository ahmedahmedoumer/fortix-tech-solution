<?php

/*
| Free live session for business owners: the starting values for the homepage.
|
| Change these in the admin panel: Free session > Session settings.
| What you save there wins over this file. "Restore defaults" brings this file back.
|
| - Every text has an 'en' and an 'am' version. An empty 'am' shows the English text.
| - Anything left as null, '' or [] is hidden on the website. Nothing invented is shown.
*/

return [

    // false removes the session from the homepage and brings back the normal company hero.
    'enabled' => true,

    // Letters, numbers and dashes. Registrations are grouped by this value.
    'id' => 'live-session-1',

    'name' => [
        'en' => 'Software for Business Owners',
        'am' => 'ሶፍትዌር ለንግድ ባለቤቶች',
    ],

    /*
    | The date is easiest to set in the admin panel. Addis Ababa time, 24-hour clock: 'YYYY-MM-DD HH:MM'.
    | Both clocks are calculated from this one value:
    |   '2027-01-10 14:00' shows 2:00 PM and 8:00 ከሰዓት
    |   '2027-01-10 20:00' shows 8:00 PM and 2:00 ምሽት
    | While this is null the site says "date coming soon" and hides the countdown.
    */
    'starts_at' => '2027-01-01 20:00',

    // Length of one evening, and how many evenings in a row at the same time.
    'duration_minutes' => 120,
    'days' => 2,

    // TODO: 'platform' is the name people see. 'join_url' is shown only after registration.
    'platform' => ['en' => 'Online', 'am' => 'በኦንላይን'],
    'join_url' => null,

    'price' => ['en' => 'Free', 'am' => 'ነፃ'],

    'hero' => [
        'eyebrow' => ['en' => 'Free live session for business owners', 'am' => 'ለንግድ ባለቤቶች የተዘጋጀ ነፃ የቀጥታ ሴሽን'],
        'headline' => ['en' => 'Choose the right software', 'am' => 'ትክክለኛውን ሶፍትዌር ይምረጡ፣'],
        // The second line of the headline, in the brand colors.
        'headline_accent' => ['en' => 'before you spend a birr.', 'am' => 'አንድ ብር ከማውጣትዎ በፊት።'],
        'sub' => [
            'en' => 'Learn how software is made, what your business really needs, what to check before you buy, which tools are free, and how to build your own system.',
            'am' => 'ሶፍትዌር እንዴት እንደሚሠራ፣ ንግድዎ ምን እንደሚያስፈልገው፣ ከመግዛትዎ በፊት ምን ማረጋገጥ እንዳለብዎ፣ የትኞቹ ነፃ እንደሆኑ እና የራስዎን ሲስተም እንዴት እንደሚገነቡ ይማሩ።',
        ],
        'register' => ['en' => 'Register Free', 'am' => 'ነፃ ይመዝገቡ'],
        'services' => ['en' => 'Our Services', 'am' => 'አገልግሎቶቻችን'],
        'note' => [
            'en' => 'No technical knowledge needed. Registering takes less than 30 seconds.',
            'am' => 'የቴክኒክ እውቀት አያስፈልግም። ምዝገባው ከ30 ሰከንድ በታች ይወስዳል።',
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
        'next_in' => ['en' => 'Next evening starts in', 'am' => 'ቀጣዩ ምሽት ለመጀመር የቀረው'],
        'evening' => ['en' => 'Evening', 'am' => 'ምሽት'],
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

    // Two small tools visitors can use before the session. Their answers stay on their own phone.
    'try' => [
        'enabled' => true,
        'title' => ['en' => 'Try it on your own business', 'am' => 'በራስዎ ንግድ ይሞክሩት'],
        'intro' => ['en' => 'Two quick tools. No sign-up, and nothing you enter is saved.', 'am' => 'ሁለት ፈጣን መሣሪያዎች። ምዝገባ አያስፈልግም፣ የሚያስገቡትም አይቀመጥም።'],
        'finder' => [
            'title' => ['en' => 'Which software fits you?', 'am' => 'የትኛው ሶፍትዌር ይስማማዎታል?'],
            'question' => ['en' => 'Question', 'am' => 'ጥያቄ'],
            'result' => ['en' => 'A good first idea for you', 'am' => 'ለእርስዎ ጥሩ የመጀመሪያ ሀሳብ'],
            'again' => ['en' => 'Start again', 'am' => 'እንደገና ይጀምሩ'],
            'button' => ['en' => 'Register and learn more', 'am' => 'ይመዝገቡ እና የበለጠ ይወቁ'],
            // The keys are used by initFinder() in resources/js/live-session.js.
            'questions' => [
                'records' => [
                    'text' => ['en' => 'Where do you write sales and stock today?', 'am' => 'ዛሬ ሽያጭ እና ስቶክ የሚመዘግቡት የት ነው?'],
                    'answers' => [
                        'paper' => ['en' => 'On paper, or in my head', 'am' => 'በወረቀት ወይም በጭንቅላቴ'],
                        'sheet' => ['en' => 'In Excel or on my phone', 'am' => 'በExcel ወይም በስልኬ'],
                        'software' => ['en' => 'In software already', 'am' => 'አስቀድሞ በሶፍትዌር'],
                    ],
                ],
                'people' => [
                    'text' => ['en' => 'How many people would use it?', 'am' => 'ስንት ሰዎች ይጠቀሙበታል?'],
                    'answers' => [
                        'one' => ['en' => 'Just me', 'am' => 'እኔ ብቻ'],
                        'few' => ['en' => '2 to 10 people', 'am' => 'ከ2 እስከ 10 ሰዎች'],
                        'many' => ['en' => 'More than 10', 'am' => 'ከ10 በላይ'],
                    ],
                ],
                'process' => [
                    'text' => ['en' => 'Is your way of working special?', 'am' => 'የአሠራር ሂደትዎ ልዩ ነው?'],
                    'answers' => [
                        'usual' => ['en' => 'No, like most businesses', 'am' => 'አይ፣ እንደ አብዛኛው ንግድ ነው'],
                        'some' => ['en' => 'A few things are different', 'am' => 'ጥቂት ነገሮች ይለያሉ'],
                        'special' => ['en' => 'Yes, very different', 'am' => 'አዎ፣ በጣም ይለያል'],
                    ],
                ],
            ],
            'results' => [
                'free' => [
                    'title' => ['en' => 'Start with free software', 'am' => 'በነፃ ሶፍትዌር ይጀምሩ'],
                    'text' => ['en' => 'A free tool is often enough to get organized. Learn which one to try first, and when you will outgrow it.', 'am' => 'ለመደራጀት ብዙ ጊዜ ነፃ መሣሪያ በቂ ነው። የትኛውን መጀመሪያ መሞከር እንዳለብዎ እና መቼ እንደማይበቃዎት ይማሩ።'],
                ],
                'choose' => [
                    'title' => ['en' => 'Look at ready-made software', 'am' => 'የተዘጋጁ ሶፍትዌሮችን ይመልከቱ'],
                    'text' => ['en' => 'Others have already solved most of what you need. Learn how to compare offers before you pay.', 'am' => 'የሚያስፈልግዎትን አብዛኛውን ሌሎች ቀድመው ፈትተውታል። ከመክፈልዎ በፊት አማራጮችን እንዴት ማወዳደር እንደሚችሉ ይማሩ።'],
                ],
                'build' => [
                    'title' => ['en' => 'Think about your own system', 'am' => 'የራስዎን ሲስተም ያስቡ'],
                    'text' => ['en' => 'Ready-made software may not fit the way you work. Learn what to write down before anyone starts building.', 'am' => 'የተዘጋጀ ሶፍትዌር ከአሠራርዎ ጋር ላይስማማ ይችላል። መገንባት ከመጀመሩ በፊት ምን መጻፍ እንዳለብዎ ይማሩ።'],
                ],
            ],
        ],
        'calculator' => [
            'title' => ['en' => 'What does manual work cost you?', 'am' => 'በእጅ የሚሠራ ሥራ ምን ያህል ያስወጣዎታል?'],
            'intro' => ['en' => 'These are example numbers. Move the sliders to yours.', 'am' => 'እነዚህ ምሳሌ ቁጥሮች ናቸው። ወደ እርስዎ ቁጥሮች ያስተካክሉ።'],
            // [lowest, highest, step, example]
            'fields' => [
                'people' => ['label' => ['en' => 'People who do paperwork', 'am' => 'የወረቀት ሥራ የሚሠሩ ሰዎች'], 'range' => [1, 30, 1, 2]],
                'hours' => ['label' => ['en' => 'Hours each person spends per week', 'am' => 'እያንዳንዱ ሰው በሳምንት የሚያጠፋው ሰዓት'], 'range' => [1, 40, 1, 5]],
                'pay' => ['label' => ['en' => 'Cost of one work hour, in birr', 'am' => 'የአንድ የሥራ ሰዓት ወጪ በብር'], 'range' => [20, 1000, 10, 100]],
            ],
            'result' => ['en' => 'birr every month', 'am' => 'ብር በየወሩ'],
            'hours_result' => ['en' => 'hours of work every month', 'am' => 'የሥራ ሰዓት በየወሩ'],
            'note' => ['en' => 'Software will not remove all of it. In the session you learn which part it can.', 'am' => 'ሶፍትዌር ሁሉንም አያስቀርም። የትኛውን ክፍል ሊያስቀር እንደሚችል በሴሽኑ ይማራሉ።'],
        ],
    ],

    'ticket' => [
        'label' => ['en' => 'Free ticket', 'am' => 'ነፃ ትኬት'],
        'your_name' => ['en' => 'Your name here', 'am' => 'ስምዎ እዚህ ይሆናል'],
        'hint' => ['en' => 'Your ticket fills in as you type.', 'am' => 'ሲጽፉ ትኬትዎ ይሞላል።'],
        'joining' => ['en' => 'I am joining', 'am' => 'እኔም እሳተፋለሁ'],
        'save' => ['en' => 'Share my ticket picture', 'am' => 'የትኬቴን ምስል አጋራ'],
    ],

    // 'icon' must be one of LiveSession::ICONS.
    'learn' => [
        'title' => ['en' => 'What we will cover', 'am' => 'የምንሸፍናቸው ርዕሶች'],
        'intro' => ['en' => 'Seven questions every owner should be able to answer before paying for software.', 'am' => 'ማንኛውም የንግድ ባለቤት ለሶፍትዌር ከመክፈሉ በፊት ሊመልሳቸው የሚገቡ ሰባት ጥያቄዎች።'],
        'items' => [
            [
                'icon' => 'lightbulb',
                'title' => ['en' => 'What is software, really?', 'am' => 'ሶፍትዌር በእርግጥ ምንድን ነው?'],
                'text' => ['en' => 'Plain language, no jargon: what software does in a shop, a factory, an office or a restaurant.', 'am' => 'በቀላል ቋንቋ፦ ሶፍትዌር በሱቅ፣ በፋብሪካ፣ በቢሮ ወይም በሬስቶራንት ውስጥ ምን እንደሚሠራ።'],
            ],
            [
                'icon' => 'code-2',
                'title' => ['en' => 'How is it made?', 'am' => 'እንዴት ይሠራል?'],
                'text' => ['en' => 'The steps from idea to launch, and why time and price can differ so much.', 'am' => 'ከሀሳብ እስከ ሥራ ማስጀመር ያሉ ደረጃዎች፣ እና ጊዜውና ዋጋው ለምን እንደሚለያይ።'],
            ],
            [
                'icon' => 'compass',
                'title' => ['en' => 'Which software do I need?', 'am' => 'የትኛው ሶፍትዌር ያስፈልገኛል?'],
                'text' => ['en' => 'Start from your daily problem, then match it to the right kind of system.', 'am' => 'ከዕለት ተዕለት ችግርዎ ይጀምሩ፣ ከዚያ ከትክክለኛው የሲስተም ዓይነት ጋር ያዛምዱት።'],
            ],
            [
                'icon' => 'badge-check',
                'title' => ['en' => 'What should I check before I buy?', 'am' => 'ከመግዛቴ በፊት ምን ላረጋግጥ?'],
                'text' => ['en' => 'The criteria that protect your money: ownership, support, total cost and more.', 'am' => 'ገንዘብዎን የሚጠብቁ መስፈርቶች፦ ባለቤትነት፣ ድጋፍ፣ ጠቅላላ ወጪ እና ሌሎችም።'],
            ],
            [
                'icon' => 'gift',
                'title' => ['en' => 'What can I use for free?', 'am' => 'በነፃ ምን መጠቀም እችላለሁ?'],
                'text' => ['en' => 'Free software for your business, and what “free” does and does not include.', 'am' => 'ለንግድዎ የሚሆኑ ነፃ ሶፍትዌሮች፣ እና “ነፃ” ምን እንደሚያካትት እና እንደማያካትት።'],
            ],
            [
                'icon' => 'trending-up',
                'title' => ['en' => 'What is happening in the market?', 'am' => 'ገበያው ምን ይመስላል?'],
                'text' => ['en' => 'What businesses are asking for, and where software creates new opportunities.', 'am' => 'ንግዶች ምን እየፈለጉ እንደሆነ፣ እና ሶፍትዌር የት አዲስ ዕድል እንደሚፈጥር።'],
            ],
            [
                'icon' => 'wrench',
                'title' => ['en' => 'How do I build my own system?', 'am' => 'የራሴን ሲስተም እንዴት ልገንባ?'],
                'text' => ['en' => 'Which tools to use, what AI can do for you, and when to bring in a team.', 'am' => 'የትኞቹን መሣሪያዎች እንደሚጠቀሙ፣ AI ምን እንደሚሠራልዎ እና ቡድን መቼ እንደሚያስፈልግ።'],
            ],
        ],
    ],

    // 'interest' is the option each card preselects in the form (see form.interests).
    'ways' => [
        'title' => ['en' => 'Three ways to get software', 'am' => 'ሶፍትዌር የሚያገኙባቸው ሦስት መንገዶች'],
        'intro' => ['en' => 'Which one fits your business? Pick one and we will talk about it in the session.', 'am' => 'ለንግድዎ የሚስማማው የትኛው ነው? አንዱን ይምረጡ፣ በሴሽኑ እንወያይበታለን።'],
        'labels' => [
            'best' => ['en' => 'Best when', 'am' => 'የሚሻለው'],
            'cost' => ['en' => 'Cost', 'am' => 'ወጪ'],
            'watch' => ['en' => 'Watch out for', 'am' => 'ይጠንቀቁ'],
        ],
        'cards' => [
            [
                'interest' => 'free',
                'icon' => 'gift',
                'title' => ['en' => 'Use free software', 'am' => 'ነፃ ሶፍትዌር መጠቀም'],
                'best' => ['en' => 'You are starting small and want to get organized now.', 'am' => 'በትንሹ ሲጀምሩ እና አሁኑኑ መደራጀት ሲፈልጉ።'],
                'cost' => ['en' => 'No license fee. You may still pay for setup, internet or hosting.', 'am' => 'የፈቃድ ክፍያ የለውም። ለማዋቀር፣ ለኢንተርኔት ወይም ለሆስቲንግ ሊከፍሉ ይችላሉ።'],
                'watch' => ['en' => 'Limits on users or features, and little support.', 'am' => 'የተጠቃሚ ወይም የአገልግሎት ገደብ፣ እና አነስተኛ ድጋፍ።'],
                'button' => ['en' => 'I want to start free', 'am' => 'በነፃ መጀመር እፈልጋለሁ'],
            ],
            [
                'interest' => 'choose',
                'icon' => 'shopping-bag',
                'title' => ['en' => 'Buy ready-made software', 'am' => 'የተዘጋጀ ሶፍትዌር መግዛት'],
                'best' => ['en' => 'Your work is similar to other businesses: sales, stock, accounting.', 'am' => 'ሥራዎ ከሌሎች ንግዶች ጋር ሲመሳሰል፦ ሽያጭ፣ ስቶክ፣ ሂሳብ።'],
                'cost' => ['en' => 'A monthly or yearly fee, sometimes with a setup fee.', 'am' => 'ወርሃዊ ወይም ዓመታዊ ክፍያ፣ አንዳንዴም የማዋቀሪያ ክፍያ።'],
                'watch' => ['en' => 'Whether you can take your data with you if you leave.', 'am' => 'ሲያቆሙ መረጃዎን ይዘው መውጣት መቻልዎን።'],
                'button' => ['en' => 'Help me choose', 'am' => 'ለመምረጥ እርዱኝ'],
            ],
            [
                'interest' => 'build',
                'icon' => 'wrench',
                'title' => ['en' => 'Build your own system', 'am' => 'የራስዎን ሲስተም መገንባት'],
                'best' => ['en' => 'Your process is special, or the software is your business idea.', 'am' => 'የአሠራር ሂደትዎ የተለየ ሲሆን፣ ወይም ሶፍትዌሩ ራሱ የንግድ ሀሳብዎ ሲሆን።'],
                'cost' => ['en' => 'A larger first investment, then regular maintenance.', 'am' => 'ከፍ ያለ የመጀመሪያ ወጪ፣ ከዚያ ቋሚ ጥገና።'],
                'watch' => ['en' => 'Starting without written requirements.', 'am' => 'መስፈርቶችን በጽሑፍ ሳያዘጋጁ መጀመር።'],
                'button' => ['en' => 'I want to build', 'am' => 'መገንባት እፈልጋለሁ'],
            ],
        ],
    ],

    'checklist' => [
        'title' => ['en' => '8 checks before you buy', 'am' => 'ከመግዛትዎ በፊት 8 ማረጋገጫዎች'],
        'intro' => ['en' => 'Thinking about a software offer right now? Tick what you already know.', 'am' => 'አሁን የቀረበልዎ ሶፍትዌር አለ? አስቀድመው የሚያውቁትን ምልክት ያድርጉ።'],
        'items' => [
            ['en' => 'It solves a problem my team has every day', 'am' => 'ቡድኔ በየቀኑ የሚገጥመውን ችግር ይፈታል'],
            ['en' => 'I know the total cost: setup, monthly fee, training and support', 'am' => 'ጠቅላላ ወጪውን አውቃለሁ፦ ማዋቀር፣ ወርሃዊ ክፍያ፣ ሥልጠና እና ድጋፍ'],
            ['en' => 'I own my data and can export it', 'am' => 'መረጃው የእኔ ነው፣ ማውጣትም እችላለሁ'],
            ['en' => 'I tried it with my own products or customers', 'am' => 'በራሴ ምርቶች ወይም ደንበኞች ሞክሬዋለሁ'],
            ['en' => 'It works on our phones and with our internet', 'am' => 'በስልኮቻችን እና በእኛ ኢንተርኔት ይሠራል'],
            ['en' => 'It fits how we work here: language, birr and tax', 'am' => 'ከእኛ አሠራር ጋር ይስማማል፦ ቋንቋ፣ ብር እና ግብር'],
            ['en' => 'I know who helps me when something breaks, and how fast', 'am' => 'ችግር ሲፈጠር ማን እና በምን ያህል ፍጥነት እንደሚረዳኝ አውቃለሁ'],
            ['en' => 'My data is backed up and only the right people can see it', 'am' => 'መረጃዬ ምትኬ አለው፣ የሚያዩትም የተፈቀደላቸው ሰዎች ብቻ ናቸው'],
        ],
        'progress' => ['en' => 'checked', 'am' => 'ተረጋግጧል'],
        'results' => [
            'low' => ['en' => 'Do not pay yet. Bring your open questions to the session.', 'am' => 'ገና አይክፈሉ። ያልተመለሱ ጥያቄዎችዎን ይዘው ወደ ሴሽኑ ይምጡ።'],
            'mid' => ['en' => 'Good start. Ask the seller about the points that are left.', 'am' => 'ጥሩ ጅምር ነው። ስለቀሩት ነጥቦች ሻጩን ይጠይቁ።'],
            'high' => ['en' => 'You are ready to talk about price.', 'am' => 'ስለ ዋጋ ለመነጋገር ዝግጁ ነዎት።'],
        ],
    ],

    'tools' => [
        'title' => ['en' => 'Tools worth knowing', 'am' => 'ሊያውቋቸው የሚገቡ መሣሪያዎች'],
        'free_title' => ['en' => 'Free software to start with', 'am' => 'ለመጀመር የሚሆኑ ነፃ ሶፍትዌሮች'],
        // Check each tool's current plan before the session: free plans can change.
        'free' => [
            ['name' => 'Google Sheets', 'text' => ['en' => 'Stock, sales and expense lists. Free with a Google account.', 'am' => 'የስቶክ፣ የሽያጭ እና የወጪ ዝርዝር። በGoogle አካውንት ነፃ።']],
            ['name' => 'Google Business Profile', 'text' => ['en' => 'Show your business on Google Search and Maps.', 'am' => 'ንግድዎን በGoogle ፍለጋ እና ካርታ ላይ ያሳዩ።']],
            ['name' => 'Loyverse POS', 'text' => ['en' => 'Sales and stock on a phone. The basic app is free, add-ons are paid.', 'am' => 'ሽያጭ እና ስቶክ በስልክ። መሠረታዊው ነፃ ነው፣ ተጨማሪዎቹ ይከፈልባቸዋል።']],
            ['name' => 'Odoo Community · ERPNext', 'text' => ['en' => 'Open-source business systems. Free to use, but hosting and setup cost money.', 'am' => 'ክፍት ምንጭ የንግድ ሲስተሞች። መጠቀም ነፃ ነው፣ ሆስቲንግ እና ማዋቀር ግን ወጪ አላቸው።']],
        ],
        'build_title' => ['en' => 'Tools to build your own', 'am' => 'የራስዎን ለመገንባት የሚረዱ መሣሪያዎች'],
        'build' => [
            ['name' => 'AI assistants', 'text' => ['en' => 'Plan, write and test a first version faster.', 'am' => 'የመጀመሪያውን ሥሪት በፍጥነት ለማቀድ፣ ለመጻፍ እና ለመሞከር።']],
            ['name' => 'WordPress · WooCommerce', 'text' => ['en' => 'Company websites and online shops.', 'am' => 'የኩባንያ ድረ-ገጽ እና የኦንላይን ሱቅ።']],
            ['name' => 'Laravel · React', 'text' => ['en' => 'Custom web systems, such as stock or ERP.', 'am' => 'እንደ ስቶክ ወይም ERP ያሉ ልዩ የድረ-ገጽ ሲስተሞች።']],
            ['name' => 'Flutter', 'text' => ['en' => 'One mobile app for Android and iPhone.', 'am' => 'ለAndroid እና ለiPhone የሚሆን አንድ የሞባይል መተግበሪያ።']],
        ],
        'services_line' => [
            'en' => 'Need it built for you? Fortix builds software, ERP systems, mobile apps and AI integration for businesses.',
            'am' => 'እኛ እንድንሠራልዎት ይፈልጋሉ? ፎርቲክስ ለንግዶች ሶፍትዌር፣ ERP ሲስተም፣ የሞባይል መተግበሪያ እና የAI ውህደት ይሠራል።',
        ],
        'services_button' => ['en' => 'Talk to us', 'am' => 'ያነጋግሩን'],
    ],

    /*
    | TODO: add the teachers. The section stays hidden while this list is empty.
    | [
    |     'name' => ['en' => 'Full Name', 'am' => 'ሙሉ ስም'],
    |     'role' => ['en' => 'Senior Software Engineer', 'am' => 'ከፍተኛ የሶፍትዌር መሐንዲስ'],
    |     'company' => 'Company name',
    |     'years' => 8,                            // years of experience, or null
    |     'photo' => null,  // easiest to upload in the admin panel
    | ],
    */
    'teachers_title' => ['en' => 'Meet your teachers', 'am' => 'አስተማሪዎችዎን ይተዋወቁ'],
    'teachers_years' => ['en' => 'years of experience', 'am' => 'ዓመት ልምድ'],
    'teachers' => [],

    /*
    | TODO: only gifts you can really deliver. Hidden while empty.
    | ['en' => 'Software buying checklist (PDF)', 'am' => '...'],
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
        'title' => ['en' => 'How software gets built', 'am' => 'ሶፍትዌር እንዴት ይገነባል?'],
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
        'intro' => ['en' => 'Your name, your phone and one tap.', 'am' => 'ስምዎን፣ ስልክዎን እና የንግድ ዓይነትዎን ብቻ ያስገቡ።'],
        'name' => ['en' => 'Full name', 'am' => 'ሙሉ ስም'],
        'phone' => ['en' => 'Phone number', 'am' => 'ስልክ ቁጥር'],
        'phone_hint' => ['en' => 'Example: 0912345678 or +251912345678', 'am' => 'ለምሳሌ፦ 0912345678 ወይም +251912345678'],
        'business_type' => ['en' => 'Your business', 'am' => 'የንግድ ዓይነትዎ'],
        // The keys are saved in the database. Change the texts freely, not the keys.
        // More types can be added in the admin panel under "Business types".
        'business_types' => [
            'retail' => ['en' => 'Shop / retail', 'am' => 'ሱቅ / ችርቻሮ'],
            'trade' => ['en' => 'Import, export, wholesale', 'am' => 'አስመጪ፣ ላኪ፣ ጅምላ'],
            'manufacturing' => ['en' => 'Manufacturing', 'am' => 'ማምረቻ'],
            'hospitality' => ['en' => 'Restaurant, cafe, hotel', 'am' => 'ሬስቶራንት፣ ካፌ፣ ሆቴል'],
            'services' => ['en' => 'Services / office', 'am' => 'አገልግሎት / ቢሮ'],
            'starting' => ['en' => 'Not started yet', 'am' => 'ገና አልጀመርኩም'],
        ],
        'business_type_other' => ['en' => 'Other', 'am' => 'ሌላ'],
        'interest' => ['en' => 'What do you need most? (optional)', 'am' => 'በጣም የሚፈልጉት ምንድን ነው? (አማራጭ)'],
        'interests' => [
            'understand' => ['en' => 'Understand software', 'am' => 'ሶፍትዌርን መረዳት'],
            'choose' => ['en' => 'Choose what to buy', 'am' => 'የምገዛውን መምረጥ'],
            'free' => ['en' => 'Find free software', 'am' => 'ነፃ ሶፍትዌር ማግኘት'],
            'build' => ['en' => 'Build my own system', 'am' => 'የራሴን ሲስተም መገንባት'],
        ],
        // Asked in the first version of the form. Kept so old registrations stay readable.
        'roles' => [
            'student' => ['en' => 'Student', 'am' => 'ተማሪ'],
            'business_owner' => ['en' => 'Business owner', 'am' => 'የንግድ ባለቤት'],
            'employee' => ['en' => 'Employee', 'am' => 'ተቀጣሪ'],
            'freelancer' => ['en' => 'Freelancer', 'am' => 'ፍሪላንሰር'],
        ],
        'business_name' => ['en' => 'Business name', 'am' => 'የንግድዎ ስም'],
        'optional' => ['en' => 'Add more details (optional)', 'am' => 'ተጨማሪ መረጃ ይጨምሩ (አማራጭ)'],
        'email' => ['en' => 'Email', 'am' => 'ኢሜይል'],
        'telegram' => ['en' => 'Telegram username', 'am' => 'የቴሌግራም ስም (username)'],
        'goal' => ['en' => 'What problem should software solve for you?', 'am' => 'ሶፍትዌር የትኛውን ችግር እንዲፈታልዎ ይፈልጋሉ?'],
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
        'business_type_required' => ['en' => 'Please choose your type of business.', 'am' => 'እባክዎ የንግድ ዓይነትዎን ይምረጡ።'],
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
        'share_message' => ['en' => 'Free live session for business owners: how to choose, get or build the right software. Join me!', 'am' => 'ለንግድ ባለቤቶች የተዘጋጀ ነፃ የቀጥታ ሴሽን፦ ትክክለኛውን ሶፍትዌር እንዴት መምረጥ፣ ማግኘት ወይም መገንባት እንደሚቻል። አብረን እንሳተፍ!'],
        'another' => ['en' => 'Register another person', 'am' => 'ሌላ ሰው ይመዝግቡ'],
    ],

    'email' => [
        'subject' => ['en' => 'You are registered for the free live session', 'am' => 'ለነፃው የቀጥታ ሴሽን ተመዝግበዋል'],
        'greeting' => ['en' => 'Hello', 'am' => 'ሰላም'],
    ],

    'faq' => [
        ['q' => ['en' => 'Is the session really free?', 'am' => 'ሴሽኑ በእርግጥ ነፃ ነው?'], 'a' => ['en' => 'Yes. Registration and the live session are both free, and you do not have to buy anything.', 'am' => 'አዎ። ምዝገባውም ሆነ የቀጥታ ሴሽኑ ነፃ ናቸው፣ ምንም የመግዛት ግዴታ የለብዎትም።']],
        ['q' => ['en' => 'I am not a technical person. Will I understand it?', 'am' => 'የቴክኒክ ሰው አይደለሁም። ይገባኛል?'], 'a' => ['en' => 'Yes. It is made for owners and managers. We use simple language and everyday business examples.', 'am' => 'አዎ። ለባለቤቶች እና ለሥራ አስኪያጆች የተዘጋጀ ነው። ቀላል ቋንቋ እና የዕለት ተዕለት የንግድ ምሳሌዎችን እንጠቀማለን።']],
        ['q' => ['en' => 'My business is small. Is software worth it for me?', 'am' => 'ንግዴ ትንሽ ነው። ሶፍትዌር ያዋጣኛል?'], 'a' => ['en' => 'Sometimes a free tool is enough, and sometimes you do not need software yet. We show you how to decide.', 'am' => 'አንዳንዴ ነፃ መሣሪያ በቂ ነው፣ አንዳንዴም ገና ሶፍትዌር አያስፈልግዎትም። እንዴት እንደሚወስኑ እናሳያለን።']],
        ['q' => ['en' => 'How do I join?', 'am' => 'እንዴት እሳተፋለሁ?'], 'a' => ['en' => 'The session is online, and a phone is enough. You will see the live link after you register, or we will share it on our Telegram channel before we start.', 'am' => 'ሴሽኑ በኦንላይን ነው፣ ስልክ በቂ ነው። ከተመዘገቡ በኋላ ሊንኩን ያያሉ፣ ወይም ከመጀመራችን በፊት በቴሌግራም ቻናላችን እናጋራዋለን።']],
        ['q' => ['en' => 'Can Fortix build the software for me?', 'am' => 'ፎርቲክስ ሶፍትዌሩን ሊሠራልኝ ይችላል?'], 'a' => ['en' => 'Yes, that is our work. The session itself helps you decide what you need first, whoever you choose to work with.', 'am' => 'አዎ፣ ሥራችን ነው። ሴሽኑ ግን ከማንም ጋር ቢሠሩ መጀመሪያ ምን እንደሚያስፈልግዎ እንዲወስኑ ይረዳዎታል።']],
    ],

    'seo' => [
        'title' => 'Free Live Session for Business Owners: Choose the Right Software | Fortix',
        'description' => 'What software is, what to check before you buy, which tools are free and how to build your own system. A free online session for business owners in Ethiopia. ነፃ የቀጥታ ሴሽን ለንግድ ባለቤቶች።',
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
