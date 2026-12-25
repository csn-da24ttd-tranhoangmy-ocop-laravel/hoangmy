<?php require_once 'db.php'; ?>
<!DOCTYPE html>
<html lang="vi" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cổng Thông Tin & Thương Mại Điện Tử OCOP Miền Tây</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts: Be Vietnam Pro & Plus Jakarta Sans -->
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400&family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        },
                        sun: {
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                        }
                    },
                    fontFamily: {
                        sans: ['"Be Vietnam Pro"', '"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #10b981; border-radius: 4px; }
        .glass-header { background: rgba(255, 255, 255, 0.92); backdrop-filter: blur(12px); }
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-4px); box-shadow: 0 20px 25px -5px rgba(5, 150, 105, 0.1), 0 8px 10px -6px rgba(5, 150, 105, 0.05); }

         /*cho thanh chữ chạy vòng lặp*/
        @keyframes marquee {
            0% { transform: translateX(0%); }
            100% { transform: translateX(-50%); }
        }
        .animate-marquee {
            display: flex;
            width: max-content;
            animation: marquee 150s linear infinite;
        }
        .animate-marquee:hover {
            animation-play-state: paused;
        }
        /* ===== TRANG CHỦ ===== */
        .h-slide { position:absolute; inset:0; opacity:0; transition:opacity 1s ease; pointer-events:none; }
        .h-slide.active { opacity:1; z-index:1; pointer-events:auto; }
        .h-slide img.bg { transform:scale(1.08); transition:transform 7s ease-out; }
        .h-slide.active img.bg { transform:scale(1); }
        .h-reveal { opacity:0; transform:translateY(28px); transition:all .8s cubic-bezier(.2,.7,.2,1); }
        .h-reveal.show { opacity:1; transform:none; }
        @keyframes h-floaty { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-14px)} }
        .h-floaty { animation:h-floaty 5s ease-in-out infinite; }
        .h-title::after { content:''; display:block; width:64px; height:4px; border-radius:99px; margin-top:10px; background:linear-gradient(90deg,#10b981,#fbbf24); }
        .h-title.center::after { margin-left:auto; margin-right:auto; }
        .h-grad { background:linear-gradient(135deg,#065f46,#10b981 55%,#f59e0b); -webkit-background-clip:text; background-clip:text; color:transparent; padding:.18em 0; -webkit-box-decoration-break:clone; box-decoration-break:clone; }
           /* ---- Banner nhỏ gọn: thu chữ lại cho vừa chiều cao mới ---- */
        #home-hero h1, #home-hero h2 { font-size: clamp(1.75rem, 4vw, 3rem); }
        #home-hero p.mt-5 { margin-top: .75rem; }
        #home-hero .mt-8 { margin-top: 1.25rem; }

        /* ---- Vệt sáng quét ngang banner (như clip) ---- */
        #home-hero::after {
            content: '';
            position: absolute;
            top: 0; bottom: 0; left: 0;
            width: 35%;
            z-index: 15;
            pointer-events: none;
            background: linear-gradient(105deg,
                transparent 0%,
                rgba(255,255,255,0.05) 30%,
                rgba(255,255,255,0.35) 50%,
                rgba(255,255,255,0.05) 70%,
                transparent 100%);
            transform: translateX(-120%) skewX(-18deg);
            animation: h-shine 4.5s ease-in-out infinite;
        }
        @keyframes h-shine {
            0%   { transform: translateX(-120%) skewX(-18deg); }
            55%, 100% { transform: translateX(380%) skewX(-18deg); }
        }

        /* ---- Chữ trượt vào khi slide hiện ---- */
        .h-slide .max-w-2xl > * { opacity: 0; transform: translateY(18px); transition: all .7s ease; }
        .h-slide.active .max-w-2xl > * { opacity: 1; transform: none; }
        .h-slide.active .max-w-2xl > *:nth-child(1) { transition-delay: .2s; }
        .h-slide.active .max-w-2xl > *:nth-child(2) { transition-delay: .4s; }
        .h-slide.active .max-w-2xl > *:nth-child(3) { transition-delay: .6s; }
        .h-slide.active .max-w-2xl > *:nth-child(4) { transition-delay: .8s; }
   </style>
</head>
<body class="h-full font-sans text-slate-800 flex flex-col bg-emerald-50/20">

    <!-- HEADER / NAVIGATION BAR -->
    <header class="sticky top-0 z-40 bg-white/95 border-b border-emerald-100 shadow-sm glass-header">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
               <!-- BRAND LOGO OCOP -->
                <div class="flex items-center space-x-3.5 cursor-pointer group" onclick="switchTab('public')">
                    <div class="w-14 h-14 rounded-full overflow-hidden shadow-md shadow-emerald-500/10 border border-amber-100/60 group-hover:scale-105 transition-transform duration-300 flex items-center justify-center bg-white">
                        <img src="logo.jpg" 
                             alt="OCOP Logo" 
                             class="w-full h-full object-cover"
                             onerror="this.onerror=null; this.src='logo.png'; if(!this.src.endsWith('.jpeg')) this.src='logo ocop.jpg';">
                    </div>
                    <div>
                        <div class="flex items-center space-x-2">
                           <span class="font-black text-2xl tracking-tight bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-700 bg-clip-text text-transparent">OCOP</span>
            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-extrabold uppercase tracking-widest border border-emerald-200">MIỀN TÂY</span>
        </div>
        <span class="text-[11px] font-bold text-emerald-600 block tracking-wide uppercase">Vĩnh Long • Trà Vinh • Bến Tre</span>
    </div>
</div>

                <!-- Desktop Main Navigation -->
                <nav class="hidden lg:flex items-center space-x-2">
                    <button onclick="switchTab('home')" id="nav-home" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50/60 transition-all">
                        <i class="fa-solid fa-house mr-2"></i>Trang Chủ
                    </button>
                    <button onclick="switchTab('public')" id="nav-public" class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all text-emerald-700 bg-emerald-50">
                        <i class="fa-solid fa-store mr-2"></i>Trang Sản Phẩm
                    </button>
                    <button onclick="handleProtectedNavigation('producer')" id="nav-producer" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50/60 transition-all">
                        <i class="fa-solid fa-cloud-arrow-up mr-2"></i>Nhà Sản Xuất
                    </button>
                    <button onclick="handleProtectedNavigation('admin')" id="nav-admin" class="px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50/60 transition-all relative">
                        <i class="fa-solid fa-user-shield mr-2"></i> Quản Trị Viên
                        <span id="badge-pending" class="hidden absolute -top-1 -right-1 bg-amber-500 text-white text-[10px] font-black w-5 h-5 rounded-full flex items-center justify-center shadow-sm">0</span>
                    </button>
                </nav>

                <!-- Auth Action Button -->
                <div class="flex items-center space-x-3">
                    <div id="auth-guest-box">
                        <button onclick="openLoginModal()" class="inline-flex items-center space-x-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 transition transform active:scale-95">
                            <i class="fa-solid fa-right-to-bracket"></i>
                            <span>Đăng Nhập</span>
                        </button>
                    </div>

                    <div id="auth-user-box" class="hidden flex items-center space-x-3">
                        <div class="text-right hidden sm:block">
                            <p id="logged-user-name" class="text-xs font-extrabold text-slate-800">Tên người dùng</p>
                            <span id="logged-user-role" class="inline-block px-2 py-0.5 rounded-md bg-emerald-100 text-emerald-800 text-[10px] font-black uppercase">Role</span>
                        </div>
                        <button onclick="logout()" title="Đăng xuất" class="w-10 h-10 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-500 hover:text-rose-600 flex items-center justify-center transition border border-slate-200">
                            <i class="fa-solid fa-power-off"></i>
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <!-- MOBILE NAVIGATION BOTTOM FIX -->
    <div class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-slate-200 z-40 px-4 py-2 flex justify-around shadow-2xl">
        <button onclick="switchTab('home')" id="m-nav-home" class="flex flex-col items-center text-slate-400">
            <i class="fa-solid fa-house text-lg"></i>
            <span class="text-[10px] font-bold mt-0.5">Trang chủ</span>
        </button>
        <button onclick="switchTab('public')" id="m-nav-public" class="flex flex-col items-center text-emerald-600">
            <i class="fa-solid fa-store text-lg"></i>
            <span class="text-[10px] font-bold mt-0.5">Sản phẩm</span>
        </button>
        <button onclick="handleProtectedNavigation('producer')" id="m-nav-producer" class="flex flex-col items-center text-slate-400">
            <i class="fa-solid fa-cloud-arrow-up text-lg"></i>
            <span class="text-[10px] font-bold mt-0.5">Đăng bài</span>
        </button>
        <button onclick="handleProtectedNavigation('admin')" id="m-nav-admin" class="flex flex-col items-center text-slate-400">
            <i class="fa-solid fa-user-shield text-lg"></i>
            <span class="text-[10px] font-bold mt-0.5">Quản trị</span>
        </button>
    </div>

    <!-- MAIN APP CONTENT -->
    <main class="flex-grow pb-16">

    <!--CHỮ CHẠY VÒNG LẶP SẢN PHẨM OCOP-->
        <div class="w-full bg-[#FDE047] border-b border-amber-300 overflow-hidden py-2.5 shadow-inner">
            <div class="animate-marquee flex items-center space-x-6 text-xs font-black text-slate-800" id="marquee-content">
                /*Dữ liệu render bằng JavaScript*/ 
            </div>
        </div>

        <!-- VIEW 0: TRANG CHỦ -->
        <section id="view-home" class="hidden">

            <!-- HERO SLIDER -->
            <div class="relative h-[340px] sm:h-[390px] lg:h-[430px] overflow-hidden bg-emerald-950" id="home-hero">
                <div class="h-slide active">
                    <img class="bg absolute inset-0 w-full h-full object-cover" src="hihi.webp" alt="OCOP"
                         onerror="this.src='https://images.unsplash.com/photo-1542838132-92c53300491e?w=1600&auto=format&fit=crop'">
                    <div class="absolute inset-0 bg-gradient-to-r from-emerald-950/90 via-emerald-900/60 to-transparent"></div>
                    <div class="relative z-10 h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
                        <div class="max-w-2xl text-white">
                            <span class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-emerald-900/80 border border-emerald-400/40 text-sun-400 text-xs font-bold mb-5 backdrop-blur-md">
                                <i class="fa-solid fa-award"></i><span>CHƯƠNG TRÌNH QUỐC GIA</span>
                            </span>
                            <h1 class="text-4xl sm:text-6xl font-black leading-tight drop-shadow-lg">Mỗi Xã <span class="text-sun-400">Một Sản Phẩm</span></h1>
                            <p class="mt-5 text-sm sm:text-base text-slate-100 leading-relaxed max-w-xl">Tôn vinh đặc sản nông nghiệp, thực phẩm chế biến và làng nghề thủ công tiêu biểu của Vĩnh Long, Trà Vinh và Bến Tre.</p>
                            <div class="mt-8 flex flex-wrap gap-3">
                                <button onclick="switchTab('public')" class="px-7 py-3.5 rounded-2xl bg-sun-500 hover:bg-sun-400 text-slate-900 font-extrabold text-xs shadow-lg shadow-amber-500/30 transition active:scale-95"><i class="fa-solid fa-basket-shopping mr-2"></i>Khám phá sản phẩm</button>
                                <button onclick="document.getElementById('home-intro').scrollIntoView({behavior:'smooth'})" class="px-7 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/30 text-white font-bold text-xs backdrop-blur-md transition">Tìm hiểu chương trình</button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="h-slide">
                    <img class="bg absolute inset-0 w-full h-full object-cover" src="hihi2.webp" alt="Trái cây" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-teal-950/90 via-emerald-900/60 to-transparent"></div>
                    <div class="relative z-10 h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
                        <div class="max-w-2xl text-white">
                            <span class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-emerald-900/80 border border-emerald-400/40 text-sun-400 text-xs font-bold mb-5 backdrop-blur-md">
                                <i class="fa-solid fa-leaf"></i><span>NÔNG SẢN SẠCH MIỀN TÂY</span>
                            </span>
                            <h2 class="text-4xl sm:text-6xl font-black leading-tight drop-shadow-lg">Trái Ngọt <span class="text-sun-400">Phù Sa</span></h2>
                            <p class="mt-5 text-sm sm:text-base text-slate-100 leading-relaxed max-w-xl">Bưởi, cam sành, nhãn, sầu riêng… từ những vườn cây trĩu quả được chứng nhận OCOP 3 – 5 sao.</p>
                            <button onclick="switchTab('public')" class="mt-8 px-7 py-3.5 rounded-2xl bg-sun-500 hover:bg-sun-400 text-slate-900 font-extrabold text-xs shadow-lg shadow-amber-500/30 transition">Xem tất cả sản phẩm <i class="fa-solid fa-arrow-right ml-1.5"></i></button>
                        </div>
                    </div>
                </div>

                <div class="h-slide">
                    <img class="bg absolute inset-0 w-full h-full object-cover" src="hihi3.webp" alt="Làng nghề" onerror="this.style.display='none'">
                    <div class="absolute inset-0 bg-gradient-to-r from-emerald-950/90 via-teal-900/55 to-transparent"></div>
                    <div class="relative z-10 h-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center">
                        <div class="max-w-2xl text-white">
                            <span class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-emerald-900/80 border border-emerald-400/40 text-sun-400 text-xs font-bold mb-5 backdrop-blur-md">
                                <i class="fa-solid fa-hands"></i><span>LÀNG NGHỀ TRUYỀN THỐNG</span>
                            </span>
                            <h2 class="text-4xl sm:text-6xl font-black leading-tight drop-shadow-lg">Hồn Quê <span class="text-sun-400">Làng Nghề</span></h2>
                            <p class="mt-5 text-sm sm:text-base text-slate-100 leading-relaxed max-w-xl">Gốm đỏ Mang Thít, mây tre đan Hòa Tịnh, mỹ nghệ xơ dừa… tinh hoa thủ công của người dân miền Tây.</p>
                            <button onclick="switchTab('public')" class="mt-8 px-7 py-3.5 rounded-2xl bg-sun-500 hover:bg-sun-400 text-slate-900 font-extrabold text-xs shadow-lg shadow-amber-500/30 transition">Khám phá ngay <i class="fa-solid fa-arrow-right ml-1.5"></i></button>
                        </div>
                    </div>
                </div>

                <button onclick="homeMoveSlide(-1)" class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-black/30 hover:bg-black/60 text-white backdrop-blur-md transition"><i class="fa-solid fa-chevron-left"></i></button>
                <button onclick="homeMoveSlide(1)" class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-black/30 hover:bg-black/60 text-white backdrop-blur-md transition"><i class="fa-solid fa-chevron-right"></i></button>
                <div id="home-hero-dots" class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 flex space-x-2"></div>
            </div>

            <!-- THỐNG KÊ -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="h-reveal bg-white rounded-3xl p-6 shadow-sm border border-emerald-100 card-hover flex items-center space-x-4">
                        <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl"><i class="fa-solid fa-box-open"></i></div>
                        <div><p class="text-3xl font-black text-slate-900"><span id="home-stat-total">0</span>+</p><p class="text-[11px] font-semibold text-slate-500">Sản phẩm đạt chuẩn</p></div>
                    </div>
                    <div class="h-reveal bg-white rounded-3xl p-6 shadow-sm border border-emerald-100 card-hover flex items-center space-x-4">
                        <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center text-2xl"><i class="fa-solid fa-star"></i></div>
                        <div><p class="text-3xl font-black text-slate-900"><span id="home-stat-5">0</span></p><p class="text-[11px] font-semibold text-slate-500">Sản phẩm OCOP 5 sao</p></div>
                    </div>
                    <div class="h-reveal bg-white rounded-3xl p-6 shadow-sm border border-emerald-100 card-hover flex items-center space-x-4">
                        <div class="w-14 h-14 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-2xl"><i class="fa-solid fa-map-location-dot"></i></div>
                        <div><p class="text-3xl font-black text-slate-900"><span id="home-stat-prov">0</span></p><p class="text-[11px] font-semibold text-slate-500">Tỉnh thành liên kết</p></div>
                    </div>
                    <div class="h-reveal bg-white rounded-3xl p-6 shadow-sm border border-emerald-100 card-hover flex items-center space-x-4">
                        <div class="w-14 h-14 rounded-2xl bg-lime-50 text-lime-600 flex items-center justify-center text-2xl"><i class="fa-solid fa-shield-halved"></i></div>
                        <div><p class="text-3xl font-black text-slate-900"><span id="home-stat-pct">0</span>%</p><p class="text-[11px] font-semibold text-slate-500">Đã được thẩm định</p></div>
                    </div>
                </div>
            </div>

            <!-- GIỚI THIỆU CHƯƠNG TRÌNH -->
            <div id="home-intro" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="grid lg:grid-cols-2 gap-10 items-center">
                    <div class="h-reveal">
                        <p class="text-[11px] font-extrabold uppercase tracking-widest text-emerald-600 mb-2">Về chương trình</p>
                        <h2 class="h-title text-3xl sm:text-5xl font-black leading-tight">CHƯƠNG TRÌNH <br><span class="h-grad">MỖI XÃ MỘT SẢN PHẨM</span></h2>
                        <p class="mt-6 text-sm text-slate-600 leading-relaxed">OCOP (One Commune One Product) là chương trình phát triển kinh tế nông thôn theo hướng nâng cao giá trị, tập trung phát triển các sản phẩm truyền thống có lợi thế của từng địa phương, do hợp tác xã, doanh nghiệp nhỏ và hộ sản xuất thực hiện.</p>
                        <p class="mt-3 text-sm text-slate-600 leading-relaxed">Sản phẩm được đánh giá, phân hạng từ <strong class="text-emerald-700">3 đến 5 sao</strong> theo tiêu chí về chất lượng, câu chuyện sản phẩm và năng lực của chủ thể sản xuất.</p>
                        <ul class="mt-6 space-y-3 text-sm">
                            <li class="flex items-start space-x-3"><span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-[10px] mt-0.5"><i class="fa-solid fa-check"></i></span><span class="text-slate-700">Quảng bá đặc sản, làng nghề ba tỉnh Vĩnh Long – Trà Vinh – Bến Tre</span></li>
                            <li class="flex items-start space-x-3"><span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-[10px] mt-0.5"><i class="fa-solid fa-check"></i></span><span class="text-slate-700">Kết nối trực tiếp người tiêu dùng với cơ sở sản xuất</span></li>
                            <li class="flex items-start space-x-3"><span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center text-[10px] mt-0.5"><i class="fa-solid fa-check"></i></span><span class="text-slate-700">Minh bạch nguồn gốc</span></li>
                        </ul>
                        <button onclick="switchTab('public')" class="inline-flex items-center space-x-2 mt-8 px-7 py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-600/20 transition">
                            <span>Xem danh sách sản phẩm</span><i class="fa-solid fa-arrow-right"></i>
                        </button>
                    </div>

                    <div class="h-reveal relative">
                        <div class="absolute -top-6 -right-6 w-32 h-32 bg-amber-300/40 rounded-full blur-2xl h-floaty"></div>
                        <div class="absolute -bottom-6 -left-6 w-40 h-40 bg-emerald-300/40 rounded-full blur-2xl h-floaty" style="animation-delay:1.5s"></div>
                        <div id="home-intro-slider" class="relative aspect-square w-full rounded-3xl overflow-hidden shadow-xl bg-emerald-50 border border-emerald-100">
                            <img class="intro-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-1000" style="opacity:1" src="mathoadua1.jpg" alt="Mật hoa dừa" onerror="this.src='https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=800&auto=format&fit=crop'">
                            <img class="intro-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-1000" style="opacity:0" src="bt2.webp" alt="Bưởi năm roi" onerror="this.src='https://images.unsplash.com/photo-1611080626919-7cf5a9dbab5b?w=800&auto=format&fit=crop'">
                            <img class="intro-slide absolute inset-0 w-full h-full object-cover transition-opacity duration-1000" style="opacity:0" src="duasap1.jpg" alt="Dừa sáp" onerror="this.src='https://images.unsplash.com/photo-1582058091505-f87a2e55a40f?w=800&auto=format&fit=crop'">
                            <div id="home-intro-dots" class="absolute bottom-4 right-5 z-10 flex space-x-2"></div>
                        </div>
                        <div class="absolute bottom-6 left-6 z-10 bg-white/95 backdrop-blur-md rounded-2xl px-4 py-3 shadow-xl border border-emerald-100 flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-500 flex items-center justify-center"><i class="fa-solid fa-ribbon"></i></div>
                            <div><p class="text-[10px] font-bold text-slate-400 uppercase">Chứng nhận</p><p class="text-xs font-black text-slate-800">OCOP 3 – 5 Sao</p></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BA TỈNH -->
            <div class="bg-gradient-to-br from-emerald-900 via-emerald-800 to-teal-900 relative overflow-hidden">
                <div class="absolute inset-0 opacity-10" style="background-image:radial-gradient(#fbbf24 1px,transparent 1px);background-size:26px 26px"></div>
                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                    <div class="text-center mb-10 h-reveal">
                        <p class="text-[11px] font-extrabold uppercase tracking-widest text-sun-400 mb-2"></p>
                        <h2 class="h-title center text-3xl sm:text-4xl font-black text-white">Ba Tỉnh – Một Thương Hiệu</h2>
                    </div>
                    <div class="grid md:grid-cols-3 gap-6">
                        <button onclick="homeGoProvince('Vĩnh Long')" class="h-reveal group relative h-72 rounded-3xl overflow-hidden shadow-xl card-hover text-left">
                            <img src="buoi1.jpg" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700" onerror="this.src='https://images.unsplash.com/photo-1611080626919-7cf5a9dbab5b?w=700&auto=format&fit=crop'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/95 via-emerald-950/40 to-transparent"></div>
                            <div class="absolute bottom-0 p-6 text-white">
                                <span class="text-[10px] font-black uppercase tracking-widest text-sun-400"><i class="fa-solid fa-location-dot mr-1"></i>Tỉnh</span>
                                <h3 class="text-2xl font-black mt-1">Vĩnh Long</h3>
                                <p class="text-xs text-slate-200 mt-1">Bưởi năm roi, gốm đỏ Mang Thít, nem chua…</p>
                                <span class="inline-block mt-3 text-xs font-bold text-sun-400 group-hover:translate-x-1 transition"><span class="home-prov-count" data-prov="Vĩnh Long">15</span> sản phẩm <i class="fa-solid fa-arrow-right ml-1"></i></span>
                            </div>
                        </button>
                        <button onclick="homeGoProvince('Trà Vinh')" class="h-reveal group relative h-72 rounded-3xl overflow-hidden shadow-xl card-hover text-left">
                            <img src="mathoadua1.jpg" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700" onerror="this.src='https://images.unsplash.com/photo-1596040033229-a9821ebd058d?w=700&auto=format&fit=crop'">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/95 via-emerald-950/40 to-transparent"></div>
                            <div class="absolute bottom-0 p-6 text-white">
                                <span class="text-[10px] font-black uppercase tracking-widest text-sun-400"><i class="fa-solid fa-location-dot mr-1"></i>Tỉnh</span>
                                <h3 class="text-2xl font-black mt-1">Trà Vinh</h3>
                                <p class="text-xs text-slate-200 mt-1">Mật hoa dừa Sokfarm, ca cao Mekong, tôm khô…</p>
                                <span class="inline-block mt-3 text-xs font-bold text-sun-400 group-hover:translate-x-1 transition"><span class="home-prov-count" data-prov="Trà Vinh">15</span> sản phẩm <i class="fa-solid fa-arrow-right ml-1"></i></span>
                            </div>
                        </button>
                        <button onclick="homeGoProvince('Bến Tre')" class="h-reveal group relative h-72 rounded-3xl overflow-hidden shadow-xl card-hover text-left">
                            <img src="keo1.jpg" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/95 via-emerald-950/40 to-transparent"></div>
                            <div class="absolute bottom-0 p-6 text-white">
                                <span class="text-[10px] font-black uppercase tracking-widest text-sun-400"><i class="fa-solid fa-location-dot mr-1"></i>Tỉnh</span>
                                <h3 class="text-2xl font-black mt-1">Bến Tre</h3>
                                <p class="text-xs text-slate-200 mt-1">Kẹo dừa, dầu dừa, chôm chôm Chợ Lách…</p>
                                <span class="inline-block mt-3 text-xs font-bold text-sun-400 group-hover:translate-x-1 transition"><span class="home-prov-count" data-prov="Bến Tre">15</span> sản phẩm <i class="fa-solid fa-arrow-right ml-1"></i></span>
                            </div>
                        </button>
                    </div>
                </div>
            </div>

            <!-- SẢN PHẨM NỔI BẬT -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 h-reveal">
                    <div>
                        <p class="text-[11px] font-extrabold uppercase tracking-widest text-emerald-600 mb-2">Tuyển chọn</p>
                        <h2 class="h-title text-3xl sm:text-4xl font-black text-slate-900">SẢN PHẨM <span class="h-grad">NỔI BẬT</span></h2>
                    </div>
                    <div class="flex items-center space-x-2 overflow-x-auto pb-1 custom-scrollbar" id="home-tabs">
                        <button onclick="homeFilterProv('ALL')" data-p="ALL" class="px-5 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap bg-emerald-600 text-white shadow-sm transition">Tất cả</button>
                        <button onclick="homeFilterProv('Vĩnh Long')" data-p="Vĩnh Long" class="px-5 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap bg-white border border-slate-200 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition">Vĩnh Long</button>
                        <button onclick="homeFilterProv('Trà Vinh')" data-p="Trà Vinh" class="px-5 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap bg-white border border-slate-200 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition">Trà Vinh</button>
                        <button onclick="homeFilterProv('Bến Tre')" data-p="Bến Tre" class="px-5 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap bg-white border border-slate-200 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition">Bến Tre</button>
                    </div>
                </div>
                <div id="home-products" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6"></div>
                <div class="text-center mt-10">
                    <button onclick="switchTab('public')" class="inline-flex items-center space-x-2 px-8 py-3.5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold text-xs shadow-lg shadow-emerald-600/25 transition active:scale-95">
                        <span>Xem toàn bộ sản phẩm OCOP</span><i class="fa-solid fa-arrow-right"></i>
                    </button>
                </div>
            </div>

            <!-- BANNER KÊU GỌI NHÀ SẢN XUẤT -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="h-reveal rounded-3xl overflow-hidden bg-gradient-to-r from-[#FDE047] via-amber-300 to-amber-400 p-8 sm:p-10 flex flex-col md:flex-row items-center justify-between gap-6 shadow-lg border border-amber-300">
                    <div class="flex items-center space-x-5">
                        <div class="text-5xl sm:text-6xl font-black tracking-tight"><span class="text-emerald-700">O</span><span class="text-sun-600">C</span><span class="text-emerald-700">O</span><span class="text-sun-600">P</span></div>
                        <div>
                            <p class="text-xs font-extrabold uppercase tracking-widest text-emerald-900">One Commune One Product</p>
                            <p class="text-lg sm:text-xl font-black text-slate-900 leading-snug">Bạn là nhà sản xuất? Đăng ký đưa sản phẩm lên cổng OCOP Miền Tây ngay hôm nay.</p>
                        </div>
                    </div>
                    <button onclick="handleProtectedNavigation('producer')" class="px-7 py-3.5 rounded-2xl bg-emerald-800 hover:bg-emerald-900 text-white font-bold text-xs shadow-lg whitespace-nowrap transition active:scale-95"><i class="fa-solid fa-cloud-arrow-up mr-2"></i>Đăng ký hồ sơ</button>
                </div>
            </div>
<!-- HƯỚNG DẪN CẤP TÀI KHOẢN & CẤP LẠI MẬT KHẨU NHÀ SẢN XUẤT -->
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">
    <div class="h-reveal bg-white rounded-3xl border border-emerald-100 shadow-sm p-6 sm:p-8">
        <div class="flex items-start space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center text-xl flex-shrink-0"><i class="fa-solid fa-envelope-circle-check"></i></div>
            <div class="flex-1">
                <p class="text-[11px] font-extrabold uppercase tracking-widest text-emerald-600 mb-1">Dành cho nhà sản xuất</p>
                <h3 class="text-xl sm:text-2xl font-black text-slate-900">Hướng dẫn đăng ký tài khoản và cấp lại mật khẩu</h3>

                <div class="grid lg:grid-cols-2 gap-6 mt-5">

                    <!-- CỘT 1: ĐĂNG KÝ TÀI KHOẢN -->
                    <div>
                        <p class="text-sm font-extrabold text-emerald-700 mb-2"><i class="fa-solid fa-user-plus mr-1.5"></i>1. Đăng ký tài khoản mới</p>
                        <p class="text-sm text-slate-600 leading-relaxed">Tài khoản Nhà Sản Xuất <strong>không đăng ký tự động</strong>. Để được cấp tài khoản, cơ sở vui lòng gửi email và cung cấp một số thông tin cần thiết:
                            <a href="mailto:hotro.ocopmientay@gmail.com?subject=Dang%20ky%20tai%20khoan%20nha%20san%20xuat%20OCOP" class="font-bold text-emerald-700 underline">OCOP@gmail.com</a></p>

                        <div class="bg-amber-50/70 border border-amber-100 rounded-2xl p-4 mt-3">
                            <p class="font-extrabold text-slate-900 mb-2 text-sm">Nội dung email cần có</p>
                            <ul class="space-y-1.5 text-sm text-slate-700 list-disc pl-4">
                                <li>Tên cơ sở sản xuất, tỉnh thành</li>
                                <li>Họ tên, số điện thoại, Email người đại diện</li>
                                <li>Tên tài khoản mong muốn</li>
                            </ul>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-3"><i class="fa-regular fa-clock mr-1"></i>Quản trị viên sẽ xác minh và phản hồi trong 2–3 ngày làm việc. Tài khoản sẽ được gửi lại qua email.</p>
                    </div>

                    <!-- CỘT 2: CẤP LẠI MẬT KHẨU -->
                    <div>
                        <p class="text-sm font-extrabold text-rose-700 mb-2"><i class="fa-solid fa-key mr-1.5"></i>2. Quên mật khẩu? Xin cấp lại</p>
                        <p class="text-sm text-slate-600 leading-relaxed">Nếu đã có tài khoản nhưng quên mật khẩu, vui lòng gửi email về địa chỉ
                            <a href="mailto:OCOP@gmail.com?subject=Xin%20cap%20lai%20mat%20khau%20tai%20khoan%20nha%20san%20xuat%20OCOP" class="font-bold text-emerald-700 underline">OCOP@gmail.com</a>
                            với tiêu đề <strong>"Xin cấp lại mật khẩu"</strong> để Quản trị viên xác minh:</p>

                        <div class="bg-rose-50/70 border border-rose-100 rounded-2xl p-4 mt-3">
                            <p class="font-extrabold text-slate-900 mb-2 text-sm">Nội dung email cần có</p>
                            <ul class="space-y-1.5 text-sm text-slate-700 list-disc pl-4">
                                <li>Tên tài khoản đã đăng ký</li>
                                <li>Tên cơ sở sản xuất, tỉnh thành</li>
                                <li>Họ tên, số điện thoại người đại diện (đúng với thông tin lúc đăng ký)</li>
                                <li>Ảnh giấy chứng nhận OCOP hoặc giấy phép kinh doanh để đối chiếu chính chủ</li>
                            </ul>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-3"><i class="fa-regular fa-clock mr-1"></i>Quản trị viên sẽ xác minh và phản hồi trong 2–3 ngày làm việc. Mật khẩu mới sẽ được gửi qua email đã đăng ký.</p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
            <!-- TIN TỨC & VIDEO -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="mb-8 h-reveal">
                    <p class="text-[11px] font-extrabold uppercase tracking-widest text-emerald-600 mb-2">Cập nhật</p>
                    <h2 class="h-title text-3xl sm:text-4xl font-black text-slate-900">TIN TỨC & <span class="h-grad">SỰ KIỆN</span></h2>
                </div>
                <div class="grid lg:grid-cols-12 gap-6">
                    <div class="lg:col-span-7 h-reveal">
                        <!-- link VIDEO -->    
                        <a href="https://youtu.be/teHDUBraADA" target="_blank" class="group relative block h-[340px] sm:h-[420px] rounded-3xl overflow-hidden shadow-xl card-hover">
                         <!-- ảnh ở ngoài VIDEO -->   
                        <img src="mmm.png" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-700">
                            <div class="absolute inset-0 bg-gradient-to-t from-emerald-950/95 via-emerald-950/30 to-transparent"></div>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <!-- hình cắt nút play tam giác cuối dòng dưới --> 
                                <div class="w-20 h-20 rounded-full bg-sun-500/95 text-slate-900 flex items-center justify-center text-3xl shadow-2xl group-hover:scale-110 transition"><i class="fa-solid fa-play ml-1"></i></div>
                            </div>
                            <div class="absolute bottom-0 p-6 sm:p-8 text-white">
                                <span class="px-3 py-1 rounded-full bg-sun-500 text-slate-900 text-[10px] font-black uppercase">Video</span>
                                <h3 class="mt-3 text-xl sm:text-2xl font-black leading-snug">Phóng sự: Sản phẩm OCOP đến với người tiêu dùng</h3>
                                <p class="text-xs text-slate-200 mt-2">Xem các video về chương trình OCOP trên YouTube</p>
                            </div>
                        </a>
                    </div>
                    <div class="lg:col-span-5 space-y-4">
                        <div class="h-reveal flex items-center space-x-4 bg-white rounded-3xl p-3 border border-emerald-100 shadow-sm card-hover">
                            <img src="AA.webp" class="w-28 h-24 rounded-2xl object-cover flex-shrink-0">
                            <div><span class="text-[10px] font-black uppercase text-emerald-600">Chuyển đổi số</span><h4 class="text-sm font-bold text-slate-800 leading-snug mt-1 line-clamp-2">Chuyển tải “tài nguyên nhân văn” vào sản phẩm OCOP</h4><p class="text-[11px] text-slate-400 mt-1"><i class="fa-regular fa-calendar mr-1"></i>Cập nhật liên tục</p></div>
                        </div>
                        <div class="h-reveal flex items-center space-x-4 bg-white rounded-3xl p-3 border border-emerald-100 shadow-sm card-hover">
                            <img src="BB.webp" class="w-28 h-24 rounded-2xl object-cover flex-shrink-0">
                            <div><span class="text-[10px] font-black uppercase text-emerald-600">Thị trường</span><h4 class="text-sm font-bold text-slate-800 leading-snug mt-1 line-clamp-2">Đưa đặc sản Trà Vinh, Vĩnh Long, Bến Tre vào chuỗi phân phối hiện đại</h4><p class="text-[11px] text-slate-400 mt-1"><i class="fa-regular fa-calendar mr-1"></i>Cập nhật liên tục</p></div>
                        </div>
                        <div class="h-reveal flex items-center space-x-4 bg-white rounded-3xl p-3 border border-emerald-100 shadow-sm card-hover">
                            <img src="CC.jpg" class="w-28 h-24 rounded-2xl object-cover flex-shrink-0">
                            <div><span class="text-[10px] font-black uppercase text-emerald-600">Làng nghề</span><h4 class="text-sm font-bold text-slate-800 leading-snug mt-1 line-clamp-2">Gìn giữ và phát triển làng nghề thủ công mỹ nghệ miền Tây</h4><p class="text-[11px] text-slate-400 mt-1"><i class="fa-regular fa-calendar mr-1"></i>Cập nhật liên tục</p></div>
                        </div>
                        <div class="h-reveal flex items-center space-x-4 bg-white rounded-3xl p-3 border border-emerald-100 shadow-sm card-hover">
                            <img src="DD.jpg" class="w-28 h-24 rounded-2xl object-cover flex-shrink-0">
                            <div><span class="text-[10px] font-black uppercase text-emerald-600">Du lịch</span><h4 class="text-sm font-bold text-slate-800 leading-snug mt-1 line-clamp-2">Du lịch cộng đồng xứ dừa – điểm đến OCOP hấp dẫn</h4><p class="text-[11px] text-slate-400 mt-1"><i class="fa-regular fa-calendar mr-1"></i>Cập nhật liên tục</p></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- BẢN ĐỒ -->
            <div class="bg-white border-t border-emerald-100">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 grid lg:grid-cols-2 gap-10 items-center">
                    <div class="h-reveal">
                        <p class="text-[11px] font-extrabold uppercase tracking-widest text-emerald-600 mb-2">Kết nối</p>
                        <h2 class="h-title text-3xl sm:text-4xl font-black text-slate-900">KHU VỰC <span class="h-grad">LIÊN KẾT</span></h2>
                        <p class="mt-6 text-sm text-slate-600 leading-relaxed">Cần tư vấn hoặc kết nối với chủ thể sản xuất? Liên hệ ngay để được hỗ trợ.</p>
                        <div class="mt-6 flex flex-wrap gap-3">
                            <a href="tel:0974288781" class="px-6 py-3 rounded-2xl bg-[#319b6a] hover:bg-[#288359] text-white font-bold text-xs shadow-md transition"><i class="fa-solid fa-phone mr-2"></i>0974.288.781</a>
                            <a href="https://zalo.me/0974288781" target="_blank" class="px-6 py-3 rounded-2xl bg-[#2d65f2] hover:bg-[#2354cf] text-white font-bold text-xs shadow-md transition"><i class="fa-solid fa-comment-dots mr-2"></i>Chat Zalo</a>
                        </div>
                    </div>
                    <div class="h-reveal rounded-3xl overflow-hidden shadow-xl border border-emerald-100 h-[340px]">
                        <iframe class="w-full h-full" loading="lazy" src="https://www.google.com/maps?q=Tr%C3%A0+Vinh,+Vi%E1%BB%87t+Nam&output=embed"></iframe>
                    </div>
                </div>
            </div>

        </section>
        <!-- VIEW 1: PUBLIC PRODUCTS PORTAL -->
        <section id="view-public" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Hero Banner với Ảnh Nền OCOP & Lớp Phủ Trong Suốt -->
            <div class="relative rounded-3xl overflow-hidden text-white p-8 sm:p-12 mb-10 shadow-xl border border-emerald-600/30">
                
                /*Tấm ảnh nền OCOP nằm dưới cùng*/
                <img src="hihi.webp" 
                     alt="OCOP Banner Background" 
                     class="absolute inset-0 w-full h-full object-cover object-center"
                     onerror="this.src='https://images.unsplash.com/photo-1611080626919-7cf5a9dbab5b?w=1200&auto=format&fit=crop'">

                <!-- 2. Lớp phủ xanh lá sẫm trong suốt (Overlay) giúp chữ nổi bật và dễ đọc -->
                <div class="absolute inset-0 bg-gradient-to-r from-emerald-950/85 via-emerald-900/75 to-slate-900/65 backdrop-blur-[1px]"></div>

                <!-- 3. Nội dung chữ hiển thị phía trên -->
                <div class="relative z-10 max-w-3xl">
                    <div class="inline-flex items-center space-x-2 px-3.5 py-1.5 rounded-full bg-emerald-900/80 border border-emerald-400/40 text-sun-400 text-xs font-bold mb-4 backdrop-blur-md">
                        <i class="fa-solid fa-award"></i>
                        <span>CỔNG THƯƠNG MẠI & QUẢNG BÁ NÔNG SẢN CHÍNH THỨC</span>
                    </div>

                    <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-white mb-4 leading-tight drop-shadow-md">
                        Tôn Vinh Đặc Sản OCOP Cấp Tỉnh Miền Tây
                    </h1>

                    <p class="text-slate-100 text-xs sm:text-sm leading-relaxed mb-8 max-w-2xl font-normal drop-shadow">
                        Kết nối tiêu thụ sản phẩm nông nghiệp, thực phẩm chế biến và làng nghề thủ công tiêu biểu từ 3 tỉnh <strong class="text-sun-400 font-bold">Vĩnh Long, Trà Vinh & Bến Tre</strong>.
                    </p>

                    <!-- Thống kê số liệu -->
                    <div class="grid grid-cols-3 gap-4 pt-6 border-t border-white/20 max-w-md">
                        <div>
                            <p class="text-2xl sm:text-3xl font-black text-sun-400">45</p>
                            <p class="text-[11px] text-slate-200 font-medium">Sản phẩm đạt chuẩn</p>
                        </div>
                        <div>
                            <p class="text-2xl sm:text-3xl font-black text-white">03</p>
                            <p class="text-[11px] text-slate-200 font-medium">Tỉnh thành liên kết</p>
                        </div>
                        <div>
                            <p class="text-2xl sm:text-3xl font-black text-sun-400">100%</p>
                            <p class="text-[11px] text-slate-200 font-medium">Đã thẩm định</p>
                        </div>
                    </div>
                </div>
            </div> 

            <!-- Filters & Search Toolbar -->
            <div class="bg-white p-5 rounded-3xl shadow-sm border border-emerald-100 mb-8 space-y-4">
                <div class="flex items-center space-x-2 overflow-x-auto pb-2 custom-scrollbar">
                    <button onclick="setProvinceFilter('ALL')" id="tab-prov-ALL" class="px-5 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition bg-emerald-600 text-white shadow-sm">
                        Tất Cả Sản Phẩm (45)
                    </button>
                    <button onclick="setProvinceFilter('Vĩnh Long')" id="tab-prov-Vĩnh Long" class="px-5 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700">
                        <i class="fa-solid fa-location-dot text-emerald-600 mr-1.5"></i>Vĩnh Long (15)
                    </button>
                    <button onclick="setProvinceFilter('Trà Vinh')" id="tab-prov-Trà Vinh" class="px-5 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700">
                        <i class="fa-solid fa-location-dot text-emerald-600 mr-1.5"></i>Trà Vinh (15)
                    </button>
                    <button onclick="setProvinceFilter('Bến Tre')" id="tab-prov-Bến Tre" class="px-5 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700">
                        <i class="fa-solid fa-location-dot text-emerald-600 mr-1.5"></i>Bến Tre (15)
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 pt-1">
                    <div class="md:col-span-7 relative">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text" id="search-input" oninput="applyFilters()" placeholder="Tìm theo tên sản phẩm, hợp tác xã, cơ sở sản xuất..." 
                            class="w-full pl-11 pr-4 py-3 rounded-2xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-xs font-medium bg-slate-50/50">
                    </div>

                    <div class="md:col-span-3">
                        <select id="filter-stars" onchange="applyFilters()" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-xs font-bold text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            <option value="ALL">Tất cả xếp hạng sao</option>
                            <option value="5 sao">⭐⭐⭐⭐⭐ OCOP 5 Sao</option>
                            <option value="4 sao">⭐⭐⭐⭐ OCOP 4 Sao</option>
                            <option value="3 sao">⭐⭐⭐ OCOP 3 Sao</option>
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <button onclick="resetFilters()" class="w-full py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition flex items-center justify-center space-x-2">
                            <i class="fa-solid fa-rotate-left"></i>
                            <span>Đặt lại</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stats Bar -->
            <div class="flex items-center justify-between mb-6 px-1">
                <p class="text-xs sm:text-sm font-bold text-slate-600">
                    Hiển thị <span id="product-count" class="text-emerald-700 font-extrabold">0</span> sản phẩm chứng nhận
                </p>
                <div class="text-xs text-slate-400 flex items-center">
                    <i class="fa-solid fa-circle-check text-emerald-600 mr-1.5"></i>Dữ liệu cập nhật liên tục
                </div>
            </div>

            <!-- Products Dynamic Grid -->
            <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"></div>

            <!-- Empty State -->
            <div id="empty-state" class="hidden text-center py-16 bg-white rounded-3xl border border-dashed border-slate-300">
                <div class="w-16 h-16 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-3 text-2xl">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-800 mb-1">Không tìm thấy sản phẩm phù hợp</h3>
                <p class="text-xs text-slate-500">Vui lòng thử tìm kiếm lại với từ khóa khác.</p>
            </div>
        </section>

        <!-- VIEW 2: PRODUCER PORTAL -->
        <section id="view-producer" class="hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <div class="flex items-center space-x-3 mb-1">
                        <span class="px-3 py-1 bg-emerald-100 text-emerald-800 rounded-full text-xs font-black uppercase">Nhà Sản Xuất</span>
                        <h2 class="text-2xl font-black text-slate-900">Quản Lý & Thêm sản phẩm OCOP mới</h2>
                    </div>
                    <p class="text-xs text-slate-500"></p>
                </div>
                   <!-- nút thêm sp ocop mới -->
                <button onclick="openAddProductModal()" class="px-5 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-600/20 transition flex items-center space-x-2">
                    <i class="fa-solid fa-plus-circle"></i>
                    <span>Thêm sản phẩm OCOP mới</span>
                </button>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                    <h3 class="font-bold text-slate-800 text-sm">Danh Sách Bài Đăng Của Cơ Sở</h3>
                    <span class="text-xs bg-emerald-100 text-emerald-800 font-bold px-3 py-1 rounded-full">Trực tuyến</span>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-100/70 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                                <th class="py-4 px-6">Tên sản phẩm</th>
                                <th class="py-4 px-6">Chủ thể sản xuất</th>
                                <th class="py-4 px-6">Nơi sản xuất</th>
                                <th class="py-4 px-6">Phân hạng đề xuất</th>
                                <th class="py-4 px-6">Trạng thái duyệt</th>
                                <th class="py-4 px-6 text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody id="producer-items-table" class="divide-y divide-slate-100 text-xs font-medium"></tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- VIEW 3: ADMIN PORTAL -->
        <section id="view-admin" class="hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="mb-8">
                <div class="flex items-center space-x-3 mb-1">
                    <span class="px-3 py-1 bg-amber-100 text-amber-900 rounded-full text-xs font-black uppercase">Quản Trị Viên</span>
                    <h2 class="text-2xl font-black text-slate-900">Quản trị viên Thẩm Định & Phê Duyệt</h2>
                </div>
                <p class="text-xs text-slate-500">Xem xét và phê duyệt hoặc từ chối sản phẩm OCOP đăng ký từ cơ sở sản xuất.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-8">
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl font-bold">
                        <i class="fa-solid fa-hourglass-half"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Chờ Thẩm Định</p>
                        <p id="stat-pending" class="text-2xl font-black text-slate-800">0</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl font-bold">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Đã Duyệt Công Khai</p>
                        <p id="stat-approved" class="text-2xl font-black text-slate-800">0</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-xl font-bold">
                        <i class="fa-solid fa-circle-xmark"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Đã Từ Chối</p>
                        <p id="stat-rejected" class="text-2xl font-black text-slate-800">0</p>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm flex items-center space-x-4">
                    <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center text-xl font-bold">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase">Tổng Bài Đăng</p>
                        <p id="stat-total" class="text-2xl font-black text-slate-800">0</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-8">
                <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                    <h3 class="font-bold text-slate-800 text-sm">Hồ Sơ Sản Phẩm OCOP Mới Cần Duyệt</h3>
                    <span class="text-xs text-amber-700 bg-amber-50 font-bold px-3 py-1 rounded-full">Yêu cầu xử lý</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
    <tr class="bg-slate-100/70 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider border-b border-slate-200">
        <th class="py-4 px-6">Hình ảnh</th>
        <th class="py-4 px-6">Tên sản phẩm</th>
        <th class="py-4 px-6">Chủ thể sản xuất</th>
        <th class="py-4 px-6">Tỉnh thành</th>
        <th class="py-4 px-6">Hạng sao</th>
        <th class="py-4 px-6 text-center">Xử lý Phê Duyệt</th>
    </tr>
</thead>
                        <tbody id="admin-pending-table" class="divide-y divide-slate-100 text-xs font-medium"></tbody>
                    </table>
                </div>
            </div>
<div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-8">
    <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
        <h3 class="font-bold text-slate-800 text-sm">Yêu Cầu Xóa Sản Phẩm OCOP</h3>
        <span class="text-xs text-rose-700 bg-rose-50 font-bold px-3 py-1 rounded-full">Cần xác minh</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-100/70 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                    <th class="py-4 px-6">Sản phẩm</th>
                    <th class="py-4 px-6">Người yêu cầu</th>
                    <th class="py-4 px-6">Minh chứng là chủ sản phẩm</th>
                    <th class="py-4 px-6">Lý do xóa</th>
                    <th class="py-4 px-6 text-center">Xử lý</th>
                </tr>
            </thead>
            <tbody id="admin-delete-table" class="divide-y divide-slate-100 text-xs font-medium"></tbody>
        </table>
    </div>
</div>
            <div class="flex justify-end">
                <button onclick="resetToDefaultData()" class="text-xs text-slate-400 hover:text-rose-600 font-bold transition flex items-center">
                    <i class="fa-solid fa-arrow-rotate-left mr-1.5"></i> Khôi phục dữ liệu gốc sản phẩm
                </button>
            </div>
        </section>

    </main>

    <!-- FOOTER -->
       <!-- FOOTER -->
    <footer class="relative overflow-hidden shrink-0 bg-[#ecfad1] text-emerald-950 border-t border-emerald-200 mt-auto pb-16 lg:pb-0">
        <!-- Ảnh nền -->
        <img src="footer.jpg" alt="" class="absolute inset-0 w-full h-full object-cover object-right" onerror="this.style.display='none'">
        <!-- Lớp phủ sáng: đặc bên trái (cho chữ), mờ dần bên phải (lộ ảnh) -->
        <div class="absolute inset-0 bg-gradient-to-r from-[#ecfad1] via-[#ecfad1]/90 to-[#ecfad1]/10"></div>
        <!-- Vạch màu đầu footer -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 via-amber-400 to-red-400"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 pb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-8 lg:gap-10 pb-10 border-b-2 border-emerald-400/70">

                <!-- Cột 1: Giới thiệu -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="flex items-center space-x-3.5">
                        <div class="w-12 h-12 rounded-full overflow-hidden shadow-md border-2 border-white flex items-center justify-center bg-white flex-shrink-0">
                            <img src="logo ocop.jpg" alt="OCOP Logo" class="w-full h-full object-cover"
                                 onerror="this.onerror=null; this.src='logo.png';">
                        </div>
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="font-black text-xl tracking-tight text-emerald-950">OCOP MIỀN TÂY</span>
                                <span class="px-2 py-0.5 rounded-full bg-amber-400 text-amber-950 text-[10px] font-black">ĐBSCL</span>
                            </div>
                            <p class="text-xs font-extrabold text-emerald-800 uppercase tracking-wider">Vĩnh Long • Trà Vinh • Bến Tre</p>
                        </div>
                    </div>
                    <p class="text-sm text-emerald-950 font-semibold leading-relaxed">
                        Cổng thông tin giới thiệu, kết nối giao thương và quảng bá các sản phẩm đặc sản nông nghiệp, làng nghề truyền thống đạt chuẩn OCOP từ 3 đến 5 sao khu vực Đồng bằng sông Cửu Long.
                    </p>
                    <div class="pt-1">
                        <span class="inline-flex items-center px-3.5 py-1.5 rounded-full bg-white/90 border border-emerald-400 text-xs font-bold text-emerald-900">
                            <i class="fa-solid fa-certificate text-amber-500 mr-1.5"></i>Chương trình mỗi xã một sản phẩm
                        </span>
                    </div>
                </div>

                <!-- Cột 2: Khám phá nhanh -->
                <div class="lg:col-span-3 space-y-3.5">
                    <h4 class="text-sm font-black uppercase tracking-wider text-emerald-950">Khám Phá Nhanh</h4>
                    <ul class="space-y-2.5 text-sm text-emerald-950 font-bold">
                        <li>
                            <button onclick="switchTab('public'); setProvinceFilter('ALL'); window.scrollTo({top: 0, behavior: 'smooth'});" class="hover:text-emerald-600 transition flex items-center">
                                <i class="fa-solid fa-chevron-right text-[10px] text-emerald-700 mr-2"></i>Tất cả sản phẩm OCOP
                            </button>
                        </li>
                        <li>
                            <button onclick="switchTab('public'); setProvinceFilter('Vĩnh Long'); window.scrollTo({top: 400, behavior: 'smooth'});" class="hover:text-emerald-600 transition flex items-center">
                                <i class="fa-solid fa-chevron-right text-[10px] text-emerald-700 mr-2"></i>Đặc sản tỉnh Vĩnh Long
                            </button>
                        </li>
                        <li>
                            <button onclick="switchTab('public'); setProvinceFilter('Trà Vinh'); window.scrollTo({top: 400, behavior: 'smooth'});" class="hover:text-emerald-600 transition flex items-center">
                                <i class="fa-solid fa-chevron-right text-[10px] text-emerald-700 mr-2"></i>Đặc sản tỉnh Trà Vinh
                            </button>
                        </li>
                        <li>
                            <button onclick="switchTab('public'); setProvinceFilter('Bến Tre'); window.scrollTo({top: 400, behavior: 'smooth'});" class="hover:text-emerald-600 transition flex items-center">
                                <i class="fa-solid fa-chevron-right text-[10px] text-emerald-700 mr-2"></i>Đặc sản tỉnh Bến Tre
                            </button>
                        </li>
                        <li>
                            <button onclick="handleProtectedNavigation('producer')" class="hover:text-amber-600 transition flex items-center">
                                <i class="fa-solid fa-chevron-right text-[10px] text-amber-600 mr-2"></i>Đăng ký hồ sơ OCOP
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- Cột 3: Liên hệ -->
                <div class="lg:col-span-4 space-y-3.5">
                    <h4 class="text-sm font-black uppercase tracking-wider text-emerald-950">Thông Tin Liên Hệ & Hỗ Trợ</h4>
                    <ul class="space-y-3 text-sm text-emerald-950 font-bold">
                        <li class="flex items-start space-x-3">
                            <div class="w-8 h-8 rounded-lg bg-white border border-emerald-400 shadow-sm flex items-center justify-center text-emerald-700 flex-shrink-0 mt-0.5">
                                <i class="fa-solid fa-location-dot text-xs"></i>
                            </div>
                            <span>Khu vực liên kết vùng: Tỉnh Trà Vinh, Tỉnh Vĩnh Long & Tỉnh Bến Tre</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-lg bg-white border border-emerald-400 shadow-sm flex items-center justify-center text-emerald-700 flex-shrink-0">
                                <i class="fa-solid fa-phone text-xs"></i>
                            </div>
                            <a href="tel:0974288781" class="hover:text-emerald-600 transition font-black">Hotline / Zalo: 0974.288.781</a>
                        </li>
                        <li class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-lg bg-white border border-emerald-400 shadow-sm flex items-center justify-center text-emerald-700 flex-shrink-0">
                                <i class="fa-solid fa-envelope text-xs"></i>
                            </div>
                            <span>OCOP@gmail.com</span>
                        </li>
                        <li class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-lg bg-white border border-emerald-400 shadow-sm flex items-center justify-center text-amber-600 flex-shrink-0">
                                <i class="fa-solid fa-clock text-xs"></i>
                            </div>
                            <span>Giờ làm việc: 07:30 – 17:00 (Thứ 2 – Thứ 7)</span>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Dòng bản quyền -->
            <div class="pt-6 flex flex-col sm:flex-row justify-between items-center gap-3 text-xs text-emerald-950 font-bold">
                <p>© 2026 <strong class="font-black">Cổng Thông Tin & Thương Mại Điện Tử OCOP Miền Tây</strong>. Bản quyền được bảo lưu.</p>
                <div class="flex items-center space-x-4">
                    <span>Đồ án Cơ sở ngành • Công nghệ Thông tin</span>
                    <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})" class="px-3 py-1.5 rounded-xl bg-emerald-800 hover:bg-emerald-900 text-white border border-emerald-800 font-bold transition flex items-center space-x-1.5">
                        <i class="fa-solid fa-arrow-up text-[10px]"></i>
                        <span>Lên đầu trang</span>
                    </button>
                </div>
            </div>
        </div>
    </footer>
    <!-- MODALS SECTION -->
    <!-- LOGIN MODAL -->
    <div id="modal-login" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative border border-slate-100">
            <button onclick="closeLoginModal()" class="absolute right-5 top-5 text-slate-400 hover:text-slate-600 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="text-center mb-6">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center mx-auto mb-3 text-2xl">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3 class="text-xl font-black text-slate-900">Đăng Nhập Hệ Thống</h3>
                <p class="text-xs text-slate-500 mt-1">Chọn vai trò đăng nhập của bạn</p>
            </div>

            <div class="grid grid-cols-2 gap-2 bg-slate-100 p-1.5 rounded-2xl mb-6">
                <button onclick="setLoginRole('producer')" id="role-tab-producer" class="py-2 rounded-xl text-xs font-bold transition bg-white text-emerald-700 shadow-sm">
                    Nhà Sản Xuất
                </button>
                <button onclick="setLoginRole('admin')" id="role-tab-admin" class="py-2 rounded-xl text-xs font-bold transition text-slate-600 hover:text-slate-900">
                    Quản Trị Viên
                </button>
            </div>

            <form onsubmit="handleLoginSubmit(event)" class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tên tài khoản</label>
                    <input type="text" id="login-username" required placeholder="Nhập tài khoản..." 
                        class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Mật khẩu</label>
                    <input type="password" id="login-password" required placeholder="Nhập mật khẩu..." 
                        class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <div id="login-hint-box" class="p-3 bg-emerald-50 border border-emerald-100 rounded-2xl text-[11px] text-emerald-800">
                    <p class="font-bold mb-0.5"><i class="fa-solid fa-key mr-1"></i>Tài khoản dùng thử:</p>
                    <p id="login-hint-text">Nhà sản xuất: <code class="font-bold">nsx</code> / Mật khẩu: <code class="font-bold">nsx123</code></p>
                </div>
<p class="text-[11px] text-slate-500 leading-relaxed">
    <i class="fa-solid fa-circle-info text-emerald-600 mr-1"></i>Chưa có tài khoản Nhà sản xuất? Gửi email giấy tờ chứng nhận OCOP tới
    <a href="mailto:hotro.ocopmientay@gmail.com" class="font-bold text-emerald-700 underline">OCOP@gmail.com</a> để được cấp tài khoản.
</p>
                <button type="submit" class="w-full py-3.5 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-600/20 transition">
                    Xác Nhận Đăng Nhập
                </button>
            </form>
        </div>
    </div>

    <!-- PRODUCT DETAIL MODAL -->
    <div id="modal-product-detail" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-3 sm:p-6">
        <div class="bg-[#f4f6f8] rounded-3xl max-w-5xl w-full p-6 sm:p-10 shadow-2xl relative border border-slate-200 max-h-[92vh] overflow-y-auto custom-scrollbar">
            <button onclick="closeDetailModal()" class="absolute right-6 top-6 w-9 h-9 rounded-full bg-slate-200 hover:bg-slate-300 text-slate-600 flex items-center justify-center text-lg transition z-10">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <nav class="text-xs font-medium text-slate-500 mb-6 flex items-center space-x-2">
                <span class="hover:text-emerald-700 cursor-pointer" onclick="closeDetailModal()">Trang chủ</span>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span class="hover:text-emerald-700 cursor-pointer" onclick="closeDetailModal()">Sản phẩm OCOP</span>
                <i class="fa-solid fa-chevron-right text-[9px] text-slate-400"></i>
                <span id="detail-breadcrumb-name" class="font-bold text-slate-800">Tên Sản Phẩm</span>
            </nav>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                
                <div class="md:col-span-5 relative">
                    <div class="relative rounded-3xl overflow-hidden shadow-lg border border-slate-200 bg-white group">
                        <img id="detail-img" src="" alt="Detail Product" class="w-full h-80 sm:h-[400px] object-cover transition-transform duration-500 group-hover:scale-105 cursor-pointer">
                        
                        <div class="absolute top-4 left-4 bg-black/75 backdrop-blur-md px-3 py-1.5 rounded-full text-xs font-bold text-white flex items-center space-x-1.5 shadow-md">
                            <span id="detail-stars-badge" class="text-amber-400 font-extrabold">OCOP 3 Sao</span>
                            <div id="detail-stars-icons" class="text-amber-400 text-[10px] space-x-0.5">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                            </div>
                        </div>

                        <div class="absolute bottom-4 left-4 right-4 bg-black/60 backdrop-blur-md px-3.5 py-2 rounded-xl text-white text-[11px] font-medium flex items-center space-x-2 border border-white/10">
                            <i class="fa-solid fa-location-dot text-emerald-400"></i>
                            <span id="detail-location" class="truncate">Địa chỉ sản xuất</span>
                        </div>
                    </div>

                    <div id="detail-gallery" class="flex space-x-2 mt-3 overflow-x-auto pb-1"></div>

                    <!-- KHỐI CHỨNG NHẬN OCOP MÀU XANH LÁ ĐẬM SẪM -->
                    <div class="mt-4 bg-[#06231a] text-white rounded-3xl p-5 shadow-lg border border-emerald-800/40 space-y-4">
                        <div class="flex items-center justify-between border-b border-white/10 pb-3">
                            <div class="flex items-center space-x-2 text-xs font-bold text-amber-400 tracking-wider">
                                <i class="fa-solid fa-shield-halved text-sm"></i>
                                <span>CHỨNG NHẬN OCOP</span>
                            </div>
                            <span id="detail-cert-badge-stars" class="bg-amber-400 text-slate-950 font-black text-xs px-3.5 py-1 rounded-full shadow-sm">
                                3 Sao
                            </span>
                        </div>

                        <div class="flex items-center space-x-3.5 pt-1">
                            <div class="w-12 h-12 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center text-amber-400 text-xl flex-shrink-0">
                                <i class="fa-solid fa-ribbon"></i>
                            </div>
                            <div class="space-y-1">
                                <h4 class="font-bold text-sm text-white">Sản Phẩm OCOP Đạt Chuẩn</h4>
                                <p id="detail-cert-desc" class="text-xs text-slate-300 leading-relaxed font-normal">
                                    Đã được thẩm định chất lượng & cấp chứng nhận OCOP 3 sao tỉnh Vĩnh Long.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="md:col-span-7 space-y-5">
                    <div class="text-[11px] font-extrabold uppercase tracking-widest text-emerald-700 flex items-center space-x-1.5">
                        <span id="detail-category">SẢN PHẨM TRUYỀN THỐNG</span>
                        <span>•</span>
                        <span id="detail-unit">ĐẶC SẢN NÔNG NGHIỆP</span>
                    </div>

                    <h2 id="detail-title" class="text-2xl sm:text-3xl font-black text-slate-900 leading-snug">
                        Tên sản phẩm OCOP
                    </h2>

                    <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-semibold text-slate-400 mb-0.5">Giá tham khảo:</p>
                            <p id="detail-price" class="text-2xl font-black text-emerald-600">Liên hệ</p>
                        </div>
                        <div class="text-right border-l border-slate-100 pl-6">
                            <p class="text-[11px] font-semibold text-slate-400 mb-0.5">Quy cách đóng gói:</p>
                            <p id="detail-spec" class="text-xs font-bold text-slate-800">Theo tiêu chuẩn NSX</p>
                        </div>
                    </div>

                    <div class="space-y-2 pt-1">
                        <p id="detail-desc" class="text-xs sm:text-sm text-slate-600 leading-relaxed font-normal">
                            Mô tả chi tiết sản phẩm...
                        </p>
                    </div>
  <!-- thông tin trong chi tiết trên phần liên hệ -->
    <!-- 2 dòng chữ trên phần liên hệ trực tiếp của mỗi sp -->
                                        <div class="bg-emerald-50/60 rounded-2xl p-4 border border-emerald-100/80 text-xs space-y-2.5">
    <p class="flex items-center space-x-3">
        <i class="fa-regular fa-building w-5 text-center text-base text-emerald-800" title="Chủ thể / Cơ sở"></i>
        <span id="detail-producer" class="text-emerald-800 font-semibold">HTX / Cơ sở sản xuất</span>
    </p>
    <p class="flex items-center space-x-3">
        <i class="fa-solid fa-location-dot w-5 text-center text-base text-emerald-800" title="Tỉnh thành"></i>
        <span id="detail-province" class="text-emerald-800 font-semibold">Vĩnh Long</span>
    </p>
</div>
                    <div id="detail-reject-box" class="hidden bg-rose-50 border border-rose-200 rounded-2xl p-4 text-xs">
                        <p class="font-extrabold text-rose-800 mb-1"><i class="fa-solid fa-circle-xmark mr-1"></i>Hồ sơ bị từ chối</p>
                        <p id="detail-reject-reason" class="text-rose-900 whitespace-pre-line leading-relaxed"></p>
                        <p class="text-[11px] text-rose-700 mt-2">Vui lòng chỉnh sửa theo lý do trên và gửi lại hồ sơ mới.</p>
                    </div>
                    <!-- KHỐI LIÊN HỆ TRỰC TIẾP CHỦ THỂ SẢN XUẤT -->
                    <div class="bg-[#ebfbf3] border border-emerald-200/80 rounded-3xl p-5 sm:p-6 shadow-sm relative overflow-hidden">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h4 class="font-black text-slate-900 text-base sm:text-lg">Liên Hệ Trực Tiếp </h4>
                                <p class="text-xs text-slate-600 mt-1">Kết nối trực tiếp - Tìm hiểu thông tin, tư vấn nguồn gốc và chất lượng sản phẩm</p>
                            </div>
                            <div class="text-emerald-600 text-xl sm:text-2xl ml-2">
                                <i class="fa-regular fa-shield-check"></i>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <!-- Nút Gọi điện thoại -->
                          <a id="detail-phone-link" href="tel:0974288781" class="flex items-center justify-center space-x-3 bg-[#319b6a] hover:bg-[#288359] text-white py-3.5 px-4 rounded-2xl transition shadow-md group">
                                <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center text-white text-lg">
                                    <i class="fa-solid fa-phone"></i>
                                </div>
                                <div class="text-left">
                                    <p id="detail-phone-text" class="text-lg font-black tracking-tight leading-none">0974.288.781</p>
                                    <p class="text-[10px] uppercase font-bold tracking-wider opacity-90">Gọi điện thoại trực tiếp</p>
                    
                                </div>
                            </a>

                            <!-- Nút Kết nối Zalo -->
                            <a href="https://zalo.me/0974288781" target="_blank" class="flex items-center justify-center space-x-3 bg-[#2d65f2] hover:bg-[#2354cf] text-white py-3.5 px-4 rounded-2xl transition shadow-md group">
                                <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center text-white text-lg">
                                    <i class="fa-solid fa-comment-dots"></i>
                                </div>
                                <div class="text-left">
                                    <p class="text-[10px] uppercase font-bold tracking-wider opacity-90">Chat tư vấn qua Zalo</p>
                                    <p class="text-lg font-black tracking-tight leading-none">Kết Nối Zalo</p>
                                </div>
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    <!-- CONTACT MODAL: THÔNG TIN CHỦ THỂ OCOP (GỌI NGAY) -->
    <div id="modal-contact" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[60] hidden flex items-center justify-center p-4" onclick="closeContactModal()">
        <div class="bg-white rounded-3xl max-w-xl w-full shadow-2xl relative border border-slate-200 overflow-hidden" onclick="event.stopPropagation()">
            <div class="bg-gradient-to-r from-emerald-800 via-emerald-800 to-teal-800 px-6 sm:px-8 pt-7 pb-6 relative">
                <button onclick="closeContactModal()" class="absolute right-5 top-5 w-10 h-10 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center text-lg transition">
                    <i class="fa-solid fa-xmark"></i>
                </button>
                <div class="flex items-center space-x-2 text-sun-400 text-xs font-extrabold uppercase tracking-wider mb-2">
                    <i class="fa-regular fa-building"></i><span>Thông tin cơ sở sản xuất</span>
                </div>
                <h3 id="contact-producer" class="text-xl sm:text-2xl font-black text-white leading-snug pr-10">Tên chủ thể</h3>
                <p class="mt-2 text-sm text-emerald-100 flex items-center space-x-2">
                    <i class="fa-solid fa-location-dot text-sun-400"></i><span id="contact-location">Địa chỉ</span>
                </p>
            </div>

            <div class="p-5 sm:p-7 space-y-5">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <a id="contact-phone-link" href="tel:0974288781" class="flex items-center space-x-3 bg-[#319b6a] hover:bg-[#288359] text-white py-4 px-5 rounded-2xl transition shadow-lg shadow-emerald-700/20">
                        <i class="fa-solid fa-phone-volume text-amber-300 text-2xl"></i>
                        <div class="text-left">
                            <p class="text-[11px] font-semibold opacity-90">Gọi điện thoại trực tiếp</p>
                            <p id="contact-phone-text" class="text-xl font-black tracking-tight leading-tight">0974.288.781</p>
                        </div>
                    </a>
                    <a id="contact-zalo-link" href="https://zalo.me/0974288781" target="_blank" class="flex items-center space-x-3 bg-[#2d65f2] hover:bg-[#2354cf] text-white py-4 px-5 rounded-2xl transition shadow-lg shadow-blue-600/20">
                        <i class="fa-regular fa-comment text-amber-300 text-2xl"></i>
                        <div class="text-left">
                            <p class="text-[11px] font-semibold opacity-90">Chat tư vấn qua Zalo</p>
                            <p class="text-xl font-black tracking-tight leading-tight">Kết Nối Zalo</p>
                        </div>
                    </a>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-slate-50/70 p-5 space-y-4">
                    <div class="flex items-start space-x-3">
                        <i class="fa-regular fa-user text-emerald-700 text-lg mt-1"></i>
                        <div>
                            <p class="text-xs text-slate-500">Người đại diện:</p>
                            <p id="contact-rep" class="text-base font-black text-slate-900">Người đại diện</p>
                        </div>
                    </div>
                    <div class="border-t border-slate-200"></div>
                    <div class="flex items-start space-x-3">
                        <i class="fa-regular fa-building text-emerald-700 text-lg mt-1"></i>
                        <div>
                            <p class="text-xs text-slate-500">Đơn vị:</p>
                            <p id="contact-unit" class="text-base font-black text-slate-900">Đơn vị</p>
                            <p id="contact-unit-loc" class="text-sm text-slate-500 mt-0.5">Địa chỉ</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ADD PRODUCT MODAL FOR PRODUCER -->
    <div id="modal-add-product" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl relative border border-slate-100 max-h-[90vh] overflow-y-auto custom-scrollbar">
            <button onclick="closeAddProductModal()" class="absolute right-5 top-5 text-slate-400 hover:text-slate-600 text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>

            <div class="mb-6">
                <h3 class="text-xl font-black text-slate-900">Thông Tin Sản Phẩm OCOP Mới</h3>
                <p class="text-xs text-slate-500 mt-1">Điền đầy đủ thông tin sản phẩm để gửi quản trị viên duyệt bài.</p>
            </div>
  <!-- bấm gửi tt thêm sp mới -->
            <form onsubmit="handleAddProductSubmit(event)" class="space-y-4 text-xs">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Tên sản phẩm OCOP *</label>
                    <input type="text" id="add-title" required placeholder="Ví dụ: Bưởi da xanh Mỹ Hòa..." 
                        class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Tỉnh thành *</label>
                        <select id="add-province" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500">
                            <option value="Vĩnh Long">Vĩnh Long</option>
                            <option value="Trà Vinh">Trà Vinh</option>
                            <option value="Bến Tre">Bến Tre</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Hạng sao OCOP đề xuất *</label>
                        <select id="add-rank" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500">
                            <option value="5 sao">5 Sao (Phân hạng Quốc gia)</option>
                            <option value="4 sao">4 Sao (Cấp Tỉnh)</option>
                            <option value="3 sao">3 Sao (Cấp Tỉnh)</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Chủ thể / Cơ sở sản xuất *</label>
                        <input type="text" id="add-producer" required placeholder="Ví dụ: HTX Nông Nghiệp..." 
                            class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Địa chỉ / Nơi sản xuất *</label>
                        <input type="text" id="add-location" required placeholder="Ví dụ: Huyện Tam Bình..." 
                            class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                </div>

                <div>
    <label class="block font-bold text-slate-700 mb-1">Hình ảnh sản phẩm * <span class="font-normal text-slate-400">(tối đa 5 ảnh, mỗi ảnh ≤ 3MB)</span></label>
    <input type="file" id="add-image-files" accept="image/jpeg,image/png,image/webp" multiple onchange="previewAddImages()"
        class="w-full px-4 py-3 rounded-2xl border border-dashed border-emerald-300 bg-emerald-50/40 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
    <div id="add-image-preview" class="flex flex-wrap gap-2 mt-2"></div>
        <input type="hidden" id="add-image" value="">
    <p class="text-[10px] text-slate-400 mt-1"></p>
</div>

<div class="p-3 bg-amber-50 border border-amber-100 rounded-2xl text-[11px] text-amber-900 leading-relaxed">
    <p class="font-bold mb-1"><i class="fa-solid fa-triangle-exclamation mr-1"></i>Hồ sơ có thể bị từ chối nếu:</p>
    <ul class="list-disc pl-4 space-y-0.5">
        <li>Hình ảnh mờ, không đúng sản phẩm hoặc lấy từ nguồn khác</li>
        <li>Thông tin cơ sở, địa chỉ không chính xác hoặc không xác minh được</li>
        <li>Sản phẩm chưa có / không khớp chứng nhận OCOP</li>
        <li>Hạng sao đề xuất không đúng với chứng nhận</li>
        <li>Mô tả sai sự thật, trùng lặp với sản phẩm đã đăng</li>
    </ul>
    <p class="mt-1">Lý do cụ thể sẽ hiển thị ở cột "Trạng thái duyệt" để bạn chỉnh sửa và gửi lại.</p>
</div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Mô tả sản phẩm</label>
                    <textarea id="add-desc" rows="3" placeholder="Giới thiệu về hương vị, đặc điểm và quy trình sản xuất..." 
                        class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
                </div>

                <div class="pt-2 flex justify-end space-x-3">
                    <button type="button" onclick="closeAddProductModal()" class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold transition">
                        Hủy
                    </button>
                    <button type="submit" class="px-6 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold transition shadow-md shadow-emerald-600/20">
                        Gửi
                    </button>
                </div>
            </form>
        </div>
    </div>
<!-- REJECT REASON MODAL (ADMIN) -->
<div id="modal-reject" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative border border-slate-100">
        <button onclick="closeRejectModal()" class="absolute right-5 top-5 text-slate-400 hover:text-slate-600 text-lg"><i class="fa-solid fa-xmark"></i></button>
        <h3 class="text-xl font-black text-slate-900 mb-1">Từ chối hồ sơ</h3>
        <p id="reject-product-name" class="text-xs text-slate-500 mb-4"></p>
        <input type="hidden" id="reject-id">
        <label class="block text-xs font-bold text-slate-700 mb-2">Chọn nhanh lý do</label>
        <div class="flex flex-wrap gap-2 mb-3 text-[11px] font-bold">
            <button type="button" onclick="addRejectReason('Hình ảnh sản phẩm không rõ ràng hoặc không đúng sản phẩm.')" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-emerald-50 text-slate-600">Ảnh không đạt</button>
            <button type="button" onclick="addRejectReason('Thông tin chủ thể/địa chỉ sản xuất không xác minh được.')" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-emerald-50 text-slate-600">Thông tin chủ thể</button>
            <button type="button" onclick="addRejectReason('Sản phẩm chưa có hoặc không khớp chứng nhận OCOP.')" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-emerald-50 text-slate-600">Chưa có chứng nhận</button>
            <button type="button" onclick="addRejectReason('Hạng sao đề xuất không đúng với chứng nhận.')" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-emerald-50 text-slate-600">Sai hạng sao</button>
            <button type="button" onclick="addRejectReason('Nội dung mô tả sai sự thật hoặc trùng lặp sản phẩm đã đăng.')" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-emerald-50 text-slate-600">Mô tả/Trùng lặp</button>
        </div>
        <textarea id="reject-reason" rows="4" placeholder="Nhập lý do từ chối để nhà sản xuất chỉnh sửa..." class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-xs focus:ring-2 focus:ring-rose-400 focus:outline-none"></textarea>
        <div class="pt-4 flex justify-end space-x-3 text-xs">
            <button type="button" onclick="closeRejectModal()" class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold">Hủy</button>
            <button type="button" onclick="submitReject()" class="px-6 py-3 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-bold">Xác nhận từ chối</button>
        </div>
    </div>
</div>

<!-- DELETE REQUEST MODAL (PRODUCER) -->
<div id="modal-delete-request" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl relative border border-slate-100 max-h-[90vh] overflow-y-auto custom-scrollbar">
        <button onclick="closeDeleteRequestModal()" class="absolute right-5 top-5 text-slate-400 hover:text-slate-600 text-lg"><i class="fa-solid fa-xmark"></i></button>
        <h3 class="text-xl font-black text-slate-900">Yêu Cầu Xóa Sản Phẩm OCOP</h3>
        <p class="text-xs text-slate-500 mt-1 mb-5">Để tránh xóa nhầm, vui lòng cung cấp thông tin chứng minh bạn là người sản xuất ra sản phẩm này.</p>
        <form onsubmit="handleDeleteRequestSubmit(event)" class="space-y-4 text-xs">
            <input type="hidden" id="del-product-id">
            <div>
                <label class="block font-bold text-slate-700 mb-1">Sản phẩm cần xóa</label>
                <input type="text" id="del-product-title" readonly class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50 font-bold text-slate-700">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Họ tên người yêu cầu *</label>
                    <input type="text" id="del-name" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Số điện thoại *</label>
                    <input type="tel" id="del-phone" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Email liên hệ</label>
                <input type="email" id="del-email" class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Thông tin chứng minh là người sản xuất *</label>
                <textarea id="del-proof" rows="3" required placeholder="Ví dụ: Ảnh minh chứng lí do xóa, giấy chứng nhận OCOP hết hạn hoặc giấy tờ đối chiếu chính chủ..." class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Ảnh giấy tờ minh chứng <span class="font-normal text-slate-400">(tối đa 5 ảnh, mỗi ảnh ≤ 3MB)</span></label>
<input type="file" id="del-proof-image" accept="image/jpeg,image/png,image/webp" multiple onchange="previewDelImages()"
    class="w-full px-4 py-3 rounded-2xl border border-dashed border-emerald-300 bg-emerald-50/40">
<div id="del-image-preview" class="flex flex-wrap gap-2 mt-2"></div>
            </div>
            <div>
                <label class="block font-bold text-slate-700 mb-1">Lý do xóa bài *</label>
                <textarea id="del-reason" rows="3" required placeholder="Ví dụ: Ngừng sản xuất, đăng nhầm thông tin, sản phẩm không còn đạt chuẩn..." class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none"></textarea>
            </div>
            <p class="text-[11px] text-slate-500"><i class="fa-solid fa-circle-info text-emerald-600 mr-1"></i>Quản trị viên sẽ đối chiếu thông tin trước khi xóa. Bài đăng chỉ bị xóa sau khi Admin chấp thuận.</p>
            <div class="pt-1 flex justify-end space-x-3">
                <button type="button" onclick="closeDeleteRequestModal()" class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold">Hủy</button>
                <button type="submit" class="px-6 py-3 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-bold">Gửi yêu cầu xóa</button>
            </div>
        </form>
    </div>
</div>
    <!-- DELETE REQUEST REJECT MODAL (ADMIN) -->
    <div id="modal-del-reject" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative border border-slate-100">
            <button onclick="closeDeleteRejectModal()" class="absolute right-5 top-5 text-slate-400 hover:text-slate-600 text-lg"><i class="fa-solid fa-xmark"></i></button>
            <h3 class="text-xl font-black text-slate-900 mb-1">Từ chối yêu cầu xóa bài</h3>
            <p class="text-xs text-slate-500 mb-4">Lý do sẽ hiển thị cho nhà sản xuất trong bảng sản phẩm của họ.</p>
            <input type="hidden" id="del-reject-id">
            <label class="block text-xs font-bold text-slate-700 mb-2">Chọn nhanh lý do</label>
            <div class="flex flex-wrap gap-2 mb-3 text-[11px] font-bold">
                <button type="button" onclick="addDelRejectReason('Thông tin chứng minh chưa đủ để xác minh bạn là chủ sản phẩm.')" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-emerald-50 text-slate-600">Thiếu minh chứng</button>
                <button type="button" onclick="addDelRejectReason('Giấy tờ minh chứng không rõ ràng hoặc không khớp với chủ thể của sản phẩm.')" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-emerald-50 text-slate-600">Giấy tờ không khớp</button>
                <button type="button" onclick="addDelRejectReason('Lý do xóa bài chưa rõ ràng hoặc chưa thuyết phục.')" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-emerald-50 text-slate-600">Lý do xóa chưa rõ</button>
                <button type="button" onclick="addDelRejectReason('Sản phẩm đang trong quá trình thẩm định/quảng bá, chưa thể xóa lúc này.')" class="px-3 py-1.5 rounded-full bg-slate-100 hover:bg-emerald-50 text-slate-600">Chưa thể xóa</button>
            </div>
            <textarea id="del-reject-reason" rows="4" placeholder="Nhập lý do từ chối yêu cầu xóa bài..." class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-xs focus:ring-2 focus:ring-rose-400 focus:outline-none"></textarea>
            <div class="pt-4 flex justify-end space-x-3 text-xs">
                <button type="button" onclick="closeDeleteRejectModal()" class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold">Hủy</button>
                <button type="button" onclick="submitDeleteReject()" class="px-6 py-3 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-bold">Xác nhận từ chối</button>
            </div>
        </div>
    </div>
    <!-- LIGHTBOX ZOOM MODAL -->
    <div id="modal-zoom-image" class="fixed inset-0 bg-black/90 backdrop-blur-md z-50 hidden flex items-center justify-center p-4" onclick="closeZoomModal()">
        <button onclick="closeZoomModal()" class="absolute top-5 right-5 text-white/80 hover:text-white text-3xl font-bold z-10 p-2 transition">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <button id="zoom-btn-prev" onclick="event.stopPropagation(); changeZoomImage(-1)" class="absolute left-4 sm:left-8 top-1/2 -translate-y-1/2 text-white/70 hover:text-white text-3xl sm:text-4xl p-3 bg-black/40 hover:bg-black/70 rounded-full transition z-10 focus:outline-none">
            <i class="fa-solid fa-chevron-left"></i>
        </button>

        <img id="zoomed-image-src" src="" alt="Zoomed Product" class="max-w-full max-h-[90vh] object-contain rounded-2xl shadow-2xl transition-transform duration-300 transform scale-95" onclick="event.stopPropagation()">

        <button id="zoom-btn-next" onclick="event.stopPropagation(); changeZoomImage(1)" class="absolute right-4 sm:right-8 top-1/2 -translate-y-1/2 text-white/70 hover:text-white text-3xl sm:text-4xl p-3 bg-black/40 hover:bg-black/70 rounded-full transition z-10 focus:outline-none">
            <i class="fa-solid fa-chevron-right"></i>
        </button>
    </div>

    <!-- NOTIFICATION TOAST -->
    <div id="toast" class="fixed bottom-5 right-5 z-50 hidden transition-all duration-300 transform translate-y-10 opacity-0">
        <div id="toast-body" class="px-5 py-3.5 rounded-2xl bg-slate-900 text-white text-xs font-bold shadow-2xl flex items-center space-x-3">
            <i id="toast-icon" class="fa-solid fa-circle-check text-emerald-400 text-base"></i>
            <span id="toast-msg">Thông báo...</span>
        </div>
    </div>

    <!-- APPLICATION JAVASCRIPT LOGIC -->
    <script>
        const defaultOcopData = [
            // VĨNH LONG (15)
            { id: 1, title: "Bưởi năm roi Mỹ Hòa", province: "Vĩnh Long", rank: "4 sao", producer: "HTX Bưởi năm roi Mỹ Hòa", location: "TX. Bình Minh, Tỉnh Vĩnh Long", img: ["buoi1.jpg", "buoi2.jpg"], desc: "Bưởi năm roi Mỹ Hòa nổi tiếng với tép bưởi mọng nước, vị ngọt thanh không hạt." },
            { id: 2, title: "Tàu hủ ky Mỹ Hòa", province: "Vĩnh Long", rank: "4 sao", producer: "Làng nghề / HTX Tàu hủ ky Mỹ Hòa", location: "TX. Bình Minh, Tỉnh Vĩnh Long", img: ["tauhu.jpg", "tauhu2.png"], desc: "Sản phẩm tàu hủ ky truyền thống giòn ngon, béo ngậy từ đậu nành nguyên chất." },
            { id: 3, title: "Khoai lang tím Bình Tân", province: "Vĩnh Long", rank: "4 sao", producer: "HTX Nông nghiệp Tân Lược", location: "Huyện Bình Tân, Tỉnh Vĩnh Long", img: ["khoai1.jpeg", "khoai2.jpg", "khoai3.jpg"], desc: "Khoai lang tím chất lượng cao xuất khẩu, dẻo ngọt bùi tự nhiên." },
            { id: 4, title: "Cam sành Phương Thúy", province: "Vĩnh Long", rank: "4 sao", producer: "Trang trại Cam sành Phương Thúy", location: "Huyện Tam Bình, Tỉnh Vĩnh Long", img: ["cam1.jpg", "cam2.jpg"], desc: "Cam sành Tam Bình vỏ mỏng mọng nước, đậm đà vị ngọt phù hợp vắt nước." },
            { id: 5, title: "Cá thát lát rút xương Cỏ May", province: "Vĩnh Long", rank: "4 sao", producer: "HTX Thủy sản Cỏ May", location: "Huyện Long Hồ, Tỉnh Vĩnh Long", img: ["ca2.jpg"], desc: "Chế biến từ cá thát lát tươi tẩm ướp đậm đà, thịt dai ngon tự nhiên." },
            { id: 6, title: "Bánh tráng nem Cù lao Mây", province: "Vĩnh Long", rank: "4 sao", producer: "Làng nghề Bánh tráng Cù lao Mây", location: "Huyện Trà Ôn, Tỉnh Vĩnh Long", img: ["bt2.webp","bt1.jpg"], desc: "Bánh tráng nem dẻo mịn, không rách khi cuốn, mang hương vị đặc trưng Cù Lao Mây." },
            { id: 7, title: "Bánh phồng tôm Sơn Hà", province: "Vĩnh Long", rank: "4 sao", producer: "Cơ sở Thực phẩm Sơn Hà", location: "Huyện Tam Bình, Tỉnh Vĩnh Long", img: ["PT1.jpg","PT2.jpg"], desc: "Bánh phồng tôm đậm đà vị tôm tự nhiên, chiên giòn xốp." },
            { id: 8, title: "Gạch gốm đỏ mỹ nghệ Mang Thít", province: "Vĩnh Long", rank: "4 sao", producer: "Doanh nghiệp Gốm đỏ Mang Thít", location: "Huyện Mang Thít, Tỉnh Vĩnh Long", img: ["gom1.jpg"], desc: "Sản phẩm gốm đỏ độc đáo từ vương quốc lò gốm Mang Thít." },
            { id: 9, title: "Sản phẩm đan đát mây tre Hòa Tịnh", province: "Vĩnh Long", rank: "4 sao", producer: "HTX Đan đát Hòa Tịnh", location: "Huyện Mang Thít, Tỉnh Vĩnh Long", img: ["mm1.jpg","mm2.jpg"], desc: "Thủ công mỹ nghệ mây tre đan xóm làng nghệ truyền thống thủ công tinh xảo." },
            { id: 10, title: "Mật ong hoa nhãn An Bình", province: "Vĩnh Long", rank: "4 sao", producer: "HTX Nuôi ong Cù lao An Bình", location: "Huyện Long Hồ, Tỉnh Vĩnh Long", img: ["ong1.webp","ong2.webp"], desc: "Mật ong nguyên chất từ vương quốc vườn nhãn Cù Lao An Bình." },
            { id: 11, title: "Bánh phồng khoai lang Bình Tân", province: "Vĩnh Long", rank: "3 sao", producer: "Cơ sở Bánh phồng Thành Công", location: "Huyện Bình Tân, Tỉnh Vĩnh Long", img: ["khoailang.jpg"], desc: "Bánh phồng khoai lang chiên phồng béo ngậy ngọt dịu." },
            { id: 12, title: "Nhãn xuồng cơm vàng Hòa Ninh", province: "Vĩnh Long", rank: "3 sao", producer: "HTX Nhãn Hòa Ninh", location: "Huyện Long Hồ, Tỉnh Vĩnh Long", img: ["nhan.webp","nhan1.jpg"], desc: "Nhãn xuồng cơm vàng dày giòn, hương thơm ngào ngạt." },
            { id: 13, title: "Sầu riêng Ri6 Thanh Đức", province: "Vĩnh Long", rank: "3 sao", producer: "Tổ hợp tác Sầu riêng Thanh Đức", location: "Huyện Long Hồ, Tỉnh Vĩnh Long", img: ["ri6.webp","ri61.jpeg"], desc: "Sầu riêng Ri6 cơm vàng hạt lép, béo béo thơm nức." },
            { id: 14, title: "Nem chua Con Sáu Xệ", province: "Vĩnh Long", rank: "3 sao", producer: "Lò nem Con Sáu Xệ", location: "TP. Vĩnh Long, Tỉnh Vĩnh Long", img: ["nem.jpg","nem1.jpg"], desc: "Nem chua gia truyền Vĩnh Long vị chua chua cay cay hài hòa." },
            { id: 15, title: "Dưa Lưới", province: "Vĩnh Long", rank: "4 sao", producer: "Công ty CP Nông nghiệp ", location: "Huyện Long Hồ, Tỉnh Vĩnh Long", img: ["dưa1.webp"], desc: "Sản phẩm dưa lưới của Công ty CP Nông nghiệp 620 chứng nhận OCOP 4 sao." },

            // TRÀ VINH (15)
            { id: 16, title: "Mật hoa dừa Organic Sokfarm", province: "Trà Vinh", rank: "5 sao", producer: "Công ty TNHH Trà Vinh Farm (Sokfarm)", location: "Huyện Tiểu Cần, Tỉnh Trà Vinh", img: ["mathoadua1.jpg", "mathoadua2.jpg", "mathoadua3.jpg"], desc: "Sản phẩm 5 sao Quốc gia chế biến từ mật hoa dừa tự nhiên." },
            { id: 17, title: "Đường hoa dừa Organic Sokfarm", province: "Trà Vinh", rank: "5 sao", producer: "Công ty TNHH Trà Vinh Farm (Sokfarm)", location: "Huyện Tiểu Cần, Tỉnh Trà Vinh", img: ["duonghoadua1.png", "duonghoadua2.jpg", "duonghoadua3.png"], desc: "Đường hoa dừa tự nhiên chỉ số đường huyết thấp tốt cho sức khỏe." },
            { id: 18, title: "Giấm mật hoa dừa Organic Sokfarm", province: "Trà Vinh", rank: "5 sao", producer: "Công ty TNHH Trà Vinh Farm (Sokfarm)", location: "Huyện Tiểu Cần, Tỉnh Trà Vinh", img: ["giammathoadua1.jpg", "giammathoadua2.jpg", "giammathoadua3.jpg"], desc: "Giấm hoa dừa ủ lên men tự nhiên giàu lợi khuẩn." },
            { id: 19, title: "Mật hoa dừa lên men Sokfarm", province: "Trà Vinh", rank: "5 sao", producer: "Công ty TNHH Trà Vinh Farm (Sokfarm)", location: "Huyện Tiểu Cần, Tỉnh Trà Vinh", img: ["mathoadualenmen1.jpg", "mathoadualenmen2.jpg", "mathoadualenmen3.jpeg"], desc: "Thức uống lên men nhẹ thanh mát từ hoa dừa tươi." },
            { id: 20, title: "Hạt ca cao nguyên chất Mekong", province: "Trà Vinh", rank: "5 sao", producer: "Công ty TNHH Ca cao Mekong", location: "Huyện Châu Thành, Tỉnh Trà Vinh", img: ["hatcc1.jpg", "hatcc2.jpg", "hatcc3.jpg"], desc: "Hạt ca cao Trà Vinh chất lượng chuẩn 5 sao quốc tế." },
            { id: 21, title: "Bột ca cao nguyên chất Mekong", province: "Trà Vinh", rank: "5 sao", producer: "Công ty TNHH Ca cao Mekong", location: "Huyện Châu Thành, Tỉnh Trà Vinh", img: ["cacao2.jpg", "cacao3.jpg"], desc: "Bột ca cao nguyên chất thơm lừng giàu dinh dưỡng." },
            { id: 22, title: "Chả hoa Năm Thụy", province: "Trà Vinh", rank: "4 sao", producer: "Cơ sở Chế biến Thực phẩm Năm Thụy", location: "TP. Trà Vinh, Tỉnh Trà Vinh", img: ["cha3.jpg", "cha1.webp", "cha2.jpg"], desc: "Chả hoa độc đáo hình bông hoa rực rỡ béo thơm ngon miệng." },
            { id: 23, title: "Tôm khô Vinh Kim", province: "Trà Vinh", rank: "4 sao", producer: "Làng nghề / HTX Tôm khô Vinh Kim", location: "Huyện Cầu Ngang, Tỉnh Trà Vinh", img: ["tomkho1.jpg", "tomkho2.jpg", "tomkho3.jpg"], desc: "Tôm khô đặc sản Vinh Kim ngọt đậm đà danh tiếng." },
            { id: 24, title: "Bánh tét Trà Cuôn", province: "Trà Vinh", rank: "4 sao", producer: "Cơ sở Bánh tét Trà Cuôn Hai Lý", location: "Huyện Cầu Ngang, Tỉnh Trà Vinh", img: ["banhtet1.jpg", "banhtet2.jpg", "banhtet3.jpg"], desc: "Bánh tét Trà Cuôn trứ danh với nếp dẻo nhân trứng muối thịt mỡ." },
            { id: 25, title: "Dừa sáp Cầu Kè", province: "Trà Vinh", rank: "4 sao", producer: "HTX Dừa sáp Hòa Tân", location: "Huyện Cầu Kè, Tỉnh Trà Vinh", img: ["duasap1.jpg", "duasap2.jpg", "duasap3.jpg"], desc: "Dừa sáp Cầu Kè cơm dừa đặc quánh dẻo thơm ngậy." },
            { id: 26, title: "Nước Mắm Rươi - Long Vinh", province: "Trà Vinh", rank: "3 sao", producer: "Doanh nghiệp TN Nước mắm Rươi", location: "Khóm Bến Chuối, Phường Duyên Hải, Tỉnh Trà Vinh", img: ["mam4.jpg"], spec: "Chai 500ml", desc: "Nước Mắm Rươi Long Vinh là sản phẩm mắm truyền thống được chế biến từ rươi biển kết hợp với muối biển, tạo nên hương vị đặc trưng của vùng ven biển Duyên Hải." },
            { id: 27, title: "Gạo hạt ngọc rồng", province: "Trà Vinh", rank: "3 sao", producer: "HTX Nông nghiệp Long Hiệp", location: "Huyện Trà Cú, Tỉnh Trà Vinh", img: ["gao1.jpg", "gao2.jpg", "gao3.jpg"], desc: "Gạo đặc sản hạt ngọc rồng dẻo thơm hạt cơm dẻo." },
            { id: 28, title: "Nước Màu Dừa - Cô Vui", province: "Trà Vinh", rank: "3 sao", producer: "Duyên Hải", location: "Thị xã Duyên Hải, Tỉnh Trà Vinh", img: ["nuocmau.jpg"], desc: "Nước Màu Dừa - Cô Vui là sản phẩm chế biến từ nước dừa, được cô đặc để tạo thành loại gia vị có màu nâu cánh gián và hương vị đặc trưng." },
            { id: 29, title: "Mắm Sá Rinh", province: "Trà Vinh", rank: "3 sao", producer: "Doanh Nghiệp Tư Nhân Phong Vinh", location: "Duyên Hải, Tỉnh Trà Vinh", img: ["sarinh.jpg"], desc: "Mắm Sà Rinh Long Vinh là sản phẩm mắm truyền thống được chế biến từ cá biển kết hợp với muối và thính gạo rang." },
            { id: 30, title: "Đồ mỹ nghệ xơ dừa Trà Vinh", province: "Trà Vinh", rank: "3 sao", producer: "Cơ sở Thủ công Mỹ nghệ Dừa", location: "Huyện Càng Long, Tỉnh Trà Vinh", img: ["mynghe.jpg", "mynghe2.jpg", "mynghe3.jpg"], desc: "Sản phẩm mỹ nghệ xơ dừa thân thiện với môi trường." },

            // BẾN TRE (15)
            { id: 31, title: "Kẹo dừa Bến Tre (Dòng xuất khẩu)", province: "Bến Tre", rank: "5 sao", producer: "Công ty TNHH Kẹo dừa Bến Tre", location: "TP. Bến Tre, Tỉnh Bến Tre", img: "keo1.jpg", desc: "Kẹo dừa Bến Tre 5 sao Quốc gia béo ngậy ngọt dịu thơm lừng." },
            { id: 32, title: "Dầu dừa nguyên chất Tinh Dầu Bến Tre", province: "Bến Tre", rank: "5 sao", producer: "Công ty CP Chế biến Dừa Bến Tre", location: "Huyện Châu Thành, Tỉnh Bến Tre", img: "dau.jpg", desc: "Dầu dừa tinh khiết 100% ép lạnh giữ nguyên dinh dưỡng." },
            { id: 33, title: "Thạch dừa Minh Tâm", province: "Bến Tre", rank: "4 sao", producer: "Cơ sở Chế biến Minh Tâm", location: "Huyện Giồng Trôm, Tỉnh Bến Tre", img: "thachdua.jpg", desc: "Thạch dừa giòn ngon mát lạnh thanh nhiệt mùa hè." },
            { id: 34, title: "Bánh tráng Mỹ Lồng", province: "Bến Tre", rank: "4 sao", producer: "Làng nghề Bánh tráng Mỹ Lồng", location: "Huyện Giồng Trôm, Tỉnh Bến Tre", img: "trang.webp", desc: "Bánh tráng dừa Mỹ Lồng nướng lên béo ngậy giòn rụm." },
            { id: 35, title: "Bánh phồng Sơn Đốc", province: "Bến Tre", rank: "4 sao", producer: "Làng nghề Bánh phồng Sơn Đốc", location: "Huyện Giồng Trôm, Tỉnh Bến Tre", img: "banhphong.jpg", desc: "Bánh phồng nếp Sơn Đốc nướng giòn xốp thơm lừng." },
            { id: 36, title: "Rượu dừa Ba Tri", province: "Bến Tre", rank: "4 sao", producer: "Doanh nghiệp Chế biến Rượu dừa", location: "Huyện Ba Tri, Tỉnh Bến Tre", img: "rdua.jpg", desc: "Rượu dừa ủ trong trái dừa xiêm tự nhiên thơm dịu." },
            { id: 37, title: "Bưởi da xanh Hương Mỹ", province: "Bến Tre", rank: "4 sao", producer: "HTX Bưởi da xanh Hương Mỹ", location: "Huyện Mỏ Cày Nam, Tỉnh Bến Tre", img: "daxanh.jpg", desc: "Bưởi da xanh tép hồng ngọt đậm mọng nước." },
            { id: 38, title: "Chôm chôm Chợ Lách", province: "Bến Tre", rank: "4 sao", producer: "HTX Cây giống & Trái cây Chợ Lách", location: "Huyện Chợ Lách, Tỉnh Bến Tre", img: "chom.webp", desc: "Chôm chôm nhãn Chợ Lách giòn ngọt tróc hạt." },
            { id: 39, title: "Tôm khô Bến Tre", province: "Bến Tre", rank: "4 sao", producer: "HTX Thủy sản Bình Đại", location: "Huyện Bình Đại, Tỉnh Bến Tre", img: "kho.jpg", desc: "Tôm khô biển Bình Đại màu sắc tự nhiên vị ngọt ngào." },
            { id: 40, title: "Nước màu dừa nguyên chất", province: "Bến Tre", rank: "4 sao", producer: "Cơ sở Chế biến Dừa Mỏ Cày", location: "Huyện Mỏ Cày Bắc, Tỉnh Bến Tre", img: "maudua.jpg", desc: "Nước màu dừa nấu 100% từ nước dừa tươi kho cá thịt tuyệt hảo." },
            { id: 41, title: "Sản phẩm thủ công gáo dừa", province: "Bến Tre", rank: "3 sao", producer: "Cơ sở Mỹ nghệ Gáo dừa Bến Tre", location: "Huyện Châu Thành, Tỉnh Bến Tre", img: "gaodua.webp", desc: "Đồ dùng bát chén thìa từ gáo dừa thân thiện môi trường." },
            { id: 42, title: "Mứt dừa non Bến Tre", province: "Bến Tre", rank: "3 sao", producer: "Cơ sở Mứt dừa Tư Luông", location: "TP. Bến Tre, Tỉnh Bến Tre", img: ["mutdua1.jpg","mutdua2.jpg"], desc: "Mứt dừa non dẻo mềm béo bùi hương vị ngày Tết." },
            { id: 43, title: "Sầu riêng Chợ Lách", province: "Bến Tre", rank: "3 sao", producer: "HTX Sầu riêng Chợ Lách", location: "Huyện Chợ Lách, Tỉnh Bến Tre", img: "rieng.jpg", desc: "Sầu riêng Chợ Lách hạt lép cơm vàng thơm lừng." },
            { id: 44, title: "Cua biển Thạnh Phú", province: "Bến Tre", rank: "3 sao", producer: "THT Nuôi cua biển sinh thái", location: "Huyện Thạnh Phú, Tỉnh Bến Tre", img: "cua.jpg", desc: "Cua biển nuôi sinh thái thịt chắc nịch gạch nhiều." },
            { id: 45, title: "Dừa sấy vị gừng", province: "Bến Tre", rank: "4 sao", producer: "Cơ sở Chế biến Dừa Bến Tre", location: "Huyện Mỏ Cày Nam, Tỉnh Bến Tre", img: "dua1.jpg", desc: "Dừa sấy vị gừng giòn thơm, vị ngọt bùi của dừa hòa quyện cùng vị cay ấm của gừng, chứng nhận OCOP 4 sao." }
        ];

        let ocopDatabase = [];
        let activeProvinceFilter = 'ALL';
        let currentUser = null;
        let selectedLoginRole = 'producer';
        
        let currentZoomImages = [];
        let currentZoomIndex = 0;

        window.onload = async function() {
            await loadDatabase();
            renderProductGrid();
            updateAdminStats();
            checkSession();
            renderMarqueeTicker();
        };

         async function loadDatabase() {
            try {
                const res = await fetch('api.php?action=list');
                const json = await res.json();
                if (json.status === 'success') {
                    // Nếu bảng products trong MySQL đang trống thì tự động nạp dữ liệu mẫu defaultOcopData vào DB
                    if (json.data.length === 0 && typeof defaultOcopData !== 'undefined' && defaultOcopData.length > 0) {
                        const seedItems = defaultOcopData.map(item => ({ ...item, status: 'APPROVED' }));
                        await fetch('api.php?action=seed', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ items: seedItems })
                        });
                        return loadDatabase();
                    }
                    ocopDatabase = json.data;
                }
            } catch (err) {
                console.error('Lỗi tải dữ liệu từ MySQL:', err);
            }
        }


        function saveDatabase() {
            localStorage.setItem('ocop_db_v2', JSON.stringify(ocopDatabase));
        }

        function resetToDefaultData() {
            if(confirm("Khôi phục toàn bộ sản phẩm gốc ban đầu?")) {
                ocopDatabase = defaultOcopData.map(item => ({ ...item, status: 'APPROVED' }));
                saveDatabase();
                renderProductGrid();
                renderProducerTable();
                renderAdminTable();
                updateAdminStats();
                renderMarqueeTicker();
                showToast("Đã khôi phục dữ liệu sản phẩm thành công!");
            }
        }

         /*HÀM THANH CHỮ CHẠY VÒNG LẶP*/
        function renderMarqueeTicker() {
            const marqueeContainer = document.getElementById('marquee-content');
            if (!marqueeContainer || !ocopDatabase.length) return;

            const items = ocopDatabase.filter(i => i.status === 'APPROVED' || !i.status);

            const generateItemsHtml = (list) => list.map(item => {
                const starCount = item.rank === '5 sao' ? 5 : (item.rank === '4 sao' ? 4 : 3);
                const starsHtml = Array(starCount).fill('<i class="fa-solid fa-star text-[9px]"></i>').join('');
                
                return `
                    <div class="flex items-center space-x-2 flex-shrink-0 cursor-pointer hover:opacity-80 transition" onclick="openDetailModal(${item.id})">
                        <span class="bg-[#064e3b] text-white px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider">OCOP</span>
                        <span class="bg-amber-400/80 text-amber-950 px-1.5 py-0.5 rounded text-[10px] flex items-center space-x-0.5">
                            ${starsHtml}
                        </span>
                        <span class="font-extrabold text-slate-900 tracking-tight">${item.title}</span>
                        <i class="fa-solid fa-sparkles text-amber-600 text-xs ml-3"></i>
                    </div>
                `;
            }).join('');

            const htmlContent = generateItemsHtml(items);
            marqueeContainer.innerHTML = htmlContent + htmlContent;
        }

        function switchTab(viewId) {
            document.getElementById('view-public').classList.add('hidden');
            document.getElementById('view-producer').classList.add('hidden');
            document.getElementById('view-admin').classList.add('hidden');

            ['public', 'producer', 'admin'].forEach(tab => {
                const navBtn = document.getElementById(`nav-${tab}`);
                const mNavBtn = document.getElementById(`m-nav-${tab}`);
                if (navBtn) navBtn.className = "px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50/60 transition-all";
                if (mNavBtn) mNavBtn.className = "flex flex-col items-center text-slate-400";
            });

            document.getElementById(`view-${viewId}`).classList.remove('hidden');
            
            const activeNav = document.getElementById(`nav-${viewId}`);
            if (activeNav) activeNav.className = "px-4 py-2.5 rounded-xl text-xs font-bold transition-all text-emerald-700 bg-emerald-50";
            
            const activeMNav = document.getElementById(`m-nav-${viewId}`);
            if (activeMNav) activeMNav.className = "flex flex-col items-center text-emerald-600";

            if (viewId === 'producer') renderProducerTable();
            if (viewId === 'admin') {
                renderAdminTable();
                updateAdminStats();
            }
        }

        function handleProtectedNavigation(targetRole) {
            if (!currentUser) {
                setLoginRole(targetRole);
                openLoginModal();
                showToast("Vui lòng đăng nhập để truy cập trang này!", "info");
                return;
            }

            if (targetRole === 'admin' && currentUser.role !== 'admin') {
                showToast("Chỉ tài khoản Quản trị (Admin) mới có quyền truy cập!", "error");
                return;
            }

            switchTab(targetRole);
        }

        function renderProductGrid() {
            const grid = document.getElementById('product-grid');
            const empty = document.getElementById('empty-state');
            const searchVal = document.getElementById('search-input').value.toLowerCase().trim();
            const starVal = document.getElementById('filter-stars').value;

            let items = ocopDatabase.filter(i => i.status === 'APPROVED' || !i.status);

            if (activeProvinceFilter !== 'ALL') {
                items = items.filter(i => i.province === activeProvinceFilter);
            }

            if (starVal !== 'ALL') {
                items = items.filter(i => i.rank === starVal);
            }

            if (searchVal) {
                items = items.filter(i => 
                    i.title.toLowerCase().includes(searchVal) ||
                    i.producer.toLowerCase().includes(searchVal) ||
                    i.location.toLowerCase().includes(searchVal)
                );
            }

            document.getElementById('product-count').innerText = items.length;

            if (items.length === 0) {
                grid.innerHTML = '';
                empty.classList.remove('hidden');
                return;
            }

            empty.classList.add('hidden');

            grid.innerHTML = items.map(item => {
                const mainImg = Array.isArray(item.img) ? item.img[0] : item.img;
                const imgList = Array.isArray(item.img) ? item.img : [item.img];

                return `
                    <div class="bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-sm card-hover flex flex-col justify-between">
                        <div>
                            <div class="relative h-72 overflow-hidden bg-slate-100">
                                <img id="main-img-${item.id}" src="${mainImg}" alt="${item.title}" onclick="openDetailModal(${item.id})" class="w-full h-full object-cover transition duration-500 hover:scale-105 cursor-pointer" onerror="this.src='https://placehold.co/600x400/10b981/ffffff?text=OCOP+VN'">
                                <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-black text-emerald-800 uppercase shadow-sm">
                                    <i class="fa-solid fa-location-dot mr-1 text-emerald-600"></i>${item.province}
                                </span>
                                <span class="absolute top-3 right-3 bg-amber-500 text-white px-2.5 py-1 rounded-full text-[10px] font-black shadow-md">
                                    ${item.rank}
                                </span>
                            </div>

                            ${imgList.length > 1 ? `
                                <div class="flex space-x-1.5 p-2 bg-slate-50 border-b border-slate-100">
                                    ${imgList.map((imgUrl) => `
                                        <img src="${imgUrl}" 
                                             onclick="document.getElementById('main-img-${item.id}').src='${imgUrl}'" 
                                             class="w-10 h-8 object-cover rounded-md cursor-pointer border border-slate-200 hover:border-emerald-500 transition" 
                                             onerror="this.src='https://placehold.co/100x100?text=OCOP'">
                                    `).join('')}
                                </div>
                            ` : ''}

                            <div class="p-5">
                                <h3 class="font-bold text-slate-800 text-sm mb-1.5 line-clamp-1 cursor-pointer hover:text-emerald-600 transition" onclick="openDetailModal(${item.id})">${item.title}</h3>
                                <p class="text-[11px] text-slate-500 mb-2 flex items-center">
                                    <i class="fa-solid fa-building-ngo mr-1.5 text-slate-400"></i>${item.producer}
                                </p>
                                <p class="text-[11px] text-slate-400 flex items-center mb-3">
                                    <i class="fa-solid fa-map-pin mr-1.5 text-slate-400"></i>${item.location}
                                </p>
                                <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">${item.desc}</p>
                            </div>
                        </div>
                        <div class="p-5 pt-0 grid grid-cols-2 gap-2.5">
                            <button onclick="openContactModal(${item.id})" class="py-2.5 rounded-2xl bg-[#319b6a] hover:bg-[#288359] text-white font-bold text-xs transition shadow-sm flex items-center justify-center space-x-1.5">
                                <i class="fa-solid fa-phone-volume text-amber-300"></i>
                                <span>Gọi Ngay</span>
                            </button>
                            <button onclick="openDetailModal(${item.id})" class="py-2.5 rounded-2xl bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 font-bold text-xs transition border border-slate-200 flex items-center justify-center space-x-1.5">
                                <i class="fa-regular fa-eye"></i>
                                <span>Chi Tiết</span>
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function setProvinceFilter(province) {
            activeProvinceFilter = province;
            ['ALL', 'Vĩnh Long', 'Trà Vinh', 'Bến Tre'].forEach(p => {
                const btn = document.getElementById(`tab-prov-${p}`);
                if (btn) {
                    btn.className = (p === province)
                        ? "px-5 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition bg-emerald-600 text-white shadow-sm"
                        : "px-5 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition bg-slate-100 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700";
                }
            });
            applyFilters();
        }

        function applyFilters() {
            renderProductGrid();
        }

        function resetFilters() {
            document.getElementById('search-input').value = '';
            document.getElementById('filter-stars').value = 'ALL';
            setProvinceFilter('ALL');
        }

        function renderProducerTable() {
            const tbody = document.getElementById('producer-items-table');
            tbody.innerHTML = ocopDatabase.map(item => {
                let badgeClass = "bg-amber-100 text-amber-800";
                let statusText = "Chờ duyệt";
                if (item.status === 'APPROVED' || !item.status) {
                    badgeClass = "bg-emerald-100 text-emerald-800";
                    statusText = "Đã duyệt";
                } else if (item.status === 'REJECTED') {
                    badgeClass = "bg-rose-100 text-rose-800";
                    statusText = "Bị từ chối";
                }

                return `
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="py-4 px-6 font-bold text-slate-800">${item.title}</td>
                        <td class="py-4 px-6 text-slate-600">${item.producer}</td>
                        <td class="py-4 px-6 text-slate-500">${item.location} (${item.province})</td>
                        <td class="py-4 px-6 font-bold text-amber-600">${item.rank}</td>
                        <td class="py-4 px-6">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase ${badgeClass}">
                                ${statusText}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right">
                            <button onclick="openDetailModal(${item.id})" class="text-slate-400 hover:text-emerald-600 font-bold text-xs">
                                Xem
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function renderAdminTable() {
            const tbody = document.getElementById('admin-pending-table');
            const pendingList = ocopDatabase.filter(i => i.status === 'PENDING');

            if (pendingList.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center py-8 text-slate-400">Hiện không có hồ sơ nào chờ thẩm định.</td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = pendingList.map(item => `
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-4 px-6 font-bold text-slate-800">${item.title}</td>
                    <td class="py-4 px-6 text-slate-600">${item.producer}</td>
                    <td class="py-4 px-6 text-slate-500">${item.province}</td>
                    <td class="py-4 px-6 font-bold text-amber-600">${item.rank}</td>
                    <td class="py-4 px-6 text-center space-x-2">
                        <button onclick="approveProduct(${item.id})" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] shadow-sm transition">
                            <i class="fa-solid fa-check mr-1"></i>Duyệt
                        </button>
                        <button onclick="rejectProduct(${item.id})" class="px-3.5 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-[11px] shadow-sm transition">
                            <i class="fa-solid fa-xmark mr-1"></i>Từ Chối
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        function updateAdminStats() {
            const pending = ocopDatabase.filter(i => i.status === 'PENDING').length;
            const approved = ocopDatabase.filter(i => i.status === 'APPROVED' || !i.status).length;
            const rejected = ocopDatabase.filter(i => i.status === 'REJECTED').length;

            document.getElementById('stat-pending').innerText = pending;
            document.getElementById('stat-approved').innerText = approved;
            document.getElementById('stat-rejected').innerText = rejected;
            document.getElementById('stat-total').innerText = ocopDatabase.length;

            const badgePending = document.getElementById('badge-pending');
            if (pending > 0) {
                badgePending.innerText = pending;
                badgePending.classList.remove('hidden');
            } else {
                badgePending.classList.add('hidden');
            }
        }

        function approveProduct(id) {
            const item = ocopDatabase.find(i => i.id === id);
            if (item) {
                item.status = 'APPROVED';
                fetch('api.php?action=status', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id, status: 'APPROVED' })
                });
                renderAdminTable();
                updateAdminStats();
                renderProductGrid();
                renderMarqueeTicker();
                showToast(`Đã phê duyệt sản phẩm "${item.title}" công khai!`);
            }
        }

        function rejectProduct(id) {
            const item = ocopDatabase.find(i => i.id === id);
            if (item) {
                item.status = 'REJECTED';
                fetch('api.php?action=status', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id, status: 'REJECTED' })
                });
                renderAdminTable();
                updateAdminStats();
                renderProductGrid();
                renderMarqueeTicker();
                showToast(`Đã từ chối bài đăng "${item.title}".`, 'info');
            }
        }

        function openLoginModal() {
            document.getElementById('modal-login').classList.remove('hidden');
        }

        function closeLoginModal() {
            document.getElementById('modal-login').classList.add('hidden');
        }

        function setLoginRole(role) {
            selectedLoginRole = role;
            const btnProd = document.getElementById('role-tab-producer');
            const btnAdmin = document.getElementById('role-tab-admin');
            const hintText = document.getElementById('login-hint-text');

            if (role === 'producer') {
                btnProd.className = "py-2 rounded-xl text-xs font-bold transition bg-white text-emerald-700 shadow-sm";
                btnAdmin.className = "py-2 rounded-xl text-xs font-bold transition text-slate-600 hover:text-slate-900";
                hintText.innerHTML = 'Nhà sản xuất: <code class="font-bold">nsx</code> / Mật khẩu: <code class="font-bold">nsx123</code>';
                document.getElementById('login-username').value = 'nsx';
                document.getElementById('login-password').value = 'nsx123';
            } else {
                btnAdmin.className = "py-2 rounded-xl text-xs font-bold transition bg-white text-emerald-700 shadow-sm";
                btnProd.className = "py-2 rounded-xl text-xs font-bold transition text-slate-600 hover:text-slate-900";
                hintText.innerHTML = 'Quản trị viên: <code class="font-bold">admin</code> / Mật khẩu: <code class="font-bold">admin123</code>';
                document.getElementById('login-username').value = 'admin';
                document.getElementById('login-password').value = 'admin123';
            }
        }

        function handleLoginSubmit(e) {
            e.preventDefault();
            const u = document.getElementById('login-username').value.trim();
            const p = document.getElementById('login-password').value.trim();

            if (selectedLoginRole === 'admin') {
                if (u === 'admin' && p === 'admin123') {
                    currentUser = { username: 'Quản Trị Viên OCOP', role: 'admin' };
                    finishLogin('admin');
                } else {
                    showToast('Sai mật khẩu Admin! (Gợi ý: admin / admin123)', 'error');
                }
            } else {
                if (u === 'nsx' && p === 'nsx123') {
                    currentUser = { username: 'Cơ Sở Sản Xuất Miền Tây', role: 'producer' };
                    finishLogin('producer');
                } else {
                    showToast('Sai mật khẩu Nhà sản xuất! (Gợi ý: nsx / nsx123)', 'error');
                }
            }
        }

        function finishLogin(targetTab) {
            sessionStorage.setItem('ocop_user', JSON.stringify(currentUser));
            updateAuthUI();
            closeLoginModal();
            switchTab(targetTab);
            showToast(`Đăng nhập thành công với vai trò ${currentUser.role === 'admin' ? 'Quản Trị Viên' : 'Nhà Sản Xuất'}!`);
        }

        function checkSession() {
            const sess = sessionStorage.getItem('ocop_user');
            if (sess) {
                try {
                    currentUser = JSON.parse(sess);
                    updateAuthUI();
                } catch(e) {}
            }
        }

        function logout() {
            currentUser = null;
            sessionStorage.removeItem('ocop_user');
            updateAuthUI();
            switchTab('public');
            showToast('Đã đăng xuất tài khoản.');
        }

        function updateAuthUI() {
            const guestBox = document.getElementById('auth-guest-box');
            const userBox = document.getElementById('auth-user-box');

            if (currentUser) {
                guestBox.classList.add('hidden');
                userBox.classList.remove('hidden');
                document.getElementById('logged-user-name').innerText = currentUser.username;
                document.getElementById('logged-user-role').innerText = currentUser.role === 'admin' ? 'ADMIN' : 'CƠ SỞ SẢN XUẤT';
            } else {
                guestBox.classList.remove('hidden');
                userBox.classList.add('hidden');
            }
        }

        function openAddProductModal() {
            document.getElementById('modal-add-product').classList.remove('hidden');
        }

        function closeAddProductModal() {
            document.getElementById('modal-add-product').classList.add('hidden');
        }

        function handleAddProductSubmit(e) {
            e.preventDefault();
            const newItem = {
                id: Date.now(),
                title: document.getElementById('add-title').value.trim(),
                province: document.getElementById('add-province').value,
                rank: document.getElementById('add-rank').value,
                producer: document.getElementById('add-producer').value.trim(),
                location: document.getElementById('add-location').value.trim(),
                img: document.getElementById('add-image').value.trim() || 'https://images.unsplash.com/photo-1542838132-92c53300491e?w=600&auto=format&fit=crop',
                desc: document.getElementById('add-desc').value.trim() || 'Sản phẩm OCOP chất lượng cao được đăng ký bởi cơ sở địa phương.',
                status: 'PENDING'
            };
       fetch('api.php?action=add', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(newItem)
            })
            .then(res => res.json())
            .then(async resData => {
                if (resData.status === 'success') {
                    await loadDatabase();
                    closeAddProductModal();
                    renderProducerTable();
                    updateAdminStats();
                    showToast('Đã gửi hồ sơ thành công! Bài đăng đang chờ Admin duyệt.');
                } else {
                    alert('Lỗi lưu vào MySQL: ' + (resData.message || 'Không xác định'));
                }
            });
        }

        function openDetailModal(id) {
            const item = ocopDatabase.find(i => i.id === id);
            if (!item) return;

            const mainImg = Array.isArray(item.img) ? item.img[0] : item.img;
            const imgList = Array.isArray(item.img) ? item.img : [item.img];

            document.getElementById('detail-breadcrumb-name').innerText = item.title;
            document.getElementById('detail-title').innerText = item.title;

            const detailImg = document.getElementById('detail-img');
            detailImg.src = mainImg;
            detailImg.onerror = function() { this.src = 'https://placehold.co/600x400/10b981/ffffff?text=OCOP+VN'; };
            detailImg.onclick = function() { openZoomModal(imgList, 0); };

            const starBadgeText = document.getElementById('detail-stars-badge');
            const starIconsContainer = document.getElementById('detail-stars-icons');
            const starCount = item.rank === '5 sao' ? 5 : (item.rank === '4 sao' ? 4 : 3);
            
            starBadgeText.innerText = `OCOP ${starCount} Sao`;
            starIconsContainer.innerHTML = Array(starCount).fill('<i class="fa-solid fa-star"></i>').join('');

            // Cập nhật thẻ chứng nhận OCOP mới bên dưới ảnh
            const certBadgeStars = document.getElementById('detail-cert-badge-stars');
            if (certBadgeStars) certBadgeStars.innerText = `${starCount} Sao`;
            
            const certDesc = document.getElementById('detail-cert-desc');
            if (certDesc) certDesc.innerText = `Đã được thẩm định chất lượng & cấp chứng nhận OCOP ${starCount} sao tỉnh ${item.province}.`;

            document.getElementById('detail-location').innerText = item.location || `Tỉnh ${item.province}`;
            document.getElementById('detail-producer').innerText = item.producer;
            document.getElementById('detail-province').innerText = `Tỉnh ${item.province}`;

            document.getElementById('detail-price').innerText = item.price || 'Liên hệ';
            document.getElementById('detail-spec').innerText = item.spec || 'Quy cách đóng gói tiêu chuẩn';
            document.getElementById('detail-unit').innerText = item.spec ? item.spec.toUpperCase() : 'ĐẶC SẢN NÔNG NGHIỆP';

            document.getElementById('detail-desc').innerText = item.desc;
            const rawPhone = String(item.phone || '0974288781').replace(/\D/g, '');
const phoneText = rawPhone.length === 10 ? `${rawPhone.slice(0, 4)}.${rawPhone.slice(4, 7)}.${rawPhone.slice(7)}` : rawPhone;
document.getElementById('detail-phone-text').innerText = phoneText;
document.getElementById('detail-phone-link').href = `tel:${rawPhone}`;

            const galleryBox = document.getElementById('detail-gallery');
            if (imgList.length > 1) {
                galleryBox.innerHTML = imgList.map((imgUrl, idx) => `
                    <img src="${imgUrl}" 
                         onclick="document.getElementById('detail-img').src='${imgUrl}'; document.getElementById('detail-img').onclick = function() { openZoomModal(${JSON.stringify(imgList).replace(/"/g, '&quot;')}, ${idx}); };" 
                         class="w-14 h-12 object-cover rounded-lg cursor-pointer border border-slate-200 hover:border-emerald-500 transition shadow-sm"
                         onerror="this.src='https://placehold.co/100x100?text=OCOP'">
                `).join('');
                galleryBox.classList.remove('hidden');
            } else {
                galleryBox.classList.add('hidden');
            }
                        const rejBox = document.getElementById('detail-reject-box');
            if (rejBox) {
                if (item.status === 'REJECTED') {
                    document.getElementById('detail-reject-reason').innerText = item.reject_reason || 'Quản trị viên chưa ghi rõ lý do. Vui lòng liên hệ hotline 0974.288.781 để được hỗ trợ.';
                    rejBox.classList.remove('hidden');
                } else {
                    rejBox.classList.add('hidden');
                }
            }
            document.getElementById('modal-product-detail').classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('modal-product-detail').classList.add('hidden');
        }

        function openZoomModal(imgList, startIndex = 0) {
            const zoomModal = document.getElementById('modal-zoom-image');
            const zoomImg = document.getElementById('zoomed-image-src');
            
            if (typeof imgList === 'string') {
                currentZoomImages = [imgList];
                currentZoomIndex = 0;
            } else if (Array.isArray(imgList)) {
                currentZoomImages = imgList;
                currentZoomIndex = startIndex;
            }

            if (zoomModal && zoomImg) {
                updateZoomImageDisplay();
                zoomModal.classList.remove('hidden');
                setTimeout(() => {
                    zoomImg.classList.remove('scale-95');
                    zoomImg.classList.add('scale-100');
                }, 10);
            }
        }

        function changeZoomImage(direction) {
            if (currentZoomImages.length <= 1) return;
            currentZoomIndex = (currentZoomIndex + direction + currentZoomImages.length) % currentZoomImages.length;
            updateZoomImageDisplay();
        }

        function updateZoomImageDisplay() {
            const zoomImg = document.getElementById('zoomed-image-src');
            const btnPrev = document.getElementById('zoom-btn-prev');
            const btnNext = document.getElementById('zoom-btn-next');

            if (zoomImg && currentZoomImages.length > 0) {
                zoomImg.src = currentZoomImages[currentZoomIndex];
            }

            if (currentZoomImages.length <= 1) {
                if (btnPrev) btnPrev.classList.add('hidden');
                if (btnNext) btnNext.classList.add('hidden');
            } else {
                if (btnPrev) btnPrev.classList.remove('hidden');
                if (btnNext) btnNext.classList.remove('hidden');
            }
        }

        function closeZoomModal() {
            const zoomModal = document.getElementById('modal-zoom-image');
            const zoomImg = document.getElementById('zoomed-image-src');
            if (zoomModal && zoomImg) {
                zoomImg.classList.remove('scale-100');
                zoomImg.classList.add('scale-95');
                setTimeout(() => {
                    zoomModal.classList.add('hidden');
                }, 150);
            }
        }

        /* ---- Gọi Ngay: khung thông tin chủ thể (dữ liệu giả định nếu sản phẩm chưa có) ---- */
        const dummyReps = ["Hồ Tuấn Lộc", "Nguyễn Văn Hải", "Trần Thị Mai", "Lê Minh Khang", "Phạm Thị Hoa", "Võ Thanh Tùng", "Huỳnh Ngọc Lan", "Đặng Quốc Bảo"];

        function openContactModal(id) {
            const item = ocopDatabase.find(i => i.id == id);
            if (!item) return;

            const rawPhone = String(item.phone || '0974288781').replace(/\D/g, '');
            const phoneText = rawPhone.length === 10 ? `${rawPhone.slice(0, 4)}.${rawPhone.slice(4, 7)}.${rawPhone.slice(7)}` : rawPhone;
            const rep = item.representative || dummyReps[Math.abs(Number(id)) % dummyReps.length];
            const loc = item.location || `Tỉnh ${item.province}`;

            document.getElementById('contact-producer').innerText = item.producer;
            document.getElementById('contact-location').innerText = loc;
            document.getElementById('contact-phone-text').innerText = phoneText;
            document.getElementById('contact-phone-link').href = `tel:${rawPhone}`;
            document.getElementById('contact-zalo-link').href = `https://zalo.me/${rawPhone}`;
            document.getElementById('contact-rep').innerText = rep;
            document.getElementById('contact-unit').innerText = item.producer;
            document.getElementById('contact-unit-loc').innerText = loc;

            document.getElementById('modal-contact').classList.remove('hidden');
        }

        function closeContactModal() {
            document.getElementById('modal-contact').classList.add('hidden');
        }

        function showToast(msg, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMsg = document.getElementById('toast-msg');
            const toastIcon = document.getElementById('toast-icon');

            toastMsg.innerText = msg;
            if (type === 'error') {
                toastIcon.className = "fa-solid fa-circle-exclamation text-rose-400 text-base";
            } else if (type === 'info') {
                toastIcon.className = "fa-solid fa-circle-info text-amber-400 text-base";
            } else {
                toastIcon.className = "fa-solid fa-circle-check text-emerald-400 text-base";
            }

            toast.classList.remove('hidden', 'translate-y-10', 'opacity-0');
            setTimeout(() => {
                toast.classList.add('translate-y-10', 'opacity-0');
                setTimeout(() => toast.classList.add('hidden'), 300);
            }, 3500);
        }
        /* ===== Gửi hồ sơ kèm ảnh ===== */
