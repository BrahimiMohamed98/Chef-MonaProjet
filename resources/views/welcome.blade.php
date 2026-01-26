@extends('layouts.app')

@section('content')
    <!-- قسم Hero بصورة احترافية ونص تعريفي -->
    <section id="home" class="min-h-screen flex items-center justify-center bg-white py-12 md:py-16 relative overflow-hidden">
        <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-10 items-center">
            <div class="order-2 md:order-1 text-center md:text-center flex flex-col items-center md:items-center">
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold mb-6 md:mb-4 text-slate-800 text-center">{{ __('messages.hero.title') }}</h1>
                <p class="text-lg md:text-xl text-slate-600 leading-relaxed text-center">{{ __('messages.hero.subtitle') }}</p>
                <div class="hero-btns mt-6 flex gap-4 justify-center md:justify-center">
                    <a href="#services" class="hero-cv inline-flex items-center gap-2 py-3 px-6 rounded-full">
                        <i class="fas fa-chalkboard-teacher"></i>
                        {{ __('messages.hero.explore') }}
                    </a>
                    <a href="#contact" class="hero-explore inline-flex items-center gap-2 py-3 px-6 rounded-full">
                        <i class="fas fa-phone"></i>
                        {{ __('messages.nav.contact') }}
                    </a>
                </div>
                    </div>
            <div class="order-1 md:order-2 flex justify-center mb-6 md:mb-0">
                <div class="relative w-[320px] h-[400px] md:w-[420px] md:h-[520px] rounded-[2rem] overflow-hidden shadow-2xl border-4 border-blue-100 bg-white">
                    <img src="{{ asset('images/profile.jpg') }}" alt="صورة توة عتروس" class="w-full h-full object-cover">
                </div>
                </div>
        </div>
    </section>
    <!-- نهاية قسم Hero -->

    <!-- الأقسام الأخرى (ظاهرة دائمًا) -->
    <div id="other-sections">
        <!-- عن المدربة -->
        <section id="about" class="section-transition py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="section-title-container mb-8">
                    <span class="section-icon">
                        <i class="fas fa-user-graduate" style="color:#F59E0B"></i>
                    </span>
                    <h2 class="section-title" style="color:#F59E0B">{{ __('messages.about.title') }}</h2>
                    <span class="section-underline"></span>
                </div>
                <div class="max-w-4xl mx-auto bg-white/90 p-6 rounded-2xl shadow-lg border border-slate-200">
                    <p class="text-slate-700 leading-8 text-lg mb-6">{{ __('messages.about.bio') }}</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <div class="flex items-center gap-2 mb-3">
                                <h3 class="text-xl font-bold text-blue-700">{{ __('messages.about.certs_title') }}</h3>
                                <i class="fas fa-certificate" style="color:#F59E0B"></i>
                            </div>
                            <ul class="pr-2 text-slate-700 space-y-3">
                                <li class="flex items-start gap-2">
                                    <i class="fas fa-check-circle mt-1" style="color:#F59E0B"></i>
                                    <span>{{ __('messages.about.certs.tn') }}</span>
                                </li>
                                <li class="flex items-start gap-2">
                                    <i class="fas fa-check-circle mt-1" style="color:#F59E0B"></i>
                                    <span>{{ __('messages.about.certs.dz_center') }}</span>
                                </li>
                            </ul>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-3">
                                <h3 class="text-xl font-bold text-blue-700">{{ __('messages.about.experience_title') }}</h3>
                                <i class="fas fa-briefcase" style="color:#F59E0B"></i>
                            </div>
                            <p class="text-slate-700 mb-2">{{ __('messages.about.experience_intro') }}</p>
                            <p class="text-slate-700">{{ __('messages.about.wilayas') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- الدورات والورشات -->
        <section id="services" class="section-transition py-16 bg-gradient-to-br from-slate-50 to-blue-50">
            <div class="container mx-auto px-4">
                <div class="section-title-container mb-8">
                    <span class="section-icon">
                        <i class="fas fa-chalkboard-teacher" style="color:#F59E0B"></i>
                    </span>
                    <h2 class="section-title" style="color:#F59E0B">{{ __('messages.services.title') }}</h2>
                    <span class="section-underline"></span>
                </div>
                <div class="max-w-4xl mx-auto">
                    <ul class="space-y-4">
                        <li class="card p-5">{{ __('messages.services.items.sa_agri') }}</li>
                        <li class="card p-5">{{ __('messages.services.items.guelma_agri') }}</li>
                        <li class="card p-5">{{ __('messages.services.items.algiers_institute') }}</li>
                        <li class="card p-5">{{ __('messages.services.items.marine_agri') }}</li>
                        <li class="card p-5">{{ __('messages.services.items.univ') }}</li>
                    </ul>
                                </div>
                            </div>
        </section>

        <!-- المعرض -->
        <section id="gallery" class="section-transition py-16 bg-white">
            <div class="container mx-auto px-4">
                <div class="section-title-container mb-8">
                    <span class="section-icon">
                        <i class="fas fa-images" style="color:#F59E0B"></i>
                    </span>
                    <h2 class="section-title" style="color:#F59E0B">{{ __('messages.gallery.title') }}</h2>
                    <span class="section-underline"></span>
                </div>
                <!-- معرض بصندوق واحد + أسهم خارج الإطار -->
                <div id="gallery-wrapper" class="max-w-4xl mx-auto relative card overflow-visible p-0">
                    <div id="gallery-media" class="w-full h-[380px] md:h-[460px] rounded-2xl bg-white relative overflow-hidden">
                        <img id="gallery-image" src="{{ asset('images/profile.jpg') }}" alt="صورة من المعرض" class="w-full h-full object-cover">
                        <video id="gallery-video" class="w-full h-full object-contain hidden" playsinline preload="metadata">
                            <source src="" type="video/mp4">
                            متصفحك لا يدعم تشغيل الفيديو.
                        </video>
                        <!-- أيقونة تشغيل الفيديو -->
                        <div id="video-play-icon" class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-30 hidden">
                            <i class="fas fa-play-circle text-white text-6xl opacity-80 hover:opacity-100 transition-opacity cursor-pointer"></i>
                        </div>
                    </div>
                    <!-- السهم الأيسر (في RTL على يمين الصندوق) -->
                    <button id="gallery-prev" class="flex md:flex items-center justify-center absolute top-1/2 -translate-y-1/2 right-2 md:-right-10 lg:-right-14 w-12 h-12 md:w-20 md:h-16 rounded-full md:rounded-2xl shadow-2xl focus:outline-none transition-all duration-300 transform hover:scale-110 hover:shadow-3xl hover:brightness-110 z-10"
                        style="background:linear-gradient(135deg, var(--primary-600), var(--primary-700)) !important; color:#fff; border:3px solid var(--primary-300); box-shadow:0 8px 25px rgba(217,119,6,0.45), 0 0 0 1px rgba(255,255,255,0.25);" aria-label="السابق">
                        <i class="fas fa-chevron-right text-2xl font-bold"></i>
                    </button>
                    <!-- السهم الأيمن (في RTL على يسار الصندوق) -->
                    <button id="gallery-next" class="flex md:flex items-center justify-center absolute top-1/2 -translate-y-1/2 left-2 md:-left-10 lg:-left-14 w-12 h-12 md:w-20 md:h-16 rounded-full md:rounded-2xl shadow-2xl focus:outline-none transition-all duration-300 transform hover:scale-110 hover:shadow-3xl hover:brightness-110 z-10"
                        style="background:linear-gradient(135deg, var(--primary-600), var(--primary-700)) !important; color:#fff; border:3px solid var(--primary-300); box-shadow:0 8px 25px rgba(217,119,6,0.45), 0 0 0 1px rgba(255,255,255,0.25);" aria-label="التالي">
                        <i class="fas fa-chevron-left text-2xl font-bold"></i>
                    </button>
                </div>
                @php
                    // جعل مسار المعرض متوافقًا مع بيئات استضافة مختلفة (مثل InfinityFree حيث الجذر العام htdocs)
                    $defaultPublicPath = public_path('images/gallerie');
                    $docRootPath = rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/').'/images/gallerie';
                    $galleryDir = is_dir($defaultPublicPath) ? $defaultPublicPath : $docRootPath;
                    $galleryMedia = [];
                    if (is_dir($galleryDir)) {
                        // قراءة الصور
                        foreach (glob($galleryDir.'/*.{jpg,jpeg,png,webp,gif,JPG,JPEG,PNG,WEBP,GIF}', GLOB_BRACE) as $imgPath) {
                            $galleryMedia[] = [
                                'type' => 'image',
                                'src' => asset('images/gallerie/'.basename($imgPath)),
                                'name' => basename($imgPath)
                            ];
                        }
                        // قراءة الفيديوهات
                        foreach (glob($galleryDir.'/*.{mp4,avi,mov,wmv,webm,MP4,AVI,MOV,WMV,WEBM}', GLOB_BRACE) as $videoPath) {
                            $galleryMedia[] = [
                                'type' => 'video',
                                'src' => asset('images/gallerie/'.basename($videoPath)),
                                'name' => basename($videoPath)
                            ];
                        }
                    }
                    if (empty($galleryMedia)) {
                        $galleryMedia = [
                            ['type' => 'video', 'src' => asset('images/gallerie/MonaVideo.mp4'), 'name' => 'MonaVideo.mp4'],
                            ['type' => 'image', 'src' => asset('images/profile.jpg'), 'name' => 'profile.jpg'],
                            ['type' => 'image', 'src' => asset('images/logo.jpg'), 'name' => 'logo.jpg'],
                            ['type' => 'image', 'src' => asset('images/logo2.jpg'), 'name' => 'logo2.jpg'],
                        ];
                    } else {
                        // ضمان إظهار الفيديو أولاً إن وُجد أي فيديو
                        $hasVideoFirst = false;
                        foreach ($galleryMedia as $media) {
                            if ($media['type'] === 'video') {
                                $hasVideoFirst = true;
                                break;
                            }
                        }
                        if ($hasVideoFirst) {
                            // إن لم يكن أول عنصر فيديو بالفعل، قدّم أول فيديو إلى البداية
                            if ($galleryMedia[0]['type'] !== 'video') {
                                foreach ($galleryMedia as $idx => $media) {
                                    if ($media['type'] === 'video') {
                                        $firstVideo = $media;
                                        array_splice($galleryMedia, $idx, 1);
                                        array_unshift($galleryMedia, $firstVideo);
                                        break;
                                    }
                                }
                            }
                        } else {
                            // لا توجد فيديوهات: لا شيء
                        }
                    }
                @endphp
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const media = @json($galleryMedia);
                        let current = 0;
                        const imgEl = document.getElementById('gallery-image');
                        const videoEl = document.getElementById('gallery-video');
                        const playIcon = document.getElementById('video-play-icon');
                        const prevBtn = document.getElementById('gallery-prev');
                        const nextBtn = document.getElementById('gallery-next');
                        const wrapper = document.getElementById('gallery-wrapper');
                        
                        function show(idx) {
                            current = (idx + media.length) % media.length;
                            const currentMedia = media[current];
                            
                            if (currentMedia.type === 'video') {
                                // إخفاء الصورة وإظهار الفيديو
                                imgEl.classList.add('hidden');
                                videoEl.classList.remove('hidden');
                                playIcon.classList.remove('hidden');
                                // عيّن المصدر داخل <source> ثم أعد التحميل لضمان دعم بعض الاستضافات
                                const sourceEl = videoEl.querySelector('source');
                                if (sourceEl) {
                                    sourceEl.src = currentMedia.src;
                                    sourceEl.type = 'video/mp4';
                                }
                                videoEl.removeAttribute('muted');
                                videoEl.pause();
                                videoEl.load();
                            } else {
                                // إخفاء الفيديو وإظهار الصورة
                                videoEl.classList.add('hidden');
                                playIcon.classList.add('hidden');
                                imgEl.classList.remove('hidden');
                                imgEl.src = currentMedia.src;
                            }
                        }
                        
                        // البحث عن الفيديو MonaVédio.mp4 وعرضه أولاً
                        function showVideoFirst() {
                            const videoIndex = media.findIndex(item => item.type === 'video');
                            show(videoIndex !== -1 ? videoIndex : 0);
                        }
                        
                        // تشغيل/إيقاف الفيديو عند النقر على الأيقونة
                        playIcon.addEventListener('click', function() {
                            videoEl.play();
                            playIcon.classList.add('hidden');
                        });
                        // تشغيل/إيقاف عبر النقر على جسم الفيديو
                        videoEl.addEventListener('click', function() {
                            if (videoEl.paused) {
                                videoEl.play();
                            } else {
                                videoEl.pause();
                            }
                        });
                        // إخفاء/إظهار الأيقونة حسب حالة التشغيل
                        videoEl.addEventListener('playing', function() {
                            playIcon.classList.add('hidden');
                        });
                        videoEl.addEventListener('ended', function() {
                            playIcon.classList.remove('hidden');
                        });
                        videoEl.addEventListener('error', function() {
                            // في حال فشل التحميل ننتقل للعنصر التالي بدلاً من التوقف
                            show(current + 1);
                        });
                        
                        // إيقاف الفيديو عند إخفاء الأيقونة
                        videoEl.addEventListener('pause', function() {
                            playIcon.classList.remove('hidden');
                        });
                        
                        prevBtn?.addEventListener('click', () => show(current - 1));
                        nextBtn?.addEventListener('click', () => show(current + 1));
                        showVideoFirst();
                        
                        // الانتقال التلقائي يعمل للصور فقط، لا يتخطى الفيديو
                        let autoplay = setInterval(() => {
                            if (media[current] && media[current].type === 'image') {
                                show(current + 1);
                            }
                        }, 4000);
                        
                        wrapper.addEventListener('mouseenter', () => clearInterval(autoplay));
                        wrapper.addEventListener('mouseleave', () => autoplay = setInterval(() => {
                            if (media[current] && media[current].type === 'image') {
                                show(current + 1);
                            }
                        }, 4000));
                    });
                </script>
            </div>
        </section>

        <!-- أزلنا قسم "أساتذتنا" لأنه غير مناسب للسياق الجديد -->

        <!-- التواصل -->
        <section id="contact" class="section-transition py-16 bg-gradient-to-br from-slate-50 to-blue-50">
            <div class="container mx-auto px-4">
                <div class="section-title-container mb-12">
                    <span class="section-icon">
                        <i class="fas fa-envelope-open-text"></i>
                    </span>
                    <h2 class="section-title">{{ __('messages.contact.title') }}</h2>
                    <span class="section-underline"></span>
                </div>
                <div class="max-w-2xl mx-auto">
                    <!-- أيقونات التواصل الاجتماعي -->
                    <div class="bg-white/90 p-8 rounded-2xl shadow-lg border border-slate-200">
                        <div class="flex flex-col items-center gap-6">
                            <div class="flex justify-center items-center gap-8">
                                <a href="https://www.instagram.com/chef_mouna_atrous/" target="_blank" rel="noopener" class="hover:scale-110 transition-transform duration-300">
                                    <img src="{{ asset('images/contact/instagram.png') }}" alt="Instagram" class="w-16 h-16">
                                </a>
                                <a href="https://www.facebook.com/ahmed.brahimi.5076/about/?viewas=&should_open_composer=false&bypass_exit_warning=true" target="_blank" rel="noopener" class="hover:scale-110 transition-transform duration-300">
                                    <img src="{{ asset('images/contact/facebook.png') }}" alt="Facebook" class="w-16 h-16">
                                </a>
                                <a href="https://wa.me/213662601768" target="_blank" rel="noopener" class="hover:scale-110 transition-transform duration-300">
                                    <img src="{{ asset('images/contact/whatsapp.png') }}" alt="WhatsApp" class="w-16 h-16">
                                </a>
                                <!-- زر تيك توك بدل تيليجرام/لينكدإن -->
                                <a href="https://www.tiktok.com/@chafe_.mouna_atrous_41?_t=ZM-8yeGgIMlSRM&_r=1" target="_blank" rel="noopener" class="hover:scale-110 transition-transform duration-300">
                                    <img src="{{ asset('images/contact/tiktok.png') }}" alt="TikTok" class="w-16 h-16 rounded-2xl shadow-md" />
                                </a>
                            </div>
                            <!-- أرقام الهاتف أسفل الأيقونات -->
                            <div class="mt-4 w-full flex flex-col sm:flex-row items-center justify-center gap-3">
                                <a href="tel:0662601768" class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white text-slate-800 shadow-md border border-blue-100 hover:shadow-lg transition-all" style="box-shadow:0 6px 18px rgba(0,0,0,0.06);">
                                    <span class="inline-flex w-9 h-9 rounded-full items-center justify-center text-white" style="background:linear-gradient(135deg, var(--primary-500), var(--primary-600)); box-shadow:0 4px 12px rgba(245,158,11,0.25);">
                                        <i class="fas fa-phone" style="color:#ffffff !important"></i>
                                    </span>
                                    <span class="font-bold tracking-wide">0662601768</span>
                                </a>
                                <a href="tel:0554775835" class="group inline-flex items-center gap-3 px-5 py-3 rounded-full bg-white text-slate-800 shadow-md border border-blue-100 hover:shadow-lg transition-all" style="box-shadow:0 6px 18px rgba(0,0,0,0.06);">
                                    <span class="inline-flex w-9 h-9 rounded-full items-center justify-center text-white" style="background:linear-gradient(135deg, var(--primary-500), var(--primary-600)); box-shadow:0 4px 12px rgba(245,158,11,0.25);">
                                        <i class="fas fa-phone" style="color:#ffffff !important"></i>
                                    </span>
                                    <span class="font-bold tracking-wide">0554775835</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <!-- Modal لعرض الفيديو -->
    <div id="demo-modal" class="fixed inset-0 flex items-center justify-center z-50 hidden transition-all duration-300">
        <div class="modal-backdrop absolute inset-0 bg-gradient-to-br from-blue-900/70 via-indigo-900/60 to-slate-900/70 backdrop-blur-sm"></div>
        <div class="relative bg-white rounded-3xl shadow-2xl p-0 max-w-2xl w-full animate-fade-in-up overflow-hidden border-4 border-blue-200">
            <button onclick="closeDemoVideo()" class="demo-modal-close absolute top-4 {{ LaravelLocalization::getCurrentLocale() === 'ar' ? 'left-4' : 'right-4' }} flex items-center justify-center w-12 h-12 rounded-full bg-white shadow-xl border-2 border-red-400 hover:bg-red-500 hover:border-red-600 hover:scale-110 active:scale-95 transition-all duration-200 z-20 focus:outline-none focus:ring-4 focus:ring-red-300 group" aria-label="إغلاق الفيديو">
                <svg class="w-7 h-7 text-red-500 transition-colors duration-200" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="12" cy="12" r="11" stroke="currentColor" stroke-opacity="0.18" fill="none"/>
                    <line x1="8" y1="8" x2="16" y2="16" stroke-linecap="round"/>
                    <line x1="16" y1="8" x2="8" y2="16" stroke-linecap="round"/>
                </svg>
            </button>
            <video id="demo-video" controls class="w-full rounded-2xl mt-2 mb-2" style="max-height:70vh; background:#000;">
                <source src="" type="video/mp4">
                متصفحك لا يدعم تشغيل الفيديو.
            </video>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // إصلاح زر تغيير اللغة
    document.addEventListener('DOMContentLoaded', function() {
        const langToggle = document.getElementById('lang-toggle');
        const langMenu = document.getElementById('lang-menu');
        if (langToggle && langMenu) {
            langToggle.addEventListener('click', function(e) {
                e.stopPropagation();
                langMenu.classList.toggle('hidden');
            });
            document.addEventListener('click', function(event) {
                if (!langToggle.contains(event.target) && !langMenu.contains(event.target)) {
                    langMenu.classList.add('hidden');
                }
            });
        }
    });
</script>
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
setTimeout(animateSections, 100);
</script>
@parent
<style>
/* ===== ANIMATIONS الجديدة الاحترافية ===== */

/* شبكة هندسية متحركة */
.geometric-grid {
    position: absolute;
    width: 100%;
    height: 100%;
    background-image: 
        linear-gradient(rgba(59, 130, 246, 0.1) 1px, transparent 1px),
        linear-gradient(90deg, rgba(59, 130, 246, 0.1) 1px, transparent 1px);
    background-size: 50px 50px;
    animation: gridMove 20s linear infinite;
    opacity: 0.3;
}

@keyframes gridMove {
    0% { transform: translate(0, 0); }
    100% { transform: translate(50px, 50px); }
}

/* خطوط متحركة */
.moving-lines {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.line {
    position: absolute;
    background: linear-gradient(90deg, transparent, rgba(59, 130, 246, 0.3), transparent);
    height: 2px;
    animation: lineMove 8s linear infinite;
}

.line-1 {
    width: 200px;
    top: 25%;
    left: -200px;
    animation-delay: 0s;
}

.line-2 {
    width: 150px;
    top: 55%;
    right: -150px;
    animation-delay: 2s;
}

.line-3 {
    width: 180px;
    top: 85%;
    left: -180px;
    animation-delay: 4s;
}

@keyframes lineMove {
    0% {
        transform: translateX(0);
        opacity: 0;
    }
    10% {
        opacity: 1;
    }
    90% {
        opacity: 1;
    }
    100% {
        transform: translateX(calc(100vw + 200px));
        opacity: 0;
    }
}

/* تأثير التوهج المتحرك */
.glow-effect {
    position: absolute;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 30% 30%, rgba(59, 130, 246, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 70% 70%, rgba(99, 102, 241, 0.1) 0%, transparent 50%);
    animation: glowPulse 4s ease-in-out infinite;
}

@keyframes glowPulse {
    0%, 100% {
        opacity: 0.5;
        transform: scale(1);
    }
    50% {
        opacity: 0.8;
        transform: scale(1.1);
    }
}

/* جزيئات متحركة */
.particles-container {
    position: absolute;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.particle {
    position: absolute;
    width: 4px;
    height: 4px;
    background: rgba(59, 130, 246, 0.6);
    border-radius: 50%;
    animation: particleFloat 10s linear infinite;
}

.particle-1 { top: 10%; left: 20%; animation-delay: 0s; }
.particle-2 { top: 20%; right: 30%; animation-delay: 1s; }
.particle-3 { top: 40%; left: 60%; animation-delay: 2s; }
.particle-4 { top: 60%; right: 20%; animation-delay: 3s; }
.particle-5 { top: 80%; left: 40%; animation-delay: 4s; }
.particle-6 { top: 30%; right: 60%; animation-delay: 5s; }
.particle-7 { top: 70%; left: 80%; animation-delay: 6s; }
.particle-8 { top: 90%; right: 40%; animation-delay: 7s; }

@keyframes particleFloat {
    0% {
        transform: translateY(100vh) scale(0);
        opacity: 0;
    }
    10% {
        opacity: 1;
        transform: translateY(90vh) scale(1);
    }
    90% {
        opacity: 1;
        transform: translateY(10vh) scale(1);
    }
    100% {
        transform: translateY(-10vh) scale(0);
        opacity: 0;
    }
}

/* تحسينات للجوال */
@media (max-width: 767px) {
    .geometric-grid {
        background-size: 30px 30px;
    }
    
    .line {
        height: 1px;
    }
    
    .particle {
        width: 3px;
        height: 3px;
    }
}

/* قائمة اللغات */
#lang-menu {
    background: rgba(255,255,255,0.98);
    box-shadow: 0 8px 32px 0 rgba(30, 41, 59, 0.15);
    border-radius: 1rem;
    border: 1px solid #e2e8f0;
    margin-top: 0.5rem;
    min-width: 140px;
    right: 0.5rem;
    left: auto;
    z-index: 50;
}
#lang-menu li, #lang-menu a {
    color: #1e293b;
    font-weight: 600;
    padding: 0.75rem 1.25rem;
    border-radius: 0.75rem;
    transition: background 0.2s;
}
#lang-menu li:hover, #lang-menu a:hover {
    background: #eff6ff;
    color: #1d4ed8;
}

/* تحسينات للجوال */
@media (max-width: 767px) {
    #home {
        margin-top: 70px !important;
    }
    #home .container {
        flex-direction: column !important;
        gap: 0 !important;
        margin-top: 0 !important;
    }
    #home h1#hero-title {
        font-size: 2rem !important;
        margin-bottom: 1rem !important;
        text-align: center !important;
    }
    #home p {
        font-size: 1rem !important;
        margin-bottom: 1.5rem !important;
        text-align: center !important;
        padding: 0 0.5rem;
    }
    #home .flex.flex-col.sm\:flex-row.w-full.items-center.sm\:items-start {
        flex-direction: column !important;
        gap: 1rem !important;
        align-items: center !important;
        justify-content: center !important;
        width: 100% !important;
    }
    #home .flex.gap-4 {
        flex-direction: column !important;
        gap: 1rem !important;
        width: 100% !important;
        align-items: center !important;
    }
    #home a.hero-cv, #home a.hero-explore, #home button.hero-explore {
        width: 90% !important;
        max-width: 320px;
        font-size: 1rem !important;
        margin: 0 auto !important;
        display: block !important;
    }
    #home .w-48.h-60, #home .sm\:w-64.sm\:h-80, #home .md\:w-80.md\:h-96 {
        width: 160px !important;
        height: 180px !important;
        min-width: 140px !important;
        min-height: 160px !important;
        margin: 0 auto 1.5rem auto !important;
    }
    #home .relative.w-48.h-60 {
        margin-bottom: 2.5rem !important;
    }
    #home .absolute.left-1\/2 {
        font-size: 0.95rem !important;
        padding: 0.5rem 1.2rem !important;
        bottom: -2.2rem !important;
    }
    [dir="rtl"] #home a,
    [dir="rtl"] #home button {
        text-align: center !important;
        justify-content: center !important;
        align-items: center !important;
        direction: rtl !important;
    }
    #home .hero-btns {
        flex-direction: column !important;
        gap: 1.1rem !important;
        align-items: center !important;
        justify-content: center !important;
        width: 100% !important;
        margin-top: 1.2rem !important;
    }
    #home a.hero-cv, #home a.hero-explore, #home button.hero-explore {
        width: 90% !important;
        max-width: 320px !important;
        font-size: 1rem !important;
        margin: 0 auto !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 999px !important;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.15);
        font-weight: bold;
        letter-spacing: 0.2px;
        padding: 0.7rem 0.3rem !important;
        gap: 0.5rem !important;
        text-align: center !important;
    }
    #home a.hero-cv i, #home a.hero-explore i, #home button.hero-explore i {
        font-size: 1.08em !important;
        margin-bottom: 1px;
    }
    .clip-path-frame {
        clip-path: polygon(
            0% 5%,
            5% 0%,
            95% 0%,
            100% 5%,
            100% 95%,
            95% 100%,
            5% 100%,
            0% 95%
        );
    }
}
@media (min-width: 768px) {
    #home .hero-btns {
        gap: 2.5rem;
        margin-top: 2.5rem;
    }
    #home a.hero-cv, #home a.hero-explore, #home button.hero-explore {
        min-width: 220px;
        min-height: 54px;
        font-size: 1.18rem;
        padding: 0.75rem 2.2rem;
        border-radius: 999px !important;
        box-shadow: 0 6px 18px rgba(37, 99, 235, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.7rem;
    }
    #home a.hero-cv i, #home a.hero-explore i, #home button.hero-explore i {
        font-size: 1.25em;
        margin-bottom: 2px;
    }
    [dir="rtl"] #home .hero-btns {
        justify-content: center !important;
    }
    [dir="ltr"] #home .hero-btns {
        justify-content: flex-start !important;
        text-align: left !important;
    }
    .rtl-hero-btns {
        position: absolute;
        top: 3.5rem;
        right: 3.5rem;
        z-index: 20;
        display: flex;
        flex-direction: row;
        gap: 1.5rem;
    }
    [dir="rtl"] #home .rtl-hero-btns {
        right: 3.5rem !important;
        left: auto !important;
        text-align: right;
    }
}

@keyframes pulse-slow {
    0%, 100% {
        opacity: 0.5;
    }
    50% {
        opacity: 0.8;
    }
}
.animate-pulse-slow {
    animation: pulse-slow 3s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

.clip-path-frame {
    clip-path: polygon(
        0% 10%,
        10% 0%,
        90% 0%,
        100% 10%,
        100% 90%,
        90% 100%,
        10% 100%,
        0% 90%
    );
}

@media (max-width: 767px) {
    .clip-path-frame {
        clip-path: polygon(
            0% 5%,
            5% 0%,
            95% 0%,
            100% 5%,
            100% 95%,
            95% 100%,
            5% 100%,
            0% 95%
        );
    }
}
@keyframes fade-in-up {
    0% { opacity: 0; transform: translateY(40px) scale(0.95); }
    100% { opacity: 1; transform: translateY(0) scale(1); }
}
.animate-fade-in-up {
    animation: fade-in-up 0.4s cubic-bezier(.4,0,.2,1);
}
#demo-modal .modal-backdrop {
    z-index: 10;
}
#demo-modal > .relative {
    z-index: 20;
}
.demo-modal-close {
    box-shadow: 0 6px 24px rgba(239,68,68,0.18), 0 1.5px 6px rgba(0,0,0,0.08);
    transition: box-shadow 0.2s, background 0.2s, border 0.2s, transform 0.15s;
}
.demo-modal-close:active {
    box-shadow: 0 2px 8px rgba(239,68,68,0.12);
}

/* ===== عناوين الأقسام الجديدة ===== */
.section-title-container {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 2.5rem;
    position: relative;
    animation: fadeInUp 1s;
}
.section-icon {
    font-size: 2.5rem;
    color: #00bfff;
    margin-bottom: 0.3rem;
    filter: drop-shadow(0 2px 8px rgba(0,191,255,0.13));
}
.section-title {
    font-family: 'Cairo', 'Tajawal', sans-serif;
    font-size: 2.7rem;
    font-weight: bold;
    color: #00bfff;
    background: #fff;
    border-radius: 18px;
    box-shadow: 0 4px 16px 0 rgba(0,0,0,0.07);
    padding: 0.5rem 2.5rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    white-space: nowrap;
    letter-spacing: 1px;
    position: relative;
    z-index: 2;
    margin-bottom: 0.2rem;
}
.section-underline {
    display: block;
    width: 110px;
    height: 5px;
    border-radius: 3px;
    margin-top: -10px;
    background: linear-gradient(90deg, #00bfff 0%, #1e90ff 100%);
    box-shadow: 0 2px 8px 0 rgba(30,144,255,0.13);
    z-index: 1;
}
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(30px);}
    to { opacity: 1; transform: translateY(0);}
}
@media (max-width: 767px) {
    .section-title {
        font-size: 2rem;
        padding: 0.4rem 1.2rem;
        white-space: nowrap;
    }
    .section-icon {
        font-size: 2rem;
    }
    .section-underline {
        width: 70px;
        height: 4px;
    }
}
</style>
<script>
function showDemoVideo(src) {
    const video = document.getElementById('demo-video');
    video.src = src;
    document.getElementById('demo-modal').classList.remove('hidden');
    video.setAttribute('autoplay', 'autoplay');
    // محاولة التشغيل التلقائي
    setTimeout(() => { video.play(); }, 100);
}
function closeDemoVideo() {
    const video = document.getElementById('demo-video');
    document.getElementById('demo-modal').classList.add('hidden');
    video.pause();
    video.removeAttribute('autoplay');
    video.src = '';
}
</script>
@endsection
