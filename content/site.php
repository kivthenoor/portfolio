<?php
/**
 * All the words on the site live here. Edit this file to change the portfolio;
 * the templates only read it.
 *
 * Anything set to null or '' is hidden on the page. Items marked TODO are
 * placeholders for details that are not public yet.
 */

declare(strict_types=1);
defined('PORTFOLIO') || exit;

return [

    // ── Who you are ─────────────────────────────────────────────────────
    'person' => [
        'name'      => 'Akif Fauzi',
        'short'     => 'Akif',
        'role'      => 'Senior Mobile Apps Developer',
        'location'  => 'Nilai, Negeri Sembilan, Malaysia',
        'since'     => 2018,
        'headline'  => 'I build mobile apps that people in Malaysia open every day.',
        'intro'     => 'Android first (Kotlin and Java), with iOS, Huawei, Flutter, Kotlin Multiplatform and React Native when the product needs them. '
                     . 'I lead mobile at TheNoor, a Muslim lifestyle app with more than a million downloads on Google Play, and build offline-first apps of my own.',
        'available' => 'Open to senior and lead mobile roles, and to freelance app projects.', // set to '' to hide
    ],

    // ── Contact. Empty values are not shown. ────────────────────────────
    'contact' => [
        'linkedin' => 'https://www.linkedin.com/in/muhammad-akif-822b4712b/',
        'github'   => 'https://github.com/kivthenoor',
        'github_old' => 'https://github.com/kivfauzi',
        'email'    => '', // TODO: add a personal email if you want one on the site
        'coffee'   => 'https://buymeacoffee.com/kiv_fauzi',
    ],

    // ── Numbers in the strip under the intro. Keep them verifiable. ─────
    'stats' => [
        // count = the number the counter animates to; value is shown when animation is off.
        ['value' => '8 yrs', 'count' => 8,   'suffix' => ' yrs', 'label' => 'building mobile apps, since 2018'],
        ['value' => '1M+',   'count' => 1,   'suffix' => 'M+',   'label' => 'downloads of TheNoor on Google Play'],
        ['value' => '670+',  'count' => 670, 'suffix' => '+',    'label' => 'commits as main author of TheNoor Android'],
        ['value' => '16',    'count' => 16,  'suffix' => '',     'label' => 'personal apps across five stacks'],
    ],

    // ── Featured work: problem, role, one decision, outcome. ────────────
    'featured' => [
        [
            'id'      => 'thenoor',
            'name'    => 'TheNoor',
            'kind'    => 'Work · Noor Luminous',
            'tagline' => 'A Muslim lifestyle and worship app: Quran reading and audio, prayer times, azan alerts, donations and commerce.',
            'stack'   => ['Kotlin', 'Java', 'Android', 'iOS', 'Huawei', 'WorkManager', 'GitHub Actions'],
            'accent'  => 'noor',
            'problem' => 'Prayer-time alerts are the reason many people open TheNoor, and some phones were missing them or showing stale times. The Android app also had to keep growing (Quran, hafazan, eBooks, tablets) without breaking a million-download production app.',
            'role'    => 'I own Android, iOS and Huawei delivery and I am the main author of the current Android codebase (670+ commits). I review code from the outsourced iOS team and mentor an Android developer who joined as an intern.',
            'decision'=> 'For azan reliability I did not only patch the alarm code. I added a WorkManager watchdog and a health log next to the alarms, so a missed or stale alert shows up as a recorded failure instead of a silent one.',
            'outcome' => 'A GitHub Actions pipeline I wrote checks resources, builds, runs lint and 213 unit tests on every push and can build a signed release. On top of that: a word-by-word hafazan test in the Mushaf using speech recognition, an EPUB reader written from scratch, and two-page Mushaf reading on tablets and foldables.',
            'links'   => [
                ['label' => 'Google Play', 'url' => 'https://play.google.com/store/apps/details?id=com.thenoor.app'],
            ],
            'note'    => 'Company code is private.',
            // Real recordings and screenshots. Paths are relative to assets/media/.
            'media'   => [
                'phone_video'  => 'thenoor-tajwid.mp4',
                'phone_poster' => 'thenoor-tajwid-poster.webp',
                'shots' => [
                    ['src' => 'thenoor-tajwid-ikhfa.webp',    'alt' => "TheNoor on iPhone: the tajwid card for Ikhfa' Haqiqi, with the colour, harakat count and a Listen button", 'caption' => "Tajwid card: Ikhfa' Haqiqi"],
                    ['src' => 'thenoor-tajwid-colours.webp',  'alt' => 'TheNoor on iPhone: the tajwid colour guide following the KDN guideline used in Malaysia', 'caption' => 'Colour guide (KDN)'],
                    ['src' => 'thenoor-tajwid-madlazim.webp', 'alt' => 'TheNoor on iPhone: the tajwid card for Mad Lazim, stretched six harakat', 'caption' => 'Tajwid card: Mad Lazim'],
                ],
                'tablet' => ['video' => 'thenoor-ipad-mushaf.mp4', 'poster' => 'thenoor-ipad-mushaf.webp', 'caption' => 'Two-page Mushaf with translation columns on iPad', 'alt' => 'TheNoor on iPad: two Mushaf pages side by side with English translation columns on the outer edges'],
            ],
        ],
        [
            'id'      => 'sepangkita',
            'name'    => 'SepangKita',
            'kind'    => 'Personal · Android and iOS',
            'tagline' => 'Flood watch for the Sepang community: river levels, flood gauges, sirens, rainfall, CCTV and alerts when water near you rises.',
            'stack'   => ['Kotlin', 'Jetpack Compose', 'SwiftUI', 'WorkManager', 'GitHub Actions'],
            'accent'  => 'river',
            'problem' => 'Flood data for Sepang is public but spread across JPS and MET Malaysia pages, and several flood gauges had stopped reporting months ago while still showing "danger".',
            'role'    => 'Solo: product, design, Android (Kotlin and Compose), iOS (SwiftUI), release pipeline.',
            'decision'=> 'A reading only counts when its station is online and recent: 3 hours for river levels and rain, 26 hours for flood gauges and sirens. Dead stations show "No data" instead of a false alarm, and you are only alerted when a station goes up a level.',
            'outcome' => 'Signed APKs built by GitHub Actions and published in a public releases repo (version 1.0.3). The in-app updater checks the APK\'s SHA-256 before installing. The app works in Malay and English and falls back to the last saved data when the network fails.',
            'links'   => [
                ['label' => 'Releases and APK', 'url' => 'https://github.com/kivthenoor/sepangkita-releases'],
            ],
            'note'    => 'Source is private; not an official JPS app.',
            'media'   => [
                'phone_image' => 'sepangkita-home.webp',
                'shots' => [
                    ['src' => 'sepangkita-home.webp', 'alt' => 'SepangKita home: Sepang is safe, 29 active stations, none needing attention, and a MET thunderstorm warning', 'caption' => 'Home: district status'],
                    ['src' => 'sepangkita-cctv.webp', 'alt' => 'SepangKita Flood CCTV: live JPS camera images of rivers in Sepang', 'caption' => 'Live JPS flood cameras'],
                ],
            ],
        ],
        [
            'id'      => 'gocoffee',
            'name'    => 'Go Coffee',
            'kind'    => 'Personal · Concept for a local shop',
            'tagline' => 'Order-ahead pickup for a Malaysian coffee shop, plus a staff app that takes the orders and prints receipts on a Sunmi V2.',
            'stack'   => ['Flutter', 'Dart', 'Riverpod', 'Drift (SQLite)', 'Sunmi printer'],
            'accent'  => 'coffee',
            'problem' => 'A small coffee shop wants customers to order ahead and collect, but has no backend, no budget for one yet, and a counter that runs on a Sunmi V2 handheld.',
            'role'    => 'Solo: both apps, from the menu data and pricing rules to the receipt layout.',
            'decision'=> 'The staff app runs a small HTTP server over the shop Wi-Fi, so the two apps talk without any cloud service. Screens only see repository interfaces, so a cloud API can replace the Wi-Fi link later without touching the UI. Money is stored in whole sen so totals never drift.',
            'outcome' => 'A complete offline demo: 12 customer screens with vouchers and a three-tier rewards scheme, and a staff app with order queues, sold-out switches, daily sales, receipts and kitchen tickets. Pricing, rewards and receipts have unit tests; checkout has widget tests.',
            'links'   => [],
            'note'    => 'Private concept project; demo on request.',
            'media'   => [], // TODO: add real screenshots to assets/media and list them here (same shape as TheNoor)
        ],
    ],

    // ── More projects (the filterable grid). tags drive the filter chips. ─
    'projects' => [
        ['name' => 'SplitBill',   'desc' => 'Snap a restaurant receipt, split it with tax and send each person their amount on WhatsApp.', 'tags' => ['Kotlin Multiplatform'], 'stack' => 'Compose Multiplatform · ML Kit / Apple Vision OCR'],
        ['name' => 'ResitKu',     'desc' => 'Receipt keeper for spending and LHDN tax-relief claims, read on the phone with no internet.', 'tags' => ['Kotlin Multiplatform'], 'stack' => 'Compose Multiplatform · SQLite · on-device OCR'],
        ['name' => 'Cerita Nusantara', 'desc' => 'Offline read-aloud storybook of Malaysian folklore for kids, on phones and tablets.', 'tags' => ['Kotlin Multiplatform'], 'stack' => 'Compose Multiplatform'],
        ['name' => 'StudyNest',   'desc' => 'Offline flashcards, quizzes and spaced review, with study packs and JSON backup.', 'tags' => ['React Native'], 'stack' => 'Expo · TypeScript · expo-sqlite · Vitest'],
        ['name' => 'ServiceBiz',  'desc' => 'Runs an aircon service business: customers, units, bookings, quotations, invoices and WhatsApp follow-ups.', 'tags' => ['Flutter'], 'stack' => 'Riverpod · go_router · sqflite'],
        ['name' => 'Layar Kita',  'desc' => 'Malaysian TV and radio player with background radio, car mode and Android Auto.', 'tags' => ['Android'], 'stack' => 'Kotlin · Compose · Media3 · GitHub Actions'],
        ['name' => 'Attendance Kita', 'desc' => 'Staff clock-in and clock-out with geofenced sites, shifts, leave requests and CSV reports.', 'tags' => ['Android'], 'stack' => 'Kotlin · Compose · Hilt · Room · WorkManager'],
        ['name' => "Miso's Moonlight Garden", 'desc' => 'Guide Miso the ginger cat through a Malaysian garden maze at dusk. Drawn with Compose Canvas, no game engine.', 'tags' => ['Android'], 'stack' => 'Kotlin · Compose Canvas'],
        ['name' => 'Nextsix rebuild', 'desc' => 'Native Android rebuild of the property app I first built in React Native at The Next Six.', 'tags' => ['Android'], 'stack' => 'Kotlin · Jetpack Compose'],
        ['name' => 'Anymeta website', 'desc' => 'Company website for Anymeta, a creative and marketing agency. Built while I was at Ocunapse; the live site may have changed since.', 'tags' => ['Web'], 'stack' => 'React.js · Node.js · Express.js', 'url' => 'https://anymeta-global.com'],
        ['name' => 'Ocunapse website', 'desc' => "Website for Ocunapse, the software house I worked at in 2023. The live site may have changed since.", 'tags' => ['Web'], 'stack' => 'React.js · Node.js · Express.js', 'url' => 'https://www.ocunapse.com'],
        ['name' => 'SolatSDK',    'desc' => 'Swift package for prayer times, used by the TheNoor iOS app.', 'tags' => ['iOS'], 'stack' => 'Swift · Swift Package Manager'],
    ],
    'projects_note' => 'Most of these repos are private. Happy to share access or a demo on request.',

    // Big words that slide in from the sides as you scroll (the statement under the intro).
    'statement' => [
        'left'  => 'Ideas',
        'mid'   => ['that', 'end up'],
        'right' => 'in your pocket',
        'reel'  => ['video' => 'thenoor-ipad-mushaf.mp4', 'poster' => 'thenoor-ipad-mushaf.webp', 'alt' => 'TheNoor on iPad: two Mushaf pages side by side with English translation columns', 'caption' => 'TheNoor · two-page Mushaf on iPad'],
    ],

    // ── Experience, newest first ─────────────────────────────────────────
    'experience' => [
        ['when' => 'May 2024 – now', 'company' => 'Noor Luminous · TheNoor', 'title' => 'Senior Mobile Apps Developer',
         'apps' => 'TheNoor (Android, iOS, Huawei), TheNoor Pro Android, TheNoor Car head unit, Wear OS companion, admin and monitoring app, SolatSDK',
         'points' => ['Own Android, iOS and Huawei delivery; coordinate the external iOS engineers, code reviews and release follow-up.',
                      'Main author of the current Android codebase; wrote its CI and most of its unit tests.',
                      'Mentored an intern who was then hired as a full-time Android developer.']],
        ['when' => 'Jul 2023 – May 2024', 'company' => 'The Next Six', 'title' => 'Mobile Developer',
         'apps' => 'Nextsix, Nextsix Agent, Nextsix Merchant',
         'points' => ['React Native and Expo, from design to release on Google Play, the App Store and AppGallery.',
                      'Huawei builds with React Native CLI and HMS Core location, maps and push.',
                      'Over-the-air updates with Expo Updates and App Center.']],
        ['when' => 'Jan 2023 – Jun 2023', 'company' => 'Ocunapse', 'title' => 'Software Engineer',
         'apps' => 'Qrunch, Aplicondo, websites for Anymeta, Ocunapse and Aptrasco Global',
         'points' => ['Native Android apps, plus React.js websites with Node.js and Express backends.']],
        ['when' => 'Jul 2021 – Dec 2022', 'company' => 'MCM Bizporter', 'title' => 'Software Engineer',
         'apps' => "Uncle Don's and Uncle Don's Admin, Bizporter O2O customer and admin apps",
         'points' => ['Native Android and React Native; iPay88 payments, OneSignal notifications.',
                      'Sunmi V2 payments, receipt printing and QR scanning for merchants.']],
        ['when' => 'Feb 2018 – Jun 2021', 'company' => 'TimeTec Computing', 'title' => 'Mobile Application Developer',
         'apps' => 'i-Neighbour, i-Neighbour D, Pruksa Smart Guard, i-Vizit, TimeTec VMS, IOI Community, i-PJH',
         'points' => ['Designed, built and published seven Android apps for community and visitor management.',
                      'REST APIs, third-party SDKs and IoT devices; a white-label build for a client in Thailand.']],
    ],

    // ── How you work (short, first person) ──────────────────────────────
    'principles' => [
        ['title' => 'Offline first', 'text' => 'Most of my apps keep working with no signal: local SQLite, the last good data on screen, and a clear note when it is stale.'],
        ['title' => 'Tests where the money and maths are', 'text' => 'Pricing, splitting, scheduling and parsing get unit tests first, so UI changes can move fast on top of them.'],
        ['title' => 'Ship safely to a big audience', 'text' => 'Debug-only flags, CI on every push and server-side switches let new work reach a million-download app without surprises.'],
        ['title' => 'Built for Malaysian users', 'text' => 'Bahasa Melayu first, JAKIM and JPS data, Sunmi devices, WhatsApp hand-offs: the details people here actually use.'],
    ],

    // ── Skills ───────────────────────────────────────────────────────────
    'skills' => [
        'Languages'      => ['Kotlin', 'Java', 'Swift', 'Dart', 'TypeScript'],
        'Android'        => ['Jetpack Compose', 'XML views', 'Hilt', 'Room', 'WorkManager', 'Media3', 'Coroutines', 'Firebase'],
        'Cross-platform' => ['Kotlin Multiplatform', 'Compose Multiplatform', 'Flutter', 'React Native', 'Expo'],
        'iOS and Huawei' => ['SwiftUI', 'Swift packages', 'HMS Core', 'AppGallery'],
        'Quality'        => ['JUnit', 'Robolectric', 'Espresso', 'kotlin.test', 'flutter_test', 'Vitest'],
        'Delivery'       => ['GitHub Actions', 'Signed AAB builds', 'Crashlytics', 'Expo Updates', 'Play Console'],
    ],

    'about' => [
        'I started as a mobile application developer at TimeTec in 2018, building community and visitor apps for guardhouses and property developers. Since then I have shipped apps for delivery, property, payments and, now, worship.',
        'At TheNoor I look after the whole mobile side: Android, iOS through an external team, Huawei, a car head unit and a Wear OS companion. Outside work I build small, useful apps for Malaysian life, from flood alerts for my own district to a cat maze game.',
        'I studied Information Security and Assurance at Universiti Sains Islam Malaysia (USIM).',
    ],
];