function previewAddImages() {
    const files = document.getElementById('add-image-files').files;
    const box = document.getElementById('add-image-preview');
    box.innerHTML = '';
    [...files].slice(0, 5).forEach(f => {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(f);
        img.className = 'w-16 h-16 object-cover rounded-xl border border-slate-200';
        box.appendChild(img);
    });
    if (files.length > 5) showToast('Chỉ được chọn tối đa 5 ảnh!', 'error');
}

async function handleAddProductSubmit(e) {
    e.preventDefault();
    const files = document.getElementById('add-image-files').files;
    let imgs = [];
    if (files.length > 5) { showToast('Chỉ được chọn tối đa 5 ảnh!', 'error'); return; }

    if (files.length) {
        const fd = new FormData();
        [...files].forEach(f => fd.append('images[]', f));
        try {
            const r = await fetch('api_extra.php?action=upload', { method: 'POST', body: fd });
            const j = await r.json();
            if (j.status !== 'success') { showToast(j.message || 'Lỗi tải ảnh lên!', 'error'); return; }
            imgs = j.files;
        } catch (err) { showToast('Không tải được ảnh, vui lòng thử lại!', 'error'); return; }
    }

    const urlImg = document.getElementById('add-image').value.trim();
    if (urlImg) imgs.push(urlImg);
    if (!imgs.length) { showToast('Vui lòng thêm ít nhất 1 hình ảnh sản phẩm!', 'error'); return; }

    const newItem = {
        id: Date.now(),
        title: document.getElementById('add-title').value.trim(),
        province: document.getElementById('add-province').value,
        rank: document.getElementById('add-rank').value,
        producer: document.getElementById('add-producer').value.trim(),
        location: document.getElementById('add-location').value.trim(),
        img: imgs.length === 1 ? imgs[0] : imgs,
        desc: document.getElementById('add-desc').value.trim() || 'Sản phẩm OCOP chất lượng cao được đăng ký bởi cơ sở địa phương.',
        status: 'PENDING'
    };

    fetch('api.php?action=add', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(newItem)
    })
    .then(res => res.json())
    .then(async resData => {
        if (resData.status === 'success') {
            await loadDatabase();
            closeAddProductModal();
            document.getElementById('add-image-files').value = '';
            document.getElementById('add-image-preview').innerHTML = '';
            renderProducerTable();
            updateAdminStats();
            showToast('Đã gửi hồ sơ kèm hình ảnh! Bài đăng đang chờ Admin duyệt.');
        } else {
            alert('Lỗi lưu vào MySQL: ' + (resData.message || 'Không xác định'));
        }
    });
}

/* ===== Từ chối kèm lý do ===== */
function rejectProduct(id) {
    const item = ocopDatabase.find(i => i.id == id);
    if (!item) return;
    document.getElementById('reject-id').value = id;
    document.getElementById('reject-product-name').innerText = 'Sản phẩm: ' + item.title;
    document.getElementById('reject-reason').value = '';
    document.getElementById('modal-reject').classList.remove('hidden');
}
function closeRejectModal() { document.getElementById('modal-reject').classList.add('hidden'); }
function addRejectReason(text) {
    const ta = document.getElementById('reject-reason');
    ta.value = ta.value ? ta.value + '\n' + text : text;
}
async function submitReject() {
    const id = document.getElementById('reject-id').value;
    const reason = document.getElementById('reject-reason').value.trim();
    if (!reason) { showToast('Vui lòng nhập lý do từ chối!', 'error'); return; }
    try {
        const res = await fetch('api_extra.php?action=reject', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id, reason: reason })
        });
        const j = await res.json();
        if (j.status !== 'success') { showToast(j.message || 'Lỗi từ chối hồ sơ!', 'error'); return; }
        const item = ocopDatabase.find(i => i.id == id);
        if (item) { item.status = 'REJECTED'; item.reject_reason = reason; }
        closeRejectModal();
        renderAdminTable(); updateAdminStats(); renderProductGrid(); renderMarqueeTicker();
        showToast('Đã từ chối bài đăng "' + (item ? item.title : '') + '" kèm lý do.', 'info');
    } catch (err) { showToast('Không kết nối được máy chủ!', 'error'); }
}

/* ===== Bảng nhà sản xuất: lý do bị từ chối + nút yêu cầu xóa ===== */
let pendingDeleteIds = [];

function renderProducerTable() {
    const tbody = document.getElementById('producer-items-table');
    tbody.innerHTML = ocopDatabase.map(item => {
        let badgeClass = "bg-amber-100 text-amber-800";
        let statusText = "Chờ duyệt";
        if (item.status === 'APPROVED' || !item.status) {
            badgeClass = "bg-emerald-100 text-emerald-800"; statusText = "Đã duyệt";
        } else if (item.status === 'REJECTED') {
            badgeClass = "bg-rose-100 text-rose-800"; statusText = "Bị từ chối";
        }
        const reasonHtml = (item.status === 'REJECTED' && item.reject_reason)
            ? `<div class="mt-2 max-w-xs p-2.5 rounded-xl bg-rose-50 border border-rose-100 text-[11px] text-rose-800 font-medium whitespace-pre-line"><strong>Lý do:</strong> ${item.reject_reason}</div>`
            : '';
        const hasDelPending = pendingDeleteIds.map(String).includes(String(item.id));
        const delBtn = hasDelPending
            ? `<span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 text-[10px] font-black uppercase">Đang chờ xóa</span>`
            : `<button onclick="openDeleteRequestModal(${item.id})" class="text-slate-400 hover:text-rose-600 font-bold text-xs ml-3">Yêu cầu xóa</button>`;

        return `
            <tr class="hover:bg-slate-50/80 transition">
                <td class="py-4 px-6 font-bold text-slate-800">${item.title}</td>
                <td class="py-4 px-6 text-slate-600">${item.producer}</td>
                <td class="py-4 px-6 text-slate-500">${item.location} (${item.province})</td>
                <td class="py-4 px-6 font-bold text-amber-600">${item.rank}</td>
                <td class="py-4 px-6">
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase ${badgeClass}">${statusText}</span>
                    ${reasonHtml}
                </td>
                <td class="py-4 px-6 text-right whitespace-nowrap">
                    <button onclick="openDetailModal(${item.id})" class="text-slate-400 hover:text-emerald-600 font-bold text-xs">Xem</button>
                    ${delBtn}
                </td>
            </tr>`;
    }).join('');
}

/* ===== Bảng admin: có cột hình ảnh ===== */
function renderAdminTable() {
    const tbody = document.getElementById('admin-pending-table');
    const pendingList = ocopDatabase.filter(i => i.status === 'PENDING');

    if (pendingList.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" class="text-center py-8 text-slate-400">Hiện không có hồ sơ nào chờ thẩm định.</td></tr>`;
    } else {
        tbody.innerHTML = pendingList.map(item => {
            const imgs = Array.isArray(item.img) ? item.img : [item.img];
            return `
            <tr class="hover:bg-slate-50/80 transition">
                <td class="py-4 px-6">
                    <div class="flex items-center space-x-1.5">
                        ${imgs.slice(0, 3).map(u => `<img src="${u}" onclick="openZoomModal(${JSON.stringify(imgs).replace(/"/g, '&quot;')}, ${imgs.indexOf(u)})" class="w-14 h-14 object-cover rounded-xl border border-slate-200 cursor-pointer hover:border-emerald-500" onerror="this.src='https://placehold.co/100x100?text=OCOP'">`).join('')}
                        ${imgs.length > 3 ? `<span class="text-[10px] font-bold text-slate-400">+${imgs.length - 3}</span>` : ''}
                    </div>
                </td>
                <td class="py-4 px-6 font-bold text-slate-800">
                    ${item.title}
                    <button onclick="openDetailModal(${item.id})" class="block text-[11px] text-emerald-600 hover:underline font-bold mt-0.5">Xem chi tiết</button>
                </td>
                <td class="py-4 px-6 text-slate-600">${item.producer}</td>
                <td class="py-4 px-6 text-slate-500">${item.province}</td>
                <td class="py-4 px-6 font-bold text-amber-600">${item.rank}</td>
                <td class="py-4 px-6 text-center space-x-2 whitespace-nowrap">
                    <button onclick="approveProduct(${item.id})" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] shadow-sm transition"><i class="fa-solid fa-check mr-1"></i>Duyệt</button>
                    <button onclick="rejectProduct(${item.id})" class="px-3.5 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-[11px] shadow-sm transition"><i class="fa-solid fa-xmark mr-1"></i>Từ Chối</button>
                </td>
            </tr>`;
        }).join('');
    }
    renderDeleteRequests();
}

/* ===== YÊU CẦU XÓA BÀI ===== */
function openDeleteRequestModal(id) {
    const item = ocopDatabase.find(i => i.id == id);
    if (!item) return;
        /* Hàm dưới nhét id vào ô ẩn của form  */
    document.getElementById('del-product-id').value = id;
    document.getElementById('del-product-title').value = item.title;
    ['del-name', 'del-phone', 'del-email', 'del-proof', 'del-reason'].forEach(x => document.getElementById(x).value = '');
    document.getElementById('del-proof-image').value = '';
    document.getElementById('modal-delete-request').classList.remove('hidden');
}
function closeDeleteRequestModal() { document.getElementById('modal-delete-request').classList.add('hidden'); }
/* Hàm gửi dữ liệu lên server khi có yêu cầu xóa */
async function handleDeleteRequestSubmit(e) {
    e.preventDefault();
    const fd = new FormData();
      /* Khi gửi form, id đó được đưa lên server với tên product_id  */
    fd.append('product_id', document.getElementById('del-product-id').value);
    fd.append('requester_name', document.getElementById('del-name').value.trim());
    fd.append('requester_phone', document.getElementById('del-phone').value.trim());
    fd.append('requester_email', document.getElementById('del-email').value.trim());
    fd.append('proof_info', document.getElementById('del-proof').value.trim());
    fd.append('reason', document.getElementById('del-reason').value.trim());
    const f = document.getElementById('del-proof-image').files[0];
    if (f) fd.append('proof_image', f);
    try {
                                                   /* lệnh thữ hiện gửi lênh server */
        const res = await fetch('api_extra.php?action=delete_request_add', { method: 'POST', body: fd });
        const j = await res.json();
        if (j.status !== 'success') { showToast(j.message || 'Gửi yêu cầu thất bại!', 'error'); return; }
        closeDeleteRequestModal();
        await loadExtraInfo();
        renderProducerTable();
        showToast('Đã gửi yêu cầu xóa ! Quản Trị Viên sẽ xác minh và phản hồi.');
    } catch (err) { showToast('Không kết nối được máy chủ!', 'error'); }
}

async function renderDeleteRequests() {
    const tbody = document.getElementById('admin-delete-table');
    if (!tbody) return;
    try {
                                                     /* hiện danh sách yêu cầu xóa */
        const res = await fetch('api_extra.php?action=delete_request_list');
        const j = await res.json();
        const list = j.data || [];
        if (!list.length) {
            tbody.innerHTML = `<tr><td colspan="5" class="text-center py-8 text-slate-400">Hiện không có yêu cầu xóa bài nào.</td></tr>`;
            return;
        }
        tbody.innerHTML = list.map(r => `
            <tr class="hover:bg-slate-50/80 transition align-top">
                <td class="py-4 px-6 font-bold text-slate-800">${r.product_title || '(đã xóa)'}<p class="text-[11px] font-normal text-slate-500">${r.product_producer || ''}</p></td>
                <td class="py-4 px-6 text-slate-600">${r.requester_name}<p class="text-[11px] text-slate-500">${r.requester_phone}${r.requester_email ? '<br>' + r.requester_email : ''}</p></td>
                <td class="py-4 px-6 text-slate-600 max-w-xs whitespace-pre-line">${r.proof_info}
                   ${r.proof_image ? `<div class="flex flex-wrap gap-1.5 mt-2">${r.proof_image.split(',').map((u, i, arr) => `<img src="${u}" onclick="openZoomModal(${JSON.stringify(arr).replace(/"/g, '&quot;')}, ${i})" class="w-16 h-16 object-cover rounded-xl border border-slate-200 cursor-pointer hover:border-emerald-500">`).join('')}</div>` : ''}
                </td>
                <td class="py-4 px-6 text-slate-600 max-w-xs whitespace-pre-line">${r.reason}</td>
                <td class="py-4 px-6 text-center space-x-2 whitespace-nowrap">
                    <button onclick="decideDeleteRequest(${r.id}, 'APPROVED')" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px]">Đồng ý xóa</button>
                    <button onclick="decideDeleteRequest(${r.id}, 'REJECTED')" class="px-3.5 py-1.5 rounded-xl bg-slate-500 hover:bg-slate-600 text-white font-bold text-[11px]">Từ chối</button>
                </td>
            </tr>`).join('');
    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="5" class="text-center py-8 text-slate-400">Không tải được yêu cầu xóa .</td></tr>`;
    }
}

async function decideDeleteRequest(id, decision) {
    const msg = decision === 'APPROVED'
        ? 'Xác nhận XÓA VĨNH VIỄN sản phẩm này khỏi hệ thống?'
        : 'Từ chối yêu cầu xóa này?';
    if (!confirm(msg)) return;
    try {
                                                       /* đồng ý xóa */
        const res = await fetch('api_extra.php?action=delete_request_decide', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id, decision: decision })
        });
        const j = await res.json();
        if (j.status !== 'success') { showToast(j.message || 'Lỗi xử lý!', 'error'); return; }
        await loadDatabase();
        renderAdminTable(); updateAdminStats(); renderProductGrid(); renderMarqueeTicker();
        showToast(decision === 'APPROVED' ? 'Đã xóa sản phẩm theo yêu cầu.' : 'Đã từ chối yêu cầu xóa bài.', 'info');
    } catch (err) { showToast('Không kết nối được máy chủ!', 'error'); }
}

/* Lấy lý do từ chối + danh sách sản phẩm đang chờ xóa */
async function loadExtraInfo() {
    try {
        const res = await fetch('api_extra.php?action=info');
        const j = await res.json();
        if (j.status !== 'success') return;
        pendingDeleteIds = j.pending_delete || [];
        ocopDatabase.forEach(i => { i.reject_reason = j.reasons[i.id] || ''; });
    } catch (err) { console.error('Lỗi tải thông tin bổ sung:', err); }
}
/* ===== YÊU CẦU XÓA BỊ TỪ CHỐI: nhập lý do + hiển thị cho nhà sản xuất ===== */
let deleteRejectMap = {};

function openDeleteRejectModal(id) {
    document.getElementById('del-reject-id').value = id;
    document.getElementById('del-reject-reason').value = '';
    document.getElementById('modal-del-reject').classList.remove('hidden');
}
function closeDeleteRejectModal() { document.getElementById('modal-del-reject').classList.add('hidden'); }
function addDelRejectReason(text) {
    const ta = document.getElementById('del-reject-reason');
    ta.value = ta.value ? ta.value + '\n' + text : text;
}
function submitDeleteReject() {
    const id = document.getElementById('del-reject-id').value;
    const reason = document.getElementById('del-reject-reason').value.trim();
    if (!reason) { showToast('Vui lòng nhập lý do từ chối!', 'error'); return; }
    closeDeleteRejectModal();
    decideDeleteRequest(id, 'REJECTED', reason);
}

async function decideDeleteRequest(id, decision, reason = '') {
     /* ---- từ chối yêu cầu xóa ---- */
    if (decision === 'REJECTED' && !reason) { openDeleteRejectModal(id); return; }
    if (decision === 'APPROVED' && !confirm('Xác nhận XÓA VĨNH VIỄN sản phẩm này khỏi hệ thống?')) return;
    try {
                                                     
        const res = await fetch('api_extra.php?action=delete_request_decide', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: id, decision: decision, reason: reason })
        });
        const j = await res.json();
        if (j.status !== 'success') { showToast(j.message || 'Lỗi xử lý!', 'error'); return; }
        await loadDatabase();
        renderAdminTable(); updateAdminStats(); renderProductGrid(); renderMarqueeTicker();
        showToast(decision === 'APPROVED' ? 'Đã xóa sản phẩm theo yêu cầu.' : 'Đã từ chối yêu cầu xóa bài và gửi lý do cho nhà sản xuất.', 'info');
    } catch (err) { showToast('Không kết nối được máy chủ!', 'error'); }
}

async function loadExtraInfo() {
    try {
        const res = await fetch('api_extra.php?action=info');
        const j = await res.json();
        if (j.status !== 'success') return;
        pendingDeleteIds = j.pending_delete || [];
        deleteRejectMap = j.delete_rejected || {};
        ocopDatabase.forEach(i => { i.reject_reason = j.reasons[i.id] || ''; });
    } catch (err) { console.error('Lỗi tải thông tin bổ sung:', err); }
}

function renderProducerTable() {
    const tbody = document.getElementById('producer-items-table');
    tbody.innerHTML = ocopDatabase.map(item => {
        let badgeClass = "bg-amber-100 text-amber-800";
        let statusText = "Chờ duyệt";
        if (item.status === 'APPROVED' || !item.status) {
            badgeClass = "bg-emerald-100 text-emerald-800"; statusText = "Đã duyệt";
        } else if (item.status === 'REJECTED') {
            badgeClass = "bg-rose-100 text-rose-800"; statusText = "Bị từ chối";
        }
        const reasonHtml = (item.status === 'REJECTED' && item.reject_reason)
            ? `<div class="mt-2 max-w-xs p-2.5 rounded-xl bg-rose-50 border border-rose-100 text-[11px] text-rose-800 font-medium whitespace-pre-line"><strong>Lý do:</strong> ${item.reject_reason}</div>`
            : '';
        const hasDelPending = pendingDeleteIds.map(String).includes(String(item.id));
        const delRej = !hasDelPending ? deleteRejectMap[item.id] : '';
        const delRejHtml = delRej
            ? `<div class="mt-2 max-w-xs p-2.5 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-900 font-medium whitespace-pre-line"><strong>Yêu cầu xóa bị từ chối:</strong> ${delRej}</div>`
            : '';
        const delBtn = hasDelPending
            ? `<span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-500 text-[10px] font-black uppercase">Đang chờ xóa</span>`
                       /* ---- chuyền id sản phẩm á ---- */
            : `<button onclick="openDeleteRequestModal(${item.id})" class="text-slate-400 hover:text-rose-600 font-bold text-xs ml-3">Yêu cầu xóa</button>`;

        return `
            <tr class="hover:bg-slate-50/80 transition">
                <td class="py-4 px-6 font-bold text-slate-800">${item.title}</td>
                <td class="py-4 px-6 text-slate-600">${item.producer}</td>
                <td class="py-4 px-6 text-slate-500">${item.location} (${item.province})</td>
                <td class="py-4 px-6 font-bold text-amber-600">${item.rank}</td>
                <td class="py-4 px-6">
                    <span class="px-3 py-1 rounded-full text-[10px] font-black uppercase ${badgeClass}">${statusText}</span>
                    ${reasonHtml}
                    ${delRejHtml}
                </td>
                <td class="py-4 px-6 text-right whitespace-nowrap">
                    <button onclick="openDetailModal(${item.id})" class="text-slate-400 hover:text-emerald-600 font-bold text-xs">Xem</button>
                    ${delBtn}
                </td>
            </tr>`;
    }).join('');
}
        /* ===================== TRANG CHỦ ===================== */
        let homeFilter = 'ALL';
        let homeSlideCur = 0, homeSlideTimer;

        function homeStars(rank) { return rank === '5 sao' ? 5 : (rank === '4 sao' ? 4 : 3); }
        function homeImg(item) { return Array.isArray(item.img) ? item.img[0] : item.img; }

        function renderHomeProducts() {
            const box = document.getElementById('home-products');
            if (!box) return;
            let list = ocopDatabase.filter(i => i.status === 'APPROVED' || !i.status)
                                   .sort((a, b) => homeStars(b.rank) - homeStars(a.rank));
            if (homeFilter !== 'ALL') list = list.filter(i => i.province === homeFilter);
            list = list.slice(0, 8);

            box.innerHTML = list.map(item => `
                <div onclick="openDetailModal(${item.id})" class="cursor-pointer bg-white rounded-3xl overflow-hidden border border-slate-100 shadow-sm card-hover flex flex-col">
                    <div class="relative h-56 overflow-hidden bg-slate-100">
                        <img src="${homeImg(item)}" alt="${item.title}" class="w-full h-full object-cover hover:scale-110 transition duration-700"
                             onerror="this.src='https://placehold.co/600x400/10b981/ffffff?text=OCOP+VN'">
                        <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-md px-3 py-1 rounded-full text-[10px] font-black text-emerald-800 uppercase shadow-sm"><i class="fa-solid fa-location-dot mr-1 text-emerald-600"></i>${item.province}</span>
                        <span class="absolute top-3 right-3 bg-amber-500 text-white px-2.5 py-1 rounded-full text-[10px] font-black shadow-md">${item.rank}</span>
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="text-amber-400 text-[10px] mb-1.5">${'<i class="fa-solid fa-star"></i>'.repeat(homeStars(item.rank))}</div>
                        <h3 class="font-bold text-slate-800 text-sm mb-1.5 line-clamp-1">${item.title}</h3>
                        <p class="text-[11px] text-slate-500 flex items-center"><i class="fa-solid fa-building mr-1.5 text-slate-400"></i><span class="line-clamp-1">${item.producer}</span></p>
                        <div class="mt-4 flex items-center justify-between gap-2">
                            <span class="text-xs font-bold text-emerald-700">Xem chi tiết <i class="fa-solid fa-arrow-right text-[10px] ml-1"></i></span>
                            <button onclick="event.stopPropagation(); openContactModal(${item.id})" class="px-3.5 py-2 rounded-xl bg-[#319b6a] hover:bg-[#288359] text-white font-bold text-[11px] transition shadow-sm flex items-center space-x-1.5">
                                <i class="fa-solid fa-phone-volume text-amber-300"></i><span>Gọi Ngay</span>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function homeFilterProv(p) {
            homeFilter = p;
            document.querySelectorAll('#home-tabs button').forEach(b => {
                const on = b.dataset.p === p;
                b.className = 'px-5 py-2.5 rounded-2xl text-xs font-bold whitespace-nowrap transition ' +
                    (on ? 'bg-emerald-600 text-white shadow-sm'
                        : 'bg-white border border-slate-200 text-slate-600 hover:bg-emerald-50 hover:text-emerald-700');
            });
            renderHomeProducts();
        }

        function homeGoProvince(p) {
            switchTab('public');
            setProvinceFilter(p);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function homeCount(id, target) {
            const el = document.getElementById(id);
            if (!el) return;
            let v = 0;
            const step = Math.max(1, Math.ceil(target / 40));
            const t = setInterval(() => {
                v = Math.min(target, v + step);
                el.textContent = v;
                if (v >= target) clearInterval(t);
            }, 30);
        }

        function updateHomeStats() {
            const ok = ocopDatabase.filter(i => i.status === 'APPROVED' || !i.status);
            const provs = new Set(ok.map(i => i.province));
            homeCount('home-stat-total', ok.length);
            homeCount('home-stat-5', 5);
            homeCount('home-stat-prov', provs.size);
            homeCount('home-stat-pct', 100);
            document.querySelectorAll('.home-prov-count').forEach(el => {
                el.textContent = ok.filter(i => i.province === el.dataset.prov).length;
            });
        }

        /* ---- Slider ---- */
        function homeGoSlide(n) {
            const slides = document.querySelectorAll('#home-hero .h-slide');
            const dots = document.getElementById('home-hero-dots').children;
            if (!slides.length) return;
            slides[homeSlideCur].classList.remove('active');
            homeSlideCur = (n + slides.length) % slides.length;
            slides[homeSlideCur].classList.add('active');
            [...dots].forEach((d, i) => d.className = 'h-2.5 rounded-full transition-all ' + (i === homeSlideCur ? 'w-8 bg-sun-400' : 'w-2.5 bg-white/60'));
            clearInterval(homeSlideTimer);
            homeSlideTimer = setInterval(() => homeGoSlide(homeSlideCur + 1), 6000);
        }
        function homeMoveSlide(d) { homeGoSlide(homeSlideCur + d); }

        (function initHomeSlider() {
            const box = document.getElementById('home-hero-dots');
            const slides = document.querySelectorAll('#home-hero .h-slide');
            slides.forEach((_, i) => {
                const d = document.createElement('button');
                d.className = 'h-2.5 rounded-full transition-all ' + (i === 0 ? 'w-8 bg-sun-400' : 'w-2.5 bg-white/60');
                d.onclick = () => homeGoSlide(i);
                box.appendChild(d);
            });
            homeSlideTimer = setInterval(() => homeGoSlide(homeSlideCur + 1), 6000);
        })();

        /* ---- Hiệu ứng hiện dần khi cuộn ---- */
        const homeObserver = new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) { e.target.classList.add('show'); homeObserver.unobserve(e.target); }
            });
        }, { threshold: .12 });
        document.querySelectorAll('#view-home .h-reveal').forEach(el => homeObserver.observe(el));

        /* ---- Slider 3 ảnh chạy vòng lặp (phần Giới thiệu) ---- */
        (function initIntroSlider() {
            const imgs = document.querySelectorAll('#home-intro-slider .intro-slide');
            const dotsBox = document.getElementById('home-intro-dots');
            if (!imgs.length || !dotsBox) return;
            let cur = 0, timer;
            const paint = () => [...dotsBox.children].forEach((d, i) =>
                d.className = 'h-2.5 rounded-full transition-all ' + (i === cur ? 'w-7 bg-sun-400' : 'w-2.5 bg-white/80'));
            function show(n) {
                imgs[cur].style.opacity = 0;
                cur = (n + imgs.length) % imgs.length;
                imgs[cur].style.opacity = 1;
                paint();
            }
            function restart() { clearInterval(timer); timer = setInterval(() => show(cur + 1), 3500); }
            imgs.forEach((_, i) => {
                const d = document.createElement('button');
                d.onclick = () => { show(i); restart(); };
                dotsBox.appendChild(d);
            });
            paint();
            restart();
        })();

        /* ---- Gắn thêm tab "home" vào switchTab (KHÔNG sửa hàm gốc) ---- */
        const _switchTabOriginal = switchTab;
        switchTab = function (viewId) {
            const home = document.getElementById('view-home');
            const navOff  = "px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 hover:text-emerald-700 hover:bg-emerald-50/60 transition-all";
            const navOn   = "px-4 py-2.5 rounded-xl text-xs font-bold transition-all text-emerald-700 bg-emerald-50";
            const mOff    = "flex flex-col items-center text-slate-400";
            const mOn     = "flex flex-col items-center text-emerald-600";

            if (viewId === 'home') {
                ['view-public', 'view-producer', 'view-admin'].forEach(id => document.getElementById(id).classList.add('hidden'));
                home.classList.remove('hidden');
                ['public', 'producer', 'admin'].forEach(t => {
                    const n = document.getElementById('nav-' + t), m = document.getElementById('m-nav-' + t);
                    if (n) n.className = navOff;
                    if (m) m.className = mOff;
                });
                document.getElementById('nav-home').className = navOn;
                document.getElementById('m-nav-home').className = mOn;
                renderHomeProducts();
                updateHomeStats();
                window.scrollTo({ top: 0 });
            } else {
                home.classList.add('hidden');
                document.getElementById('nav-home').className = navOff;
                document.getElementById('m-nav-home').className = mOff;
                _switchTabOriginal(viewId);
            }
        };

        /* ---- Khi dữ liệu MySQL tải xong thì vẽ lại trang chủ ---- */
        const _loadDatabaseOriginal = loadDatabase;
        loadDatabase = async function () {
            await _loadDatabaseOriginal();
            renderHomeProducts();
            updateHomeStats();
        };
/* ---- Sau khi tải DB, nạp thêm lý do từ chối ---- */
const _loadDatabaseWithHome = loadDatabase;
loadDatabase = async function () {
    await _loadDatabaseWithHome();
    await loadExtraInfo();
};
        /* ---- Mở web là vào Trang chủ trước ---- */
        window.addEventListener('load', () => switchTab('home'));

        /* ---- (Tuỳ chọn) bấm logo OCOP cũng về Trang chủ: bỏ comment dòng dưới ----
        document.querySelector('header .cursor-pointer').setAttribute('onclick', "switchTab('home')");
        */
    </script>
    <script>
async function handleLoginSubmit(e) {
    e.preventDefault();
    const username = document.getElementById('login-username').value.trim();
    const password = document.getElementById('login-password').value;

    try {
        const res = await fetch('api_auth.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username, password })
        });
        const j = await res.json();

        if (j.status !== 'success') {
            showToast(j.message || 'Đăng nhập thất bại!', 'error');
            return;
        }

        // Kiểm tra đúng vai trò với tab đang chọn
        if (j.user.role !== selectedLoginRole) {
            showToast('Tài khoản này không thuộc vai trò đã chọn!', 'error');
            return;
        }

        currentUser = { username: j.user.name, role: j.user.role };
        finishLogin(j.user.role);
    } catch (err) {
        showToast('Không kết nối được máy chủ!', 'error');
    }
}
</script>
<!-- ===================== ĐĂNG KÝ DOANH NGHIỆP ===================== -->

<!-- MODAL: CHƯA ĐĂNG KÝ -> HƯỚNG DẪN -->
<div id="modal-need-business" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative border border-slate-100">
        <button onclick="closeNeedBusiness()" class="absolute right-5 top-5 text-slate-400 hover:text-slate-600 text-lg"><i class="fa-solid fa-xmark"></i></button>
        <div class="w-14 h-14 bg-amber-50 text-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-3 text-2xl"><i class="fa-solid fa-triangle-exclamation"></i></div>
        <h3 id="nb-title" class="text-xl font-black text-slate-900 text-center">Tài khoản chưa đăng ký chủ doanh nghiệp</h3>
        <p id="nb-text" class="text-xs text-slate-600 mt-2 text-center leading-relaxed"></p>
        <div id="nb-guide" class="mt-4 p-4 bg-emerald-50 border border-emerald-100 rounded-2xl text-[11px] text-emerald-900 leading-relaxed">
            <p class="font-extrabold mb-1">Hướng dẫn đăng ký:</p>
            <ol class="list-decimal pl-4 space-y-0.5">
                <li>Bấm nút <b>"Đến trang đăng ký"</b> bên dưới.</li>
                <li>Điền thông tin doanh nghiệp / hộ kinh doanh.</li>
                <li>Tải ảnh giấy phép kinh doanh và giấy chứng nhận OCOP.</li>
                <li>Gửi hồ sơ và chờ Quản trị viên xác minh.</li>
                <li>Sau khi được duyệt, bạn có thể đăng sản phẩm mới.</li>
            </ol>
        </div>
        <div class="pt-5 flex justify-end space-x-3 text-xs">
            <button type="button" onclick="closeNeedBusiness()" class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold">Đóng</button>
            <button id="nb-btn" type="button" onclick="goToBusinessRegister()" class="px-6 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Đến trang đăng ký</button>
        </div>
    </div>
</div>

<!-- MODAL: FORM ĐĂNG KÝ DOANH NGHIỆP -->
<div id="modal-business" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl relative border border-slate-100 max-h-[92vh] overflow-y-auto custom-scrollbar">
        <button onclick="closeBusinessModal()" class="absolute right-5 top-5 text-slate-400 hover:text-slate-600 text-lg"><i class="fa-solid fa-xmark"></i></button>
        <h3 class="text-xl font-black text-slate-900">Đăng Ký Chủ Doanh Nghiệp</h3>
        <p class="text-xs text-slate-500 mt-1 mb-5">Cung cấp thông tin và giấy tờ để Quản trị viên xác minh. Chỉ sau khi được duyệt bạn mới đăng được sản phẩm.</p>

        <form onsubmit="handleBusinessSubmit(event)" class="space-y-4 text-xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Tên doanh nghiệp / HTX / hộ kinh doanh *</label>
                    <input type="text" id="biz-name" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Loại hình *</label>
                    <select id="biz-type" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500">
                        <option></option>
                        <option>Hợp tác xã</option>
                        <option>Tổ hợp tác</option>
                        <option>Doanh nghiệp (Công ty)</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1"> Số giấy phép kinh doanh *</label>
                    <input type="text" id="biz-license-no" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Người đại diện *</label>
                    <input type="text" id="biz-rep" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Số điện thoại *</label>
                    <input type="tel" id="biz-phone" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Email</label>
                    <input type="email" id="biz-email" class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label class="block font-bold text-slate-700 mb-1">Địa chỉ cơ sở sản xuất *</label>
                    <input type="text" id="biz-address" required placeholder="Số nhà, xã/phường, huyện/thị xã..." class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Tỉnh thành *</label>
                    <select id="biz-province" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500">
                        <option value="Vĩnh Long">Vĩnh Long</option>
                        <option value="Trà Vinh">Trà Vinh</option>
                        <option value="Bến Tre">Bến Tre</option>
                    </select>
                </div>
            </div>

            <div class="p-4 bg-emerald-50/60 border border-emerald-100 rounded-2xl space-y-4">
                <p class="font-extrabold text-slate-900">Thông tin chứng nhận OCOP</p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block font-bold text-slate-700 mb-1">Tên sản phẩm được chứng nhận OCOP *</label>
                        <input type="text" id="biz-ocop-product" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-700 mb-1">Hạng sao *</label>
                        <select id="biz-ocop-rank" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white font-bold text-slate-700 focus:ring-2 focus:ring-emerald-500">
                            <option value="5 sao">5 sao</option>
                            <option value="4 sao">4 sao</option>
                            <option value="3 sao">3 sao</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Số giấy chứng nhận OCOP *</label>
                    <input type="text" id="biz-ocop-cert-no" required class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                </div>
            </div>

            <div class="space-y-3">
                <p class="font-extrabold text-slate-900">Hình ảnh giấy tờ <span class="font-normal text-slate-400">(JPG/PNG/WEBP, mỗi ảnh ≤ 3MB)</span></p>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Giấy phép kinh doanh / Giấy chứng nhận HTX *</label>
                    <input type="file" id="biz-license-img" accept="image/jpeg,image/png,image/webp" required class="w-full px-4 py-3 rounded-2xl border border-dashed border-emerald-300 bg-emerald-50/40">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Giấy chứng nhận sản phẩm OCOP *</label>
                    <input type="file" id="biz-ocop-img" accept="image/jpeg,image/png,image/webp" required class="w-full px-4 py-3 rounded-2xl border border-dashed border-emerald-300 bg-emerald-50/40">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">CCCD người đại diện <span class="font-normal text-slate-400">(không bắt buộc, có thể che số)</span></label>
                    <input type="file" id="biz-id-img" accept="image/jpeg,image/png,image/webp" class="w-full px-4 py-3 rounded-2xl border border-dashed border-emerald-300 bg-emerald-50/40">
                </div>
                <div>
                    <label class="block font-bold text-slate-700 mb-1">Hình ảnh cơ sở sản xuất / sản phẩm thực tế <span class="font-normal text-slate-400">(tối đa 3 ảnh, không bắt buộc)</span></label>
                    <input type="file" id="biz-place-img" accept="image/jpeg,image/png,image/webp" multiple class="w-full px-4 py-3 rounded-2xl border border-dashed border-emerald-300 bg-emerald-50/40">
                </div>
            </div>

            <div class="pt-2 flex justify-end space-x-3">
                <button type="button" onclick="closeBusinessModal()" class="px-5 py-3 rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold">Hủy</button>
                <button id="biz-submit-btn" type="submit" class="px-6 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold shadow-md shadow-emerald-600/20">Gửi hồ sơ đăng ký</button>
            </div>
        </form>
    </div>
</div>

<script>
/* ---------- Đăng nhập: lưu thêm tên tài khoản (account) để biết NSX nào ---------- */
async function handleLoginSubmit(e) {
    e.preventDefault();
    const username = document.getElementById('login-username').value.trim();
    const password = document.getElementById('login-password').value;
    try {
        const res = await fetch('api_auth.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username, password })
        });
        const j = await res.json();
        if (j.status !== 'success') { showToast(j.message || 'Đăng nhập thất bại!', 'error'); return; }
        if (j.user.role !== selectedLoginRole) { showToast('Tài khoản này không thuộc vai trò đã chọn!', 'error'); return; }
        currentUser = { username: j.user.name, role: j.user.role, account: j.user.username };
        finishLogin(j.user.role);
    } catch (err) {
        showToast('Không kết nối được máy chủ!', 'error');
    }
}

function bizEsc(s) {
    return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

async function fetchBizStatus() {
    const acc = currentUser && currentUser.account;
    if (!acc) return { reg_status: 'NOACCOUNT' };
    try {
        const r = await fetch('api_business.php?action=status&account=' + encodeURIComponent(acc));
        const j = await r.json();
        if (j.status === 'success') return j;
    } catch (e) {}
    return { reg_status: 'ERROR' };
}

/* ---------- Chặn tải sản phẩm mới nếu chưa đăng ký / chưa được duyệt ---------- */
const _openAddProductOriginal = openAddProductModal;
openAddProductModal = async function () {
    /* ---------- ktra nsx có đki doanh nghiệp chưa ---------- */
    const s = await fetchBizStatus();
    if (s.reg_status === 'APPROVED') { _openAddProductOriginal(); return; }
    if (s.reg_status === 'NOACCOUNT') { showToast('Vui lòng đăng xuất và đăng nhập lại để tiếp tục.', 'info'); return; }
    if (s.reg_status === 'ERROR') { showToast('Không kiểm tra được trạng thái đăng ký, thử lại sau!', 'error'); return; }
    showNeedBusiness(s);
};

function showNeedBusiness(s) {
    const title = document.getElementById('nb-title');
    const text = document.getElementById('nb-text');
    const guide = document.getElementById('nb-guide');
    const btn = document.getElementById('nb-btn');
    guide.classList.remove('hidden');
    btn.classList.remove('hidden');
    btn.innerText = 'Đến trang đăng ký';

    if (s.reg_status === 'PENDING') {
        title.innerText = 'Hồ sơ đăng ký đang chờ duyệt';
        text.innerText = 'Hồ sơ đăng ký chủ doanh nghiệp của bạn đang được Quản trị viên xác minh. Bạn sẽ đăng được sản phẩm sau khi hồ sơ được duyệt.';
        guide.classList.add('hidden');
        btn.classList.add('hidden');
    } else if (s.reg_status === 'REJECTED') {
        title.innerText = 'Hồ sơ đăng ký bị từ chối';
        text.innerText = 'Lý do: ' + (s.reason || 'Không có ghi chú') + '. Vui lòng chỉnh sửa và gửi lại hồ sơ.';
        btn.innerText = 'Đăng ký lại';
    } else {
        title.innerText = 'Tài khoản chưa đăng ký chủ doanh nghiệp';
        text.innerText = 'Bạn cần đăng ký doanh nghiệp / hộ kinh doanh và được duyệt trước khi tải sản phẩm mới lên.';
    }
    document.getElementById('modal-need-business').classList.remove('hidden');
}
function closeNeedBusiness() { document.getElementById('modal-need-business').classList.add('hidden'); }
function goToBusinessRegister() { closeNeedBusiness(); openBusinessModal(); }

function openBusinessModal() { document.getElementById('modal-business').classList.remove('hidden'); }
function closeBusinessModal() { document.getElementById('modal-business').classList.add('hidden'); }

/* ---------- Gửi form đăng ký ---------- */
async function handleBusinessSubmit(e) {
    e.preventDefault();
    const acc = currentUser && currentUser.account;
    if (!acc) { showToast('Vui lòng đăng xuất và đăng nhập lại!', 'info'); return; }

    const places = document.getElementById('biz-place-img').files;
    if (places.length > 3) { showToast('Chỉ được chọn tối đa 3 ảnh cơ sở!', 'error'); return; }

    const fd = new FormData();
    fd.append('account', acc);
    fd.append('business_name', document.getElementById('biz-name').value.trim());
    fd.append('business_type', document.getElementById('biz-type').value);
    fd.append('license_number', document.getElementById('biz-license-no').value.trim());
    fd.append('representative', document.getElementById('biz-rep').value.trim());
    fd.append('phone', document.getElementById('biz-phone').value.trim());
    fd.append('email', document.getElementById('biz-email').value.trim());
    fd.append('address', document.getElementById('biz-address').value.trim());
    fd.append('province', document.getElementById('biz-province').value);
    fd.append('ocop_product', document.getElementById('biz-ocop-product').value.trim());
    fd.append('ocop_rank', document.getElementById('biz-ocop-rank').value);
    fd.append('ocop_cert_number', document.getElementById('biz-ocop-cert-no').value.trim());
    fd.append('license_image', document.getElementById('biz-license-img').files[0]);
    fd.append('ocop_image', document.getElementById('biz-ocop-img').files[0]);
    const idf = document.getElementById('biz-id-img').files[0];
    if (idf) fd.append('id_image', idf);
    [...places].forEach(f => fd.append('place_images[]', f));

    const btn = document.getElementById('biz-submit-btn');
    btn.disabled = true; btn.innerText = 'Đang gửi...';
    try {
        const r = await fetch('api_business.php?action=submit', { method: 'POST', body: fd });
        const j = await r.json();
        if (j.status !== 'success') { showToast(j.message || 'Gửi thất bại!', 'error'); return; }
        closeBusinessModal();
        e.target.reset();
        showToast('Đã gửi! Vui lòng chờ Quản trị viên xác minh.');
        loadBusinessCard();
    } catch (err) {
        showToast('Không kết nối được máy chủ!', 'error');
    } finally {
        btn.disabled = false; btn.innerText = 'Gửi';
    }
}

/* ---------- Thẻ trạng thái đăng ký trong trang Nhà Sản Xuất ---------- */
async function loadBusinessCard() {
    const section = document.getElementById('view-producer');
    if (!section) return;
    let card = document.getElementById('biz-card');
    if (!card) {
        card = document.createElement('div');
        card.id = 'biz-card';
        card.className = 'mb-6';
        section.children[0].insertAdjacentElement('afterend', card);
    }
    const s = await fetchBizStatus();
    const d = s.data || {};
    let html = '';
    if (s.reg_status === 'APPROVED') {
        html = `<div class="p-5 rounded-3xl bg-emerald-50 border border-emerald-200 flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl"><i class="fa-solid fa-circle-check"></i></div>
            <div><p class="text-sm font-black text-slate-900">Đã đăng ký doanh nghiệp: ${bizEsc(d.business_name)}</p>
            <p class="text-xs text-slate-600">Hồ sơ đã được duyệt. Bạn có thể tải sản phẩm mới lên.</p></div></div>`;
    } else if (s.reg_status === 'PENDING') {
        html = `<div class="p-5 rounded-3xl bg-amber-50 border border-amber-200 flex items-center space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl"><i class="fa-solid fa-hourglass-half"></i></div>
            <div><p class="text-sm font-black text-slate-900">Hồ sơ đăng ký chủ doanh nghiệp đang chờ duyệt</p>
            <p class="text-xs text-slate-600">Quản trị viên sẽ xác minh hồ sơ "${bizEsc(d.business_name)}" của bạn.</p></div></div>`;
    } else if (s.reg_status === 'REJECTED') {
        html = `<div class="p-5 rounded-3xl bg-rose-50 border border-rose-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-rose-100 text-rose-600 flex items-center justify-center text-xl flex-shrink-0"><i class="fa-solid fa-circle-xmark"></i></div>
            <div><p class="text-sm font-black text-slate-900">Hồ sơ đăng ký bị từ chối</p>
            <p class="text-xs text-rose-800 whitespace-pre-line"><b>Lý do:</b> ${bizEsc(s.reason || 'Không có ghi chú')}</p></div></div>
            <button onclick="openBusinessModal()" class="px-5 py-3 rounded-2xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs whitespace-nowrap">Đăng ký lại</button></div>`;
    } else if (s.reg_status === 'NONE') {
        html = `<div class="p-5 rounded-3xl bg-amber-50 border border-amber-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start space-x-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl flex-shrink-0"><i class="fa-solid fa-triangle-exclamation"></i></div>
            <div><p class="text-sm font-black text-slate-900">Tài khoản chưa đăng ký chủ doanh nghiệp doanh</p>
            <p class="text-xs text-slate-600">Bạn cần đăng ký doanh nghiệp và được duyệt mới có thể tải sản phẩm mới lên.</p></div></div>
            <button onclick="openBusinessModal()" class="px-5 py-3 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs whitespace-nowrap"><i class="fa-solid fa-file-signature mr-1.5"></i>Đăng ký doanh nghiệp</button></div>`;
    }
    card.innerHTML = html;
}

const _renderProducerTableBeforeBiz = renderProducerTable;
renderProducerTable = function () {
    _renderProducerTableBeforeBiz();
    loadBusinessCard();
};

/* ---------- Admin: duyệt hồ sơ đăng ký chủ doanh nghiệp ---------- */
async function loadBusinessAdmin() {
    const adminSection = document.getElementById('view-admin');
    if (!adminSection) return;
    let box = document.getElementById('biz-admin-box');
    if (!box) {
        box = document.createElement('div');
        box.id = 'biz-admin-box';
        box.className = 'bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mb-8';
        box.innerHTML = `
            <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex items-center justify-between">
                <h3 class="font-bold text-slate-800 text-sm">Hồ Sơ Đăng Ký Chủ Doanh Nghiệp</h3>
                <span class="text-xs text-amber-700 bg-amber-50 font-bold px-3 py-1 rounded-full">Cần xác minh</span>
            </div>
            <div class="overflow-x-auto"><table class="w-full text-left border-collapse">
                <thead><tr class="bg-slate-100/70 text-[11px] font-extrabold text-slate-500 uppercase tracking-wider border-b border-slate-200">
                    <th class="py-4 px-6">Doanh nghiệp</th><th class="py-4 px-6">Đại diện / Liên hệ</th>
                    <th class="py-4 px-6">Chứng nhận OCOP</th><th class="py-4 px-6">Giấy tờ</th>
                    <th class="py-4 px-6 text-center">Xử lý</th></tr></thead>
                <tbody id="biz-admin-table" class="divide-y divide-slate-100 text-xs font-medium"></tbody>
            </table></div>`;
        const last = adminSection.querySelector(':scope > .flex.justify-end');
        if (last) adminSection.insertBefore(box, last); else adminSection.appendChild(box);
    }
    const tbody = document.getElementById('biz-admin-table');
    try {
        const r = await fetch('api_business.php?action=list_pending');
        const j = await r.json();
        const list = j.data || [];
        if (!list.length) {
            tbody.innerHTML = `<tr><td colspan="5" class="text-center py-8 text-slate-400">Hiện không có hồ sơ đăng ký doanh nghiệp nào chờ duyệt.</td></tr>`;
            return;
        }
        tbody.innerHTML = list.map(b => {
            const imgs = [b.license_image, b.ocop_image, b.id_image, ...(b.place_images ? b.place_images.split(',') : [])].filter(Boolean);
            const imgsJson = JSON.stringify(imgs).replace(/"/g, '&quot;');
            return `<tr class="hover:bg-slate-50/80 transition align-top">
                <td class="py-4 px-6 font-bold text-slate-800">${bizEsc(b.business_name)}
                    <p class="text-[11px] font-normal text-slate-500">${bizEsc(b.business_type)} • MST/GPKD: ${bizEsc(b.license_number)}</p>
                    <p class="text-[11px] font-normal text-slate-500">${bizEsc(b.address)} (${bizEsc(b.province)})</p>
                    <p class="text-[11px] font-normal text-slate-400">Tài khoản: ${bizEsc(b.account)}</p></td>
                <td class="py-4 px-6 text-slate-600">${bizEsc(b.representative)}
                    <p class="text-[11px] text-slate-500">${bizEsc(b.phone)}${b.email ? '<br>' + bizEsc(b.email) : ''}</p></td>
                <td class="py-4 px-6 text-slate-600">${bizEsc(b.ocop_product)}
                    <p class="text-[11px] text-amber-600 font-bold">${bizEsc(b.ocop_rank)}</p>
                    <p class="text-[11px] text-slate-500">Số GCN: ${bizEsc(b.ocop_cert_number)}</p></td>
                <td class="py-4 px-6"><div class="flex flex-wrap gap-1.5 max-w-[180px]">
                    ${imgs.map((u, i) => `<img src="${bizEsc(u)}" onclick="openZoomModal(${imgsJson}, ${i})" class="w-12 h-12 object-cover rounded-xl border border-slate-200 cursor-pointer hover:border-emerald-500">`).join('')}
                </div></td>
                <td class="py-4 px-6 text-center space-x-2 whitespace-nowrap">
                    <button onclick="decideBusiness(${b.id}, 'APPROVED')" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px]">Duyệt</button>
                    <button onclick="decideBusiness(${b.id}, 'REJECTED')" class="px-3.5 py-1.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-bold text-[11px]">Từ chối</button>
                </td></tr>`;
        }).join('');
    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="5" class="text-center py-8 text-slate-400">Không tải được hồ sơ đăng ký.</td></tr>`;
    }
}

async function decideBusiness(id, decision) {
    let reason = '';
    if (decision === 'REJECTED') {
        reason = (prompt('Nhập lý do từ chối hồ sơ (sẽ hiển thị cho nhà sản xuất):') || '').trim();
        if (!reason) { showToast('Vui lòng nhập lý do từ chối!', 'error'); return; }
    } else if (!confirm('Xác nhận duyệt hồ sơ đăng ký doanh nghiệp này?')) return;
    try {
        const r = await fetch('api_business.php?action=decide', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, decision, reason })
        });
        const j = await r.json();
        if (j.status !== 'success') { showToast(j.message || 'Lỗi xử lý!', 'error'); return; }
        showToast(decision === 'APPROVED' ? 'Đã duyệt hồ sơ đăng ký doanh nghiệp.' : 'Đã từ chối hồ sơ đăng ký.', 'info');
        loadBusinessAdmin();
    } catch (err) { showToast('Không kết nối được máy chủ!', 'error'); }
}

const _renderAdminTableBeforeBiz = renderAdminTable;
renderAdminTable = function () {
    _renderAdminTableBeforeBiz();
    loadBusinessAdmin();
};
</script>
<script>
/* ===== Thêm sản phẩm: chọn tối đa 5 ảnh, cộng dồn ===== */
let selectedAddFiles = [];
const MAX_IMAGES = 5;
const MAX_IMG_SIZE = 3 * 1024 * 1024;

function previewAddImages() {
    const input = document.getElementById('add-image-files');
    for (const f of input.files) {
        if (selectedAddFiles.length >= MAX_IMAGES) { showToast('Chỉ được chọn tối đa 5 ảnh!', 'error'); break; }
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(f.type)) { showToast('"' + f.name + '" không phải ảnh JPG/PNG/WEBP!', 'error'); continue; }
        if (f.size > MAX_IMG_SIZE) { showToast('"' + f.name + '" vượt quá 3MB!', 'error'); continue; }
        if (selectedAddFiles.some(x => x.name === f.name && x.size === f.size && x.lastModified === f.lastModified)) continue;
        selectedAddFiles.push(f);
    }
    input.value = '';
    renderAddPreview();
}

function removeAddImage(i) {
    selectedAddFiles.splice(i, 1);
    renderAddPreview();
}

function renderAddPreview() {
    const box = document.getElementById('add-image-preview');
    box.innerHTML = selectedAddFiles.map((f, i) => `
        <div class="relative">
            <img src="${URL.createObjectURL(f)}" class="w-16 h-16 object-cover rounded-xl border border-slate-200">
            <button type="button" onclick="removeAddImage(${i})" class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-rose-600 text-white text-[10px] flex items-center justify-center shadow"><i class="fa-solid fa-xmark"></i></button>
        </div>`).join('') +
        `<span class="self-center text-[11px] font-bold text-slate-500">${selectedAddFiles.length}/${MAX_IMAGES} ảnh</span>`;
}

/* Mở form thì xóa ảnh cũ */
const _openAddProductBeforeImg = openAddProductModal;
openAddProductModal = async function () {
    selectedAddFiles = [];
    renderAddPreview();
    return _openAddProductBeforeImg.apply(this, arguments);
};

/* Gửi hồ sơ: dùng danh sách ảnh đã chọn */
async function handleAddProductSubmit(e) {
    e.preventDefault();
    const urlImg = document.getElementById('add-image').value.trim();
    if (selectedAddFiles.length + (urlImg ? 1 : 0) > MAX_IMAGES) { showToast('Tổng số ảnh tối đa là 5!', 'error'); return; }

    let imgs = [];
    if (selectedAddFiles.length) {
        /* đóng gói các file ảnh đã chọn */
        const fd = new FormData();
        selectedAddFiles.forEach(f => fd.append('images[]', f));
        try {
            /* ra lệnh cho server bt cần phải làm gì */   /* gửi ảnh và lệnh  */
            const r = await fetch('api_extra.php?action=upload', { method: 'POST', body: fd });
            const j = await r.json();
            if (j.status !== 'success') { showToast(j.message || 'Lỗi tải ảnh lên!', 'error'); return; }
            /* nhận về danh sách mà đg dẫn ảnh đã lưu */
            imgs = j.files;
        } catch (err) { showToast('Không tải được ảnh, vui lòng thử lại!', 'error'); return; }
    }
    if (urlImg) imgs.push(urlImg);
    if (!imgs.length) { showToast('Vui lòng thêm ít nhất 1 hình ảnh sản phẩm!', 'error'); return; }
 /* đóng gói các thông tin từ form thêm sp ocop mới */
    const newItem = {
        id: Date.now(),
        title: document.getElementById('add-title').value.trim(),
        province: document.getElementById('add-province').value,
        rank: document.getElementById('add-rank').value,
        producer: document.getElementById('add-producer').value.trim(),
        location: document.getElementById('add-location').value.trim(),
        img: imgs.length === 1 ? imgs[0] : imgs,
        desc: document.getElementById('add-desc').value.trim() || 'Sản phẩm OCOP chất lượng cao được đăng ký bởi cơ sở địa phương.',
        status: 'PENDING',
          owner: currentUser ? currentUser.account : ''
    };

    fetch('api.php?action=add', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(newItem)
    })
    .then(res => res.json())
    .then(async resData => {
        if (resData.status === 'success') {
            await loadDatabase();
            closeAddProductModal();
            selectedAddFiles = [];
            renderAddPreview();
            document.getElementById('add-image').value = '';
            renderProducerTable();
            updateAdminStats();
            showToast('Đã gửi hồ sơ kèm hình ảnh! Bài đăng đang chờ Admin duyệt.');
        } else {
            alert('Lỗi lưu vào MySQL: ' + (resData.message || 'Không xác định'));
        }
    });
}
</script>
<script>
/* ===== Nhà Sản Xuất chỉ thấy sản phẩm của chính tài khoản mình ===== */
const _renderProducerTableAll = renderProducerTable;
renderProducerTable = function () {
    const full = ocopDatabase;
    const acc = currentUser ? String(currentUser.account || '').toLowerCase() : '';
    ocopDatabase = full.filter(i => acc && String(i.owner || '').toLowerCase() === acc);
    try {
        _renderProducerTableAll();
    } finally {
        ocopDatabase = full;   // trả lại đủ 45 sản phẩm cho các trang khác
    }
    if (!ocopDatabase.some(i => acc && String(i.owner || '').toLowerCase() === acc)) {
        document.getElementById('producer-items-table').innerHTML =
            `<tr><td colspan="6" class="text-center py-8 text-slate-400">Bạn chưa có sản phẩm nào.</td></tr>`;
    }
};
</script>
<script>
/* ===== Yêu cầu xóa: chọn tối đa 5 ảnh minh chứng, cộng dồn ===== */
let selectedDelFiles = [];

function previewDelImages() {
    const input = document.getElementById('del-proof-image');
    for (const f of input.files) {
        if (selectedDelFiles.length >= MAX_IMAGES) { showToast('Chỉ được chọn tối đa 5 ảnh!', 'error'); break; }
        if (!['image/jpeg', 'image/png', 'image/webp'].includes(f.type)) { showToast('"' + f.name + '" không phải ảnh JPG/PNG/WEBP!', 'error'); continue; }
        if (f.size > MAX_IMG_SIZE) { showToast('"' + f.name + '" vượt quá 3MB!', 'error'); continue; }
        if (selectedDelFiles.some(x => x.name === f.name && x.size === f.size && x.lastModified === f.lastModified)) continue;
        selectedDelFiles.push(f);
    }
    input.value = '';
    renderDelPreview();
}

function removeDelImage(i) {
    selectedDelFiles.splice(i, 1);
    renderDelPreview();
}

function renderDelPreview() {
    const box = document.getElementById('del-image-preview');
    box.innerHTML = selectedDelFiles.map((f, i) => `
        <div class="relative">
            <img src="${URL.createObjectURL(f)}" class="w-16 h-16 object-cover rounded-xl border border-slate-200">
            <button type="button" onclick="removeDelImage(${i})" class="absolute -top-1.5 -right-1.5 w-5 h-5 rounded-full bg-rose-600 text-white text-[10px] flex items-center justify-center shadow"><i class="fa-solid fa-xmark"></i></button>
        </div>`).join('') +
        `<span class="self-center text-[11px] font-bold text-slate-500">${selectedDelFiles.length}/${MAX_IMAGES} ảnh</span>`;
}

/* Mở form thì xóa ảnh cũ */
const _openDeleteRequestOriginal = openDeleteRequestModal;
openDeleteRequestModal = function (id) {
    selectedDelFiles = [];
    renderDelPreview();
    _openDeleteRequestOriginal(id);
};

/* Gửi yêu cầu xóa: gửi tất cả ảnh đã chọn */
async function handleDeleteRequestSubmit(e) {
    e.preventDefault();
    const fd = new FormData();
    fd.append('product_id', document.getElementById('del-product-id').value);
    fd.append('requester_name', document.getElementById('del-name').value.trim());
    fd.append('requester_phone', document.getElementById('del-phone').value.trim());
    fd.append('requester_email', document.getElementById('del-email').value.trim());
    fd.append('proof_info', document.getElementById('del-proof').value.trim());
    fd.append('reason', document.getElementById('del-reason').value.trim());
    selectedDelFiles.forEach(f => fd.append('proof_image[]', f));
    try {
        const res = await fetch('api_extra.php?action=delete_request_add', { method: 'POST', body: fd });
        const j = await res.json();
        if (j.status !== 'success') { showToast(j.message || 'Gửi yêu cầu thất bại!', 'error'); return; }
        closeDeleteRequestModal();
        selectedDelFiles = [];
        renderDelPreview();
        await loadExtraInfo();
        renderProducerTable();
        showToast('Đã gửi yêu cầu xóa! Quản Trị Viên sẽ xác minh và phản hồi.');
    } catch (err) { showToast('Không kết nối được máy chủ!', 'error'); }
}
</script>
</body>
</html>