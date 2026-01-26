<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.title') }}</title>
    <script>
        window.tailwind = window.tailwind || {};
        window.tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome من CDNJS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Google Fonts: Cairo (احترافي ويدعم العربية والفرنسية والانجليزية) -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Mono:wght@400;700&display=swap" rel="stylesheet">
    <!-- ملف CSS المحسن -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <style>
        html, body, *:not(.fa):not(.fas):not(.far):not(.fab) {
            font-family: 'Cairo', 'Segoe UI', 'Tahoma', 'Geneva', 'Arial', sans-serif !important;
        }
        /* إصلاح مظهر أيقونات Font Awesome */
        .fa, .fas, .far, .fab {
            font-family: 'Font Awesome 6 Free', 'Font Awesome 5 Free', 'FontAwesome', sans-serif !important;
            font-weight: 900 !important;
            font-style: normal !important;
            font-size: 1em;
        }
        
        /* نظام ألوان محسن ومتناسق (تحويل إلى درجات الأصفر/العنبر للأجبان) */
        :root {
            /* الألوان الأساسية (أصفر/عنبر) */
            --primary-50: #FFFBEB;   /* amber-50 */
            --primary-100: #FEF3C7;  /* amber-100 */
            --primary-200: #FDE68A;  /* amber-200 */
            --primary-300: #FCD34D;  /* amber-300 */
            --primary-400: #FBBF24;  /* amber-400 */
            --primary-500: #F59E0B;  /* amber-500 */
            --primary-600: #D97706;  /* amber-600 */
            --primary-700: #B45309;  /* amber-700 */
            --primary-800: #92400E;  /* amber-800 */
            --primary-900: #78350F;  /* amber-900 */
            
            /* ألوان رمادية محسنة */
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            
            /* ألوان النجاح والتحذير */
            --success-500: #10b981;
            --success-600: #059669;
            --warning-500: #f59e0b;
            --warning-600: #d97706;
            
            /* ألوان الخلفية */
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --bg-tertiary: #f1f5f9;
        }
        
        /* إزالة دعم الوضع الداكن وإبقاء الوضع الفاتح كافتراضي */
        body {
            background-color: #ffffff;
            color: #1e293b;
        }
        
        /* تحسين النافبار - توحيد مع ألوان الموقع (عنبر) */
        nav {
            background: linear-gradient(135deg, var(--primary-500) 0%, var(--primary-600) 100%);
            box-shadow: 0 4px 20px rgba(245, 158, 11, 0.18);
        }
        
        .nav-link {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }
        
        .nav-link:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }
        
        /* تحسين أقسام الموقع */
        #home {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 50%, #bfdbfe 100%);
            color: #1e293b;
        }
        
        #projects {
            background-color: #ffffff;
            color: #1e293b;
        }
        
        #skills {
            background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
            color: #1e293b;
        }
        
        #contact {
            background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 100%);
            color: #1e293b;
        }
        
        /* تحسين الألوان العامة */
        .bg-white {
            background-color: #ffffff !important;
            color: #1e293b;
        }
        
        .text-gray-700 {
            color: #334155 !important;
        }
        
        .border-blue-200 {
            border-color: #bfdbfe !important;
        }
        
        .hover:bg-blue-700 {
            background-color: #1d4ed8 !important;
            color: #ffffff;
        }
        
        .hover:from-blue-700 {
            --tw-gradient-from: #1d4ed8 !important;
        }
        
        .hover:to-blue-500 {
            --tw-gradient-to: #3b82f6 !important;
        }
        
        /* أنماط مخصصة للأزرار على الهاتف - موحّدة مع الألوان الأساسية */
        @media (max-width: 767px) {
            .nav-link {
                min-width: 200px;
                padding: 14px 24px;
                font-size: 18px;
                background: #ffffff; /* مثل الديسكتوب */
                border-radius: 16px;
                box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
                margin-bottom: 18px; /* مسافة بين الأزرار */
                font-weight: bold;
                letter-spacing: 1px;
                transition: all 0.25s cubic-bezier(.4,0,.2,1);
                border: 1.5px solid #bfdbfe; /* border-blue-200 */
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 12px; /* مساحة بين الأيقونة والنص */
                color: #3A3A3A; /* نص غامق */
            }
            .nav-link:last-child {
                margin-bottom: 0;
            }
            .nav-link:hover, .nav-link:focus {
                background: #f8fafc; /* لمسة خفيفة بدون تغيير النص */
                transform: scale(1.03) translateY(-1px);
                box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
                border-color: #93c5fd; /* أزرق أفتح */
                color: #1f2937;
            }
            #navbar-menu .w-full {
                margin-bottom: 0 !important;
            }
            #navbar-menu > .md\:hidden > li {
                width: 100%;
                display: flex;
                justify-content: center;
            }
            .nav-icon {
                font-size: 20px;
                display: inline-flex;
                align-items: center;
                color: #2563eb; /* لون أيقونة مناسب على الخلفية البيضاء */
            }
            /* قائمة جانبية للجوال */
            #navbar-menu {
                position: fixed !important;
                top: 0 !important;
                height: 100vh !important;
                width: 80vw !important;
                max-width: 320px;
                z-index: 1001;
                background: linear-gradient(135deg, var(--primary-600) 0%, var(--primary-700) 100%);
                box-shadow: 0 0 30px rgba(0,0,0,0.2);
                border-radius: 0 20px 20px 0;
                left: auto;
                right: -100vw;
                transition: right 0.4s cubic-bezier(.4,0,.2,1), left 0.4s cubic-bezier(.4,0,.2,1);
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                padding-top: 80px;
            }
            [dir="rtl"] #navbar-menu {
                right: auto;
                left: -100vw;
                border-radius: 20px 0 0 20px;
            }
            #navbar-menu.open {
                right: 0;
                left: auto;
            }
            [dir="rtl"] #navbar-menu.open {
                left: 0;
                right: auto;
            }
            #navbar-backdrop {
                display: block;
                opacity: 1;
                pointer-events: auto;
            }
            #navbar-backdrop.hidden {
                display: none;
                opacity: 0;
                pointer-events: none;
            }
        }
        
        /* تحسين أزرار قسم hero */
        #home a.hero-cv,
        #home a.hero-explore {
            background: var(--primary-500) !important;
            color: #fff;
            border: none;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.12);
        }
        #home a.hero-cv:hover,
        #home a.hero-explore:hover {
            background: var(--primary-500) !important; /* لا تغيّر اللون */
            color: #fff !important; /* لا تغيّر لون النص */
            transform: scale(1.06); /* تكبير خفيف */
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.18);
        }
        
        /* تحسين قائمة اللغات */
        .lang-menu {
            background: #ffffff !important;
            box-shadow: 0 8px 32px rgba(30, 41, 59, 0.15) !important;
            border-radius: 1.2rem !important;
            border: 2px solid #bfdbfe !important;
            margin-top: 3.5rem !important;
            min-width: 130px !important;
            max-width: 210px !important;
            padding: 0.3rem 0.1rem !important;
            z-index: 9999 !important;
            position: absolute;
            overflow-x: auto !important;
            top: 0;
            left: auto;
            right: 0;
        }
        .lang-menu.lang-menu-up {
            margin-top: 0 !important;
            margin-bottom: 3.5rem !important;
            top: auto !important;
            bottom: 100% !important;
        }
        [dir="rtl"] .lang-menu {
            right: 0 !important;
            left: auto !important;
        }
        [dir="ltr"] .lang-menu {
            left: 0 !important;
            right: auto !important;
            transform: none !important;
        }
        .lang-menu li, .lang-menu a {
            font-size: 1.01rem !important;
            font-weight: 600;
            padding: 0.6rem 1rem !important;
            border-radius: 0.7rem !important;
            transition: all 0.2s;
            color: #1e293b !important;
            gap: 0.2rem !important;
            text-align: center !important;
            justify-content: center !important;
            display: flex !important;
            align-items: center !important;
            flex-direction: column !important;
        }
        .lang-menu a img {
            width: 1.25em !important;
            height: 1.25em !important;
            margin-bottom: 0.15em !important;
        }
        .lang-menu li:hover, .lang-menu a:hover {
            background: #eff6ff !important;
            color: #1d4ed8 !important;
        }
        
        /* تحسين شارة اللغة */
        .lang-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.3em;
            height: 2.3em;
            font-size: 1.25em;
            font-weight: bold;
            color: #1d4ed8;
            background: linear-gradient(135deg, #eff6ff 60%, #dbeafe 100%);
            border-radius: 50%;
            border: 2px solid #2563eb;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.15);
            letter-spacing: 1px;
            margin-left: 0.5em;
            margin-right: 0.5em;
            transition: all 0.2s;
        }
        .lang-badge:hover {
            background: linear-gradient(135deg, #2563eb 60%, #1d4ed8 100%);
            color: #fff;
            border-color: #1d4ed8;
            transform: scale(1.05);
        }
        
        /* تحسين الانتقالات بين الأقسام */
        .section-transition {
            opacity: 0;
            transform: translateY(60px) scale(0.96);
            box-shadow: 0 32px 64px rgba(37, 99, 235, 0.08), 0 2px 8px rgba(37, 99, 235, 0.05);
            background: linear-gradient(120deg, rgba(37, 99, 235, 0.02) 0%, rgba(16, 185, 129, 0.02) 100%);
            transition:
                opacity 1.2s cubic-bezier(.4,0,.2,1),
                transform 1.2s cubic-bezier(.4,0,.2,1),
                box-shadow 1.2s cubic-bezier(.4,0,.2,1),
                background 1.2s cubic-bezier(.4,0,.2,1);
        }
        .section-transition.section-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
            box-shadow: 0 8px 32px rgba(37, 99, 235, 0.05);
            background: linear-gradient(120deg, rgba(37, 99, 235, 0.00) 0%, rgba(16, 185, 129, 0.00) 100%);
        }
        
        /* أضافة تحكم في المسافات للغة العربية */
        [dir="rtl"] .space-x-6 > :not([hidden]) ~ :not([hidden]) {
            margin-right: 1.5rem !important;
            margin-left: 0 !important;
        }
        [dir="rtl"] .space-x-reverse > :not([hidden]) ~ :not([hidden]) {
            margin-right: 1.5rem !important;
            margin-left: 0 !important;
        }
        /* ضمان تباعد متساوٍ للروابط في الوضع RTL */
        [dir="rtl"] #navbar-menu > li:not(:last-child) {
            margin-right: 1.5rem;
        }
        [dir="ltr"] #navbar-menu > li:not(:last-child) {
            margin-left: 1.5rem;
        }
        /* ضبط موقع قائمة اللغات بناءً على الاتجاه */
        [dir="rtl"] #lang-menu {
            right: 0;
            left: auto;
            transform: none;
        }
        [dir="ltr"] #lang-menu {
            left: 0 !important;
            right: auto !important;
            transform: none !important;
        }
        
        @media (min-width: 768px) {
            /* معالجة المسافة بين أزرار النافبار في العربية */
            [dir="rtl"] #navbar-menu > .md\:flex > li:not(:last-child) {
                margin-left: 1.5rem !important;
                margin-right: 0 !important;
            }
            [dir="rtl"] #navbar-menu > .md\:flex > li:not(:first-child) {
                margin-right: 0.75rem !important;
            }
            /* إزالة التلاصق بين الرئيسية ومشاريعي فقط */
            [dir="rtl"] #navbar-menu > .md\:flex > li:first-child {
                margin-left: 1.5rem !important;
            }
        }
        /* تحسين أزرار قسم hero على جميع الشاشات */
        #home .hero-btns {
            display: flex;
            flex-direction: row;
            gap: 1.5rem;
            justify-content: {{ LaravelLocalization::getCurrentLocale() === 'ar' ? 'flex-end' : 'flex-start' }};
            align-items: center;
            width: 100%;
            margin-top: 1.5rem;
        }
        @media (max-width: 767px) {
            #home .hero-btns {
                flex-direction: column;
                gap: 1rem;
                align-items: center;
                justify-content: center;
                width: 100%;
            }
            #home a, #home button {
                width: 90% !important;
                max-width: 320px;
                font-size: 1rem !important;
                margin: 0 auto !important;
                display: block !important;
                border-radius: 999px !important;
            }
        }
        #home a, #home button {
            border-radius: 999px !important;
            font-weight: bold;
            font-size: 1.1rem;
            box-shadow: 0 4px 16px rgba(37, 99, 235, 0.15);
            transition: all 0.2s cubic-bezier(.4,0,.2,1);
        }
        
        .lang-text {
            color: #fff;
            font-size: 1.25em;
            font-weight: bold;
            letter-spacing: 1px;
            margin-left: 0.5em;
            margin-right: 0.5em;
        }
        @media (max-width: 767px) {
            .lang-text {
                font-size: 1em;
            }
        }
        /* إضافة أنماط للتلميح والتأثيرات الحركية */
        .lang-toggle {
            position: relative;
        }
        .lang-toggle::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: -40px;
            left: 50%;
            transform: translateX(-50%);
            background-color: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 12px;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
        }
        .lang-toggle:hover::after {
            opacity: 1;
            visibility: visible;
            bottom: -35px;
        }
        .lang-toggle img {
            transition: transform 0.3s ease;
        }
        .lang-toggle:hover img {
            transform: scale(1.1);
        }
        .lang-toggle:active img {
            transform: scale(0.95);
        }
        /* تأثير حركي عند تغيير اللغة */
        @keyframes languageChange {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        .language-changed {
            animation: languageChange 0.5s ease;
        }
        
        @media (max-width: 767px) {
            .lang-menu {
                min-width: 60vw !important;
                max-width: 90vw !important;
                margin-top: 0.7rem !important;
                border-radius: 1.1rem !important;
                padding: 0.2rem 0.01rem !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
            }
            .lang-menu li, .lang-menu a {
                font-size: 0.93rem !important;
                padding: 0.45rem 0.4rem !important;
            }
            .lang-menu a img {
                width: 1.05em !important;
                height: 1.05em !important;
            }
            [dir="rtl"] .lang-menu {
                right: 0 !important;
                left: auto !important;
                transform: none !important;
            }
            [dir="ltr"] .lang-menu {
                left: auto !important;
                right: 0 !important;
                transform: none !important;
            }
        }
        
        @media (max-width: 767px) {
            .lang-badge {
                width: 2em;
                height: 2em;
                font-size: 1em;
            }
        }
        :root {
            --primary-color: #058bb0;
            --secondary-color: #384B54;
            --background-color: #ffffff;
            --light-text: #384B54;
            --hover-color: #04779a;
        }
        body {
            background: var(--background-color) !important;
            color: var(--light-text) !important;
        }
        nav, .navbar, .bg-primary {
            background: linear-gradient(135deg, var(--primary-500) 0%, var(--primary-600) 100%) !important;
            color: #fff !important;
        }
        h1, h2, h3, h4, h5, h6, .text-primary {
            color: var(--primary-color) !important;
        }
        a, .link {
            color: var(--primary-color) !important;
            transition: color 0.2s;
        }
        a:hover, .link:hover {
            color: var(--hover-color) !important;
        }
        .btn, button, .hero-cv, .hero-explore {
            background: var(--primary-500) !important;
            color: #fff !important;
            border: none;
            transition: background 0.2s;
        }
        .btn:hover, button:hover, .hero-cv:hover, .hero-explore:hover {
            background: var(--primary-500) !important; /* لا تغيّر اللون */
            color: inherit; /* لا تغيّر لون النص */
            transform: scale(1.04);
        }
        .card, .section-transition, .bg-white {
            background: #fff !important;
            color: var(--light-text) !important;
            box-shadow: 0 4px 16px rgba(56, 75, 84, 0.08);
            border-radius: 1.5rem;
        }
        input, textarea {
            background: #f8fafd !important;
            color: var(--light-text) !important;
            border: 1.5px solid var(--primary-color) !important;
            border-radius: 0.7rem;
        }
        .btn-secondary, .bg-secondary {
            background: var(--secondary-color) !important;
            color: #fff !important;
        }
        /* تحسين ألوان أيقونات FontAwesome */
        .fa, .fas, .far, .fab {
            color: var(--primary-600) !important;
        }
        /* أيقونات أزرار الـ Hero باللون الأبيض دائمًا */
        #home a.hero-cv i,
        #home a.hero-explore i {
            color: #ffffff !important;
        }
        #home a.hero-cv:hover i,
        #home a.hero-explore:hover i {
            color: #ffffff !important;
            opacity: 0.95;
        }
        /* جعل أيقونة زر القائمة في النافبار باللون الأبيض دائمًا */
        #navbar-toggle, #navbar-toggle .fa, #navbar-toggle .fas {
            color: #ffffff !important;
        }
        #navbar-toggle:hover, #navbar-toggle:focus {
            color: #ffffff !important;
            opacity: 0.95;
        }
        /* جعل أسهم التنقّل في المعرض باللون الأبيض دائمًا */
        #gallery-prev i, #gallery-next i,
        #gallery-prev .fa, #gallery-prev .fas,
        #gallery-next .fa, #gallery-next .fas {
            color: #ffffff !important;
        }
        /* تحسين ألوان الروابط في الفوتر */
        footer a {
            color: var(--primary-600) !important;
        }
        /* تحسين ألوان البادجات */
        .badge, .label {
            background: var(--primary-500) !important;
            color: #fff !important;
        }
        /* تحسين ألوان الترويسة الجانبية */
        .sidebar, .side-nav {
            background: var(--secondary-color) !important;
            color: #fff !important;
        }
    </style>
    <meta name="referrer" content="strict-origin" />
</head>
<body class="font-sans antialiased">
    <!-- طبقة خلفية شفافة عند فتح القائمة الجانبية للجوال -->
    <div id="navbar-backdrop" class="fixed inset-0 bg-black/40 z-40 hidden md:hidden transition-opacity duration-300"></div>
    <!-- Navbar -->
    <nav id="main-navbar" class="bg-blue-600 p-2 fixed w-full top-0 z-50 shadow-lg transition-colors duration-300" style="min-height:48px;">
        <div class="container mx-auto flex flex-wrap md:flex-nowrap justify-between items-center">
            <!-- زر الهامبرغر للجوال وزر تغيير اللغة على نفس المستوى -->
            <div class="w-full flex flex-row items-center justify-between md:w-auto">
                <button id="navbar-toggle" class="md:hidden text-white focus:outline-none text-3xl mr-2 {{ LaravelLocalization::getCurrentLocale() === 'ar' ? 'order-2 ml-0 mr-2' : 'order-1 mr-0 ml-2' }}" aria-label="Open Menu">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="relative flex items-center gap-2 {{ LaravelLocalization::getCurrentLocale() === 'ar' ? 'order-1' : 'order-2' }}">
                </div>
            </div>
            <!-- قائمة الروابط -->
            <ul id="navbar-menu" class="w-full md:w-auto flex-col md:flex md:flex-row space-y-2 md:space-y-0 space-x-0 md:space-x-6 text-white md:static absolute left-0 top-full bg-blue-600 md:bg-transparent md:shadow-none shadow-lg md:rounded-none rounded-b-2xl p-4 md:p-0 hidden md:flex z-50">
                @php
                    $isHome = request()->routeIs('home');
                @endphp
                <!-- قائمة مركزة ومتساوية على الهاتف -->
                <div class="md:hidden w-full flex flex-col items-center justify-center">
                    @if (LaravelLocalization::getCurrentLocale() === 'ar')
                        <!-- ترتيب العناصر من اليمين إلى اليسار للغة العربية -->
                        <li class="w-full">
                            <a href="{{ $isHome ? '#home' : route('home') }}" class="nav-link block w-full text-center text-white transition duration-200 shadow-md">
                                <span class="nav-icon"><i class="fas fa-house"></i></span>
                                {{ __('messages.nav.home') }}
                            </a>
                        </li>
                        <li class="w-full">
                            <a href="{{ $isHome ? '#about' : route('home').'#about' }}" class="nav-link block w-full text-center text-white transition duration-200 shadow-md">
                                <span class="nav-icon"><i class="fas fa-user-graduate"></i></span>
                                {{ __('messages.nav.about') }}
                            </a>
                        </li>
                        <li class="w-full">
                            <a href="{{ $isHome ? '#services' : route('home').'#services' }}" class="nav-link block w-full text-center text-white transition duration-200 shadow-md">
                                <span class="nav-icon"><i class="fas fa-chalkboard-teacher"></i></span>
                                {{ __('messages.nav.services') }}
                            </a>
                        </li>
                        <li class="w-full">
                            <a href="{{ $isHome ? '#gallery' : route('home').'#gallery' }}" class="nav-link block w-full text-center text-white transition duration-200 shadow-md">
                                <span class="nav-icon"><i class="fas fa-images"></i></span>
                                {{ __('messages.nav.gallery') }}
                            </a>
                        </li>
                        <li class="w-full">
                            <a href="{{ $isHome ? '#contact' : route('home').'#contact' }}" class="nav-link block w-full text-center text-white transition duration-200 shadow-md">
                                <span class="nav-icon"><i class="fas fa-envelope"></i></span>
                                {{ __('messages.nav.contact') }}
                            </a>
                        </li>
                    @else
                        <!-- ترتيب العناصر الافتراضي من اليسار إلى اليمين للغات الأخرى -->
                        <li class="w-full">
                            <a href="{{ $isHome ? '#home' : route('home') }}" class="nav-link block w-full text-center text-white transition duration-200 shadow-md">
                                <span class="nav-icon"><i class="fas fa-house"></i></span>
                                {{ __('messages.nav.home') }}
                            </a>
                        </li>
                        <li class="w-full">
                            <a href="{{ $isHome ? '#about' : route('home').'#about' }}" class="nav-link block w-full text-center text-white transition duration-200 shadow-md">
                                <span class="nav-icon"><i class="fas fa-user-graduate"></i></span>
                                {{ __('messages.nav.about') }}
                            </a>
                        </li>
                        <li class="w-full">
                            <a href="{{ $isHome ? '#services' : route('home').'#services' }}" class="nav-link block w-full text-center text-white transition duration-200 shadow-md">
                                <span class="nav-icon"><i class="fas fa-chalkboard-teacher"></i></span>
                                {{ __('messages.nav.services') }}
                            </a>
                        </li>
                        <li class="w-full">
                            <a href="{{ $isHome ? '#gallery' : route('home').'#gallery' }}" class="nav-link block w-full text-center text-white transition duration-200 shadow-md">
                                <span class="nav-icon"><i class="fas fa-images"></i></span>
                                {{ __('messages.nav.gallery') }}
                            </a>
                        </li>
                        <li class="w-full">
                            <a href="{{ $isHome ? '#contact' : route('home').'#contact' }}" class="nav-link block w-full text-center text-white transition duration-200 shadow-md">
                                <span class="nav-icon"><i class="fas fa-envelope"></i></span>
                                {{ __('messages.nav.contact') }}
                            </a>
                        </li>
                    @endif
                </div>
                <!-- قائمة الروابط في الشاشات الكبيرة -->
                <div class="hidden md:flex md:flex-row md:space-x-6">
                    @if (LaravelLocalization::getCurrentLocale() === 'ar')
                        <!-- ترتيب العناصر من اليمين إلى اليسار للغة العربية -->
                        <li>
                            <a href="{{ $isHome ? '#home' : route('home') }}" class="nav-link md:inline-block md:w-auto px-6 py-2 rounded-2xl font-bold text-base md:text-lg bg-white text-[#3A3A3A] shadow-lg border border-blue-100 transition-all duration-300 ease-in-out hover:bg-gradient-to-r hover:from-blue-500 hover:to-cyan-400 hover:text-white hover:shadow-xl hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-300" style="text-shadow:0 1px 6px rgba(0,0,0,0.06);">
                                {{ __('messages.nav.home') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ $isHome ? '#about' : route('home').'#about' }}" class="nav-link md:inline-block md:w-auto px-6 py-2 rounded-2xl font-bold text-base md:text-lg bg-white text-[#3A3A3A] shadow-lg border border-blue-100 transition-all duration-300 ease-in-out hover:bg-gradient-to-r hover:from-blue-500 hover:to-cyan-400 hover:text-white hover:shadow-xl hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-300" style="text-shadow:0 1px 6px rgba(0,0,0,0.06);">
                                {{ __('messages.nav.about') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ $isHome ? '#services' : route('home').'#services' }}" class="nav-link md:inline-block md:w-auto px-6 py-2 rounded-2xl font-bold text-base md:text-lg bg-white text-[#3A3A3A] shadow-lg border border-blue-100 transition-all duration-300 ease-in-out hover:bg-gradient-to-r hover:from-blue-500 hover:to-cyan-400 hover:text-white hover:shadow-xl hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-300" style="text-shadow:0 1px 6px rgba(0,0,0,0.06);">
                                {{ __('messages.nav.services') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ $isHome ? '#gallery' : route('home').'#gallery' }}" class="nav-link md:inline-block md:w-auto px-6 py-2 rounded-2xl font-bold text-base md:text-lg bg-white text-[#3A3A3A] shadow-lg border border-blue-100 transition-all duration-300 ease-in-out hover:bg-gradient-to-r hover:from-blue-500 hover:to-cyan-400 hover:text-white hover:shadow-xl hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-300" style="text-shadow:0 1px 6px rgba(0,0,0,0.06);">
                                {{ __('messages.nav.gallery') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ $isHome ? '#contact' : route('home').'#contact' }}" class="nav-link md:inline-block md:w-auto px-6 py-2 rounded-2xl font-bold text-base md:text-lg bg-white text-[#3A3A3A] shadow-lg border border-blue-100 transition-all duration-300 ease-in-out hover:bg-gradient-to-r hover:from-blue-500 hover:to-cyan-400 hover:text-white hover:shadow-xl hover:scale-105 focus:outline-none focus:ring-2 focus:ring-blue-300" style="text-shadow:0 1px 6px rgba(0,0,0,0.06);">
                                {{ __('messages.nav.contact') }}
                            </a>
                        </li>
                    @else
                        <!-- ترتيب العناصر الافتراضي من اليسار إلى اليمين للغات الأخرى -->
                        <li>
                            <a href="{{ $isHome ? '#home' : route('home') }}" class="nav-link md:inline-block md:w-auto px-4 py-2 rounded-lg font-bold text-base md:text-lg bg-white hover:bg-blue-700 transition-all duration-200 shadow-none border border-white/30 md:border-0 focus:outline-none focus:ring-2 focus:ring-blue-300" style="color:#3A3A3A !important; text-shadow:0 1px 6px rgba(0,0,0,0.08);">
                                {{ __('messages.nav.home') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ $isHome ? '#about' : route('home').'#about' }}" class="nav-link md:inline-block md:w-auto px-4 py-2 rounded-lg font-bold text-base md:text-lg bg-white hover:bg-blue-700 transition-all duration-200 shadow-none border border-white/30 md:border-0 focus:outline-none focus:ring-2 focus:ring-blue-300 text-white">
                                {{ __('messages.nav.about') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ $isHome ? '#services' : route('home').'#services' }}" class="nav-link md:inline-block md:w-auto px-4 py-2 rounded-lg font-semibold text-base md:text-lg bg-white hover:bg-blue-700 transition-all duration-200 shadow-none border border-white/30 md:border-0 focus:outline-none focus:ring-2 focus:ring-blue-300 text-white">
                                {{ __('messages.nav.services') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ $isHome ? '#gallery' : route('home').'#gallery' }}" class="nav-link md:inline-block md:w-auto px-4 py-2 rounded-lg font-semibold text-base md:text-lg bg-white hover:bg-blue-700 transition-all duration-200 shadow-none border border-white/30 md:border-0 focus:outline-none focus:ring-2 focus:ring-blue-300 text-white">
                                {{ __('messages.nav.gallery') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ $isHome ? '#contact' : route('home').'#contact' }}" class="nav-link md:inline-block md:w-auto px-4 py-2 rounded-lg font-semibold text-base md:text-lg bg-white hover:bg-blue-700 transition-all duration-200 shadow-none border border-white/30 md:border-0 focus:outline-none focus:ring-2 focus:ring-blue-300 text-white">
                                {{ __('messages.nav.contact') }}
                            </a>
                        </li>
                    @endif
                </div>
            </ul>
        </div>
    </nav>

    <!-- Contenu principal -->
    <main>
        @yield('content')
    </main>

    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // تمرير سلس عند الضغط على روابط الـ Navbar داخل الصفحة الرئيسية
            document.querySelectorAll('.nav-link').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    const hash = this.getAttribute('href');
                    if (window.innerWidth < 768) {
                        // إغلاق القائمة الجانبية عند الضغط على أي رابط
                        document.getElementById('navbar-menu').classList.remove('open');
                        setTimeout(() => document.getElementById('navbar-menu').classList.add('hidden'), 400);
                        document.getElementById('navbar-backdrop').classList.add('hidden');
                    }
                    if (hash.startsWith('#')) {
                        e.preventDefault();
                        const target = document.querySelector(hash);
                        const otherSections = document.getElementById('other-sections');
                        if (target) {
                            if (otherSections && hash !== '#home') {
                                otherSections.classList.remove('hidden');
                            }
                            function smoothScrollTo(targetY, duration = 900) {
                                const startY = window.pageYOffset;
                                const diff = targetY - startY;
                                let start;
                                function step(timestamp) {
                                    if (!start) start = timestamp;
                                    const time = timestamp - start;
                                    const percent = Math.min(time / duration, 1);
                                    window.scrollTo(0, startY + diff * percent);
                                    if (time < duration) {
                                        window.requestAnimationFrame(step);
                                    }
                                }
                                window.requestAnimationFrame(step);
                            }
                            smoothScrollTo(target.getBoundingClientRect().top + window.pageYOffset - 60, 900);
                        }
                    }
                });
            });
            // Navbar responsive toggle
            const navbarToggle = document.getElementById('navbar-toggle');
            const navbarMenu = document.getElementById('navbar-menu');
            const navbarBackdrop = document.getElementById('navbar-backdrop');
            if (navbarToggle && navbarMenu) {
                navbarToggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    navbarMenu.classList.toggle('open');
                    navbarMenu.classList.remove('hidden');
                    if (navbarMenu.classList.contains('open')) {
                        navbarBackdrop.classList.remove('hidden');
                    } else {
                        setTimeout(() => navbarBackdrop.classList.add('hidden'), 400);
                    }
                });
                // إغلاق القائمة عند الضغط خارجها أو على الطبقة الخلفية
                document.addEventListener('click', function(e) {
                    if (window.innerWidth < 768 && navbarMenu.classList.contains('open')) {
                        if (!navbarMenu.contains(e.target) && !navbarToggle.contains(e.target)) {
                            navbarMenu.classList.remove('open');
                            setTimeout(() => navbarMenu.classList.add('hidden'), 400);
                            navbarBackdrop.classList.add('hidden');
                        }
                    }
                });
                if (navbarBackdrop) {
                    navbarBackdrop.addEventListener('click', function() {
                        navbarMenu.classList.remove('open');
                        setTimeout(() => navbarMenu.classList.add('hidden'), 400);
                        navbarBackdrop.classList.add('hidden');
                    });
                }
            }
            // دعم تعدد أزرار اللغة والقوائم (للجوال والديسكتوب)
            var toggles = document.querySelectorAll('.lang-toggle');
            var menus = document.querySelectorAll('.lang-menu');
            toggles.forEach(function(toggle, idx) {
                toggle.onclick = function(e) {
                    e.stopPropagation();
                    // أغلق كل القوائم أولاً
                    menus.forEach(function(menu) { menu.classList.add('hidden'); menu.classList.remove('lang-menu-up'); });
                    // ثم أظهر القائمة التابعة لهذا الزر فقط
                    if (menus[idx]) {
                        // حساب المسافة من الزر لأسفل الشاشة
                        var rect = toggle.getBoundingClientRect();
                        var menuHeight = menus[idx].offsetHeight || 180;
                        var spaceBelow = window.innerHeight - rect.bottom;
                        if (spaceBelow < menuHeight + 30) {
                            menus[idx].classList.add('lang-menu-up');
                        }
                        menus[idx].classList.toggle('hidden');
                    }
                };
            });
            document.addEventListener('click', function(e) {
                menus.forEach(function(menu) {
                    if (!menu.classList.contains('hidden')) {
                        menu.classList.add('hidden');
                        menu.classList.remove('lang-menu-up');
                    }
                });
            });

            // إضافة تأثير حركي عند تغيير اللغة
            document.querySelectorAll('.lang-menu a').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    const langToggle = document.querySelector('.lang-toggle');
                    const langImage = langToggle.querySelector('img');
                    
                    // إضافة التأثير الحركي
                    langImage.classList.add('language-changed');
                    
                    // إزالة التأثير بعد انتهاء الحركة
                    setTimeout(() => {
                        langImage.classList.remove('language-changed');
                    }, 500);
                });
            });

            // تحديث التلميح عند تغيير اللغة
            function updateLanguageTooltip() {
                const lang = document.documentElement.lang;
                const tooltip = document.querySelector('.lang-toggle').getAttribute('data-tooltip');
                const newTooltip = lang === 'ar' ? 'تغيير اللغة' : (lang === 'fr' ? 'Changer de langue' : 'Change Language');
                document.querySelector('.lang-toggle').setAttribute('data-tooltip', newTooltip);
            }

            // مراقبة تغييرات اللغة
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.attributeName === 'lang') {
                        updateLanguageTooltip();
                    }
                });
            });

            observer.observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['lang']
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
@section('scripts')
<script>
// Animation on section scroll
function animateSections() {
    document.querySelectorAll('section.section-transition').forEach(section => {
        const rect = section.getBoundingClientRect();
        // Always show the first section (hero) on load
        if (section.id === 'home' || rect.top < window.innerHeight - 100) {
            section.classList.add('section-visible');
        } else {
            section.classList.remove('section-visible');
        }
    });
}
window.addEventListener('scroll', animateSections);
window.addEventListener('DOMContentLoaded', animateSections);
window.addEventListener('load', animateSections);
// ضمان ظهور الأقسام إذا لم يحدث scroll
setTimeout(animateSections, 100);
</script>
@show