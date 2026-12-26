@extends('document')
@section('content')
@section('title' , 'خانه')



<main class="w-full flex flex-col gap-25 justify-start items-center ">
    <!-- hero -->
    <section class="w-full h-dvh relative">

        <div class="w-full h-56 max-[500px]:h-51 absolute bottom-18 right-0 flex  justify-center items-center z-5 max-lg:overflow-x-auto snap-x-snap-mandatory scroll-smooth [scrollbar-width:none] cursor-grab">

            <div id="scroller_status" class="max-lg:min-w-full h-full flex lg:gap-4 lg:justify-center items-center max-lg:overflow-x-auto max-lg:snap-x max-lg:snap-mandatory max-lg:scroll-smooth max-lg:[scrollbar-width:none]">

                <!-- Slide 1 -->
                <div onclick="bottom_hero_vidio(0)" class="lg:w-135 max-lg:min-w-9/10 h-full overflow-x-hidden rounded-xl drap_x_hero transition_speed max-lg:flex-[0_0_100%] lg:flex-none snap-start snap-always">

                    <div class="lg:w-135 max-lg:w-full h-full bg-white/80 transition_speed rounded-xl flex gap-3 items-center">

                        <div class="w-33/100 h-full flex flex-col justify-center items-center relative transition_speed">
                            <span class="text-lg font-bold text-[#00283c] mb-4 invisible opacity-0 absolute top-3 z-2 transition-all duration-150 max-lg:hidden">پرو مستر</span>
                            <img src="{{asset('assets/img/BN0261-51E_Catalog.webp')}}" alt="" class="max-w-full transition_speed h-82/100">
                        </div>

                        <div class="w-59/100 h-full flex flex-col sm:gap-1.5 gap-1 justify-center">
                            <h3 class="text-xl max-sm:text-lg font-bold text-[#00283c]">پرو مستر</h3>
                            <span class="text-sm max-sm:text-xs text-[#222733] sm:mb-3 mb-2">Eco-Drive</span>
                            <p class="max-sm:text-sm font-normal text-[#00283c]">با نور کار می‌کند و برای ماجراجویی ساخته شده است، هر کجا که سفر شما را ببرد</p>
                            <a href="" class="w-9/12 py-2 bg-[#C71D35] text-sm max-sm:text-xs text-white font-bold flex justify-center items-center sm:mt-3 mt-2">الان بخرید</a>
                        </div>

                    </div>
                </div>

                <!-- Slide 2 -->
                <div onclick="bottom_hero_vidio(1)" class="lg:w-35 max-lg:min-w-9/10 h-full overflow-x-hidden rounded-xl drap_x_hero transition_speed max-lg:flex-[0_0_100%] lg:flex-none snap-start snap-always">

                    <div class="lg:w-135 max-lg:w-full h-full bg-white/80 transition_speed rounded-xl flex gap-3 items-center">

                        <div class="lg:w-35 max-lg:w-33/100 h-full flex flex-col justify-center items-center">
                            <span class="text-lg font-bold text-[#00283c] mb-4 transition-all duration-150 max-lg:hidden">پرو مستر</span>
                            <img src="{{asset('assets/img/BN0261-51E_Catalog.webp')}}" alt="" class="max-w-full transition_speed h-70/100 max-lg:h-82/100">
                        </div>

                        <div class="w-59/100 h-full flex flex-col gap-1.5 justify-center">
                            <h3 class="text-xl max-sm:text-lg font-bold text-[#00283c]">پرو مستر</h3>
                            <span class="text-sm max-sm:text-xs text-[#222733] mb-3">Eco-Drive</span>
                            <p class="max-sm:text-sm font-normal text-[#00283c]">با نور کار می‌کند و برای ماجراجویی ساخته شده است، هر کجا که سفر شما را ببرد</p>
                            <a href="" class="w-9/12 py-2 bg-[#C71D35] text-sm max-sm:text-xs text-white font-bold flex justify-center items-center mt-3">الان بخرید</a>
                        </div>

                    </div>
                </div>

                <!-- Slide 3 -->
                <div onclick="bottom_hero_vidio(2)" class="lg:w-35 max-lg:min-w-9/10 h-full overflow-x-hidden rounded-xl drap_x_hero transition_speed max-lg:flex-[0_0_100%] lg:flex-none snap-start snap-always">

                    <div class="lg:w-135 max-lg:w-full h-full bg-white/80 transition_speed rounded-xl flex gap-3 items-center">

                        <div class="lg:w-35 max-lg:w-33/100 h-full flex flex-col justify-center items-center">
                            <span class="text-lg font-bold text-[#00283c] mb-4 transition-all duration-150 max-lg:hidden">پرو مستر</span>
                            <img src="{{asset('assets/img/BN0261-51E_Catalog.webp')}}" alt="" class="max-w-full transition_speed h-70/100 max-lg:h-82/100">
                        </div>

                        <div class="w-59/100 h-full flex flex-col gap-1.5 justify-center">
                            <h3 class="text-xl max-sm:text-lg font-bold text-[#00283c]">پرو مستر</h3>
                            <span class="text-sm max-sm:text-xs text-[#222733] mb-3">Eco-Drive</span>
                            <p class="max-sm:text-sm font-normal text-[#00283c]">با نور کار می‌کند و برای ماجراجویی ساخته شده است، هر کجا که سفر شما را ببرد</p>
                            <a href="" class="w-9/12 py-2 bg-[#C71D35] text-sm max-sm:text-xs text-white font-bold flex justify-center items-center mt-3">الان بخرید</a>
                        </div>
                    </div>
                </div>

                <!-- Slide 4 -->
                <div onclick="bottom_hero_vidio(3)" class="lg:w-35 max-lg:min-w-9/10 h-full overflow-x-hidden rounded-xl drap_x_hero transition_speed max-lg:flex-[0_0_100%] lg:flex-none snap-start snap-always">

                    <div class="lg:w-135 max-lg:w-full h-full bg-white/80 transition_speed rounded-xl flex gap-3 items-center">

                        <div class="lg:w-35 max-lg:w-33/100 h-full flex flex-col justify-center items-center">
                            <span class="text-lg font-bold text-[#00283c] mb-4 transition-all duration-150 max-lg:hidden">پرو مستر</span>
                            <img src="{{asset('assets/img/BN0261-51E_Catalog.webp')}}" alt="" class="max-w-full transition_speed h-70/100 max-lg:h-82/100">
                        </div>

                        <div class="w-59/100 h-full flex flex-col gap-1.5 justify-center">
                            <h3 class="text-xl max-sm:text-lg font-bold text-[#00283c]">پرو مستر</h3>
                            <span class="text-sm max-sm:text-xs text-[#222733] mb-3">Eco-Drive</span>
                            <p class="max-sm:text-sm font-normal text-[#00283c]">با نور کار می‌کند و برای ماجراجویی ساخته شده است، هر کجا که سفر شما را ببرد</p>
                            <a href="" class="w-9/12 py-2 bg-[#C71D35] text-sm max-sm:text-xs text-white font-bold flex justify-center items-center mt-3">الان بخرید</a>
                        </div>

                    </div>
                </div>

            </div>



        </div>
        <div class="max-w-full h-full overflow-x-hidden flex items-start">
            <div class="min-w-full h-full flex items-center justify-start hero_video transition-all duration-300 max-md:hidden">
                <video src="{{asset('assets/video/pc_1.mp4')}}" class="min-w-full h-full object-cover" disablepictureinpicture muted playsinline loop autoplay></video>
                <video src="{{asset('assets/video/pc_2.mp4')}}" class="min-w-full h-full object-cover" disablepictureinpicture muted playsinline loop autoplay></video>
                <video src="{{asset('assets/video/pc_3.mp4')}}" class="min-w-full h-full object-cover" disablepictureinpicture muted playsinline loop autoplay></video>
                <video src="{{asset('assets/video/pc_4.mp4')}}" class="min-w-full h-full object-cover" disablepictureinpicture muted playsinline loop autoplay></video>
            </div>
            <div class="min-w-full h-full flex items-center justify-start hero_video_mobile transition-all duration-300 md:hidden">
                <video src="{{asset('assets/video/mobile_1.mp4')}}" class="min-w-full h-full object-cover" disablepictureinpicture muted playsinline loop autoplay></video>
                <video src="{{asset('assets/video/mobile_2.mp4')}}" class="min-w-full h-full object-cover" disablepictureinpicture muted playsinline loop autoplay></video>
                <video src="{{asset('assets/video/mobile_3.mp4')}}" class="min-w-full h-full object-cover" disablepictureinpicture muted playsinline loop autoplay></video>
                <video src="{{asset('assets/video/mobile_4.mp4')}}" class="min-w-full h-full object-cover" disablepictureinpicture muted playsinline loop autoplay></video>
            </div>
        </div>
    </section>

    <!-- hero -->
    <!-- products -->
    <section class="w-10/12 flex flex-col gap-4 justify-center items-center">
        <ul class="w-full flex sm:gap-6 gap-3 justify-center items-center overflow-x-auto pb-2">
            <li class="text-nowrap text-lg max-lg:text-sm max-sm:text-sm font-bold text-[#00283c] border-b-2 border-[#00283c] px-0.5">ساعت های نقره</li>
            <li class="text-nowrap text-lg max-lg:text-sm max-sm:text-sm font-bold text-[#00283c]  px-0.5">ساعت های نقره</li>
            <li class="text-nowrap text-lg max-lg:text-sm max-sm:text-sm font-bold text-[#00283c] px-0.5">ساعت های نقره</li>
            <li class="text-nowrap text-lg max-lg:text-sm max-sm:text-sm font-bold text-[#00283c] px-0.5">ساعت های نقره</li>
            <li class="text-nowrap text-lg max-lg:text-sm max-sm:text-sm font-bold text-[#00283c] px-0.5">ساعت های نقره</li>
            <li class="text-nowrap text-lg max-lg:text-sm max-sm:text-sm font-bold text-[#00283c] px-0.5">ساعت های نقره</li>
            <li class="text-nowrap text-lg max-lg:text-sm max-sm:text-sm font-bold text-[#00283c] px-0.5">ساعت های نقره</li>
            <li class="text-nowrap text-lg max-lg:text-sm max-sm:text-sm font-bold text-[#00283c] px-0.5">ساعت های نقره</li>
        </ul>
        <div class="w-full h-150 flex gap-4 justify-start items-start overflow-x-auto [scrollbar-width:none]">
            <div class="xl:min-w-24/100 xl:max-w-24/100 lg:min-w-33/100 lg:max-w-33/100 sm:min-w-49/100 sm:max-w-49/100 min-w-full max-w-full h-full flex flex-col group">
                <div class="max-w-full h-8/12 bg-[#ECECEC] flex items-center relative overflow-hidden">
                    <a href="#" class="max-w-full flex items-center overflow-x-auto snap-x snap-mandatory scroll-smooth [scrollbar-width:none]  scroll_gallery_pro">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none" draggable="false" id="img_prodct">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                    </a>
                    <div class="size-7 bg-white absolute right-1 flex justify-center items-center z-2 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('prev' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M273 239c9.4 9.4 9.4 24.6 0 33.9L113 433c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l143-143L79 113c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0L273 239z" />
                        </svg>
                    </div>
                    <div class="size-7 bg-white absolute left-1 flex justify-center items-center z-2 -translate-x-[120%] group-hover:-translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('next' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z" />
                        </svg>
                    </div>
                    <div class="w-8 hover:w-35 transition_speed overflow-x-hidden p-2 bg-white rounded-sm flex justify-start items-center gap-2 absolute bottom-4 right-1 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="min-w-4 h-4">
                            <path d="M144 128v64H304V128c0-44.2-35.8-80-80-80s-80 35.8-80 80zM96 192V128C96 57.3 153.3 0 224 0s128 57.3 128 128v64h32c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H96zM48 256V448c0 8.8 7.2 16 16 16H384c8.8 0 16-7.2 16-16V256c0-8.8-7.2-16-16-16H64c-8.8 0-16 7.2-16 16z" />
                        </svg>

                        <span class="w-25 text-xs font-bold text-nowrap">افزودن به سبد خرید</span>

                    </div>
                </div>
                <div class="w-full h-0 group-hover:h-10 transition_speed overflow-y-hidden  flex gap-1 items-start overflow-x-auto [scrollbar-width:none]">
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-5-87-7-514908-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>


                </div>
                <div class="w-full flex flex-col items-start gap-2 pt-4 pl-2">
                    <h5 class="max-w-full truncate sm:text-sm text-xs font-bold">مستر پرو فوق حرفه ای</h5>
                    <p class="sm:text-sm text-xs text-[#666666]">44 میلی متر ،ساعتی اتوماتک ،با جنس استیل ضد زنگ ،سه موتور مشغول</p>
                    <span class="sm:text-sm text-xs text-[#666666] font-bold">4,000,000,000 تومان</span>
                    <!-- <span class="text-sm  font-bold border-b-1">خرید</span> -->
                    <a href="{{url('product/single/1')}}" class="flex items-center gap-3 py-1 border-b-1 border-[#d2d2d2] relative text-sm font-bold lg:-translate-y-5 lg:invisible lg:opacity-0 group-hover:-translate-y-0 group-hover:visible group-hover:opacity-100 transition_speed">

                        <span>خرید</span>
                        <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>

                    </a>
                </div>
            </div>
            <div class="xl:min-w-24/100 xl:max-w-24/100 lg:min-w-33/100 lg:max-w-33/100 sm:min-w-49/100 sm:max-w-49/100 min-w-full max-w-full h-full flex flex-col group">
                <div class="max-w-full h-8/12 bg-[#ECECEC] flex items-center relative overflow-hidden">
                    <a href="#" class="max-w-full flex items-center overflow-x-auto snap-x snap-mandatory scroll-smooth [scrollbar-width:none]  scroll_gallery_pro">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none" draggable="false" id="img_prodct">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                    </a>
                    <div class="size-7 bg-white absolute right-1 flex justify-center items-center z-2 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('prev' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M273 239c9.4 9.4 9.4 24.6 0 33.9L113 433c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l143-143L79 113c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0L273 239z" />
                        </svg>
                    </div>
                    <div class="size-7 bg-white absolute left-1 flex justify-center items-center z-2 -translate-x-[120%] group-hover:-translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('next' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z" />
                        </svg>
                    </div>
                    <div class="w-8 hover:w-35 transition_speed overflow-x-hidden p-2 bg-white rounded-sm flex justify-start items-center gap-2 absolute bottom-4 right-1 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="min-w-4 h-4">
                            <path d="M144 128v64H304V128c0-44.2-35.8-80-80-80s-80 35.8-80 80zM96 192V128C96 57.3 153.3 0 224 0s128 57.3 128 128v64h32c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H96zM48 256V448c0 8.8 7.2 16 16 16H384c8.8 0 16-7.2 16-16V256c0-8.8-7.2-16-16-16H64c-8.8 0-16 7.2-16 16z" />
                        </svg>

                        <span class="w-25 text-xs font-bold text-nowrap">افزودن به سبد خرید</span>

                    </div>
                </div>
                <div class="w-full h-0 group-hover:h-10 transition_speed overflow-y-hidden  flex gap-1 items-start overflow-x-auto [scrollbar-width:none]">
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-5-87-7-514908-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>


                </div>
                <div class="w-full flex flex-col items-start gap-2 pt-4 pl-2">
                    <h5 class="max-w-full truncate sm:text-sm text-xs font-bold">مستر پرو فوق حرفه ای</h5>
                    <p class="sm:text-sm text-xs text-[#666666]">44 میلی متر ،ساعتی اتوماتک ،با جنس استیل ضد زنگ ،سه موتور مشغول</p>
                    <span class="sm:text-sm text-xs text-[#666666] font-bold">4,000,000,000 تومان</span>
                    <!-- <span class="text-sm  font-bold border-b-1">خرید</span> -->
                    <a href="{{url('product/single/1')}}" class="flex items-center gap-3 py-1 border-b-1 border-[#d2d2d2] relative text-sm font-bold lg:-translate-y-5 lg:invisible lg:opacity-0 group-hover:-translate-y-0 group-hover:visible group-hover:opacity-100 transition_speed">

                        <span>خرید</span>
                        <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>

                    </a>
                </div>
            </div>
            <div class="xl:min-w-24/100 xl:max-w-24/100 lg:min-w-33/100 lg:max-w-33/100 sm:min-w-49/100 sm:max-w-49/100 min-w-full max-w-full h-full flex flex-col group">
                <div class="max-w-full h-8/12 bg-[#ECECEC] flex items-center relative overflow-hidden">
                    <a href="#" class="max-w-full flex items-center overflow-x-auto snap-x snap-mandatory scroll-smooth [scrollbar-width:none]  scroll_gallery_pro">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none" draggable="false" id="img_prodct">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                    </a>
                    <div class="size-7 bg-white absolute right-1 flex justify-center items-center z-2 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('prev' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M273 239c9.4 9.4 9.4 24.6 0 33.9L113 433c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l143-143L79 113c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0L273 239z" />
                        </svg>
                    </div>
                    <div class="size-7 bg-white absolute left-1 flex justify-center items-center z-2 -translate-x-[120%] group-hover:-translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('next' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z" />
                        </svg>
                    </div>
                    <div class="w-8 hover:w-35 transition_speed overflow-x-hidden p-2 bg-white rounded-sm flex justify-start items-center gap-2 absolute bottom-4 right-1 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="min-w-4 h-4">
                            <path d="M144 128v64H304V128c0-44.2-35.8-80-80-80s-80 35.8-80 80zM96 192V128C96 57.3 153.3 0 224 0s128 57.3 128 128v64h32c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H96zM48 256V448c0 8.8 7.2 16 16 16H384c8.8 0 16-7.2 16-16V256c0-8.8-7.2-16-16-16H64c-8.8 0-16 7.2-16 16z" />
                        </svg>

                        <span class="w-25 text-xs font-bold text-nowrap">افزودن به سبد خرید</span>

                    </div>
                </div>
                <div class="w-full h-0 group-hover:h-10 transition_speed overflow-y-hidden  flex gap-1 items-start overflow-x-auto [scrollbar-width:none]">
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-5-87-7-514908-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>


                </div>
                <div class="w-full flex flex-col items-start gap-2 pt-4 pl-2">
                    <h5 class="max-w-full truncate sm:text-sm text-xs font-bold">مستر پرو فوق حرفه ای</h5>
                    <p class="sm:text-sm text-xs text-[#666666]">44 میلی متر ،ساعتی اتوماتک ،با جنس استیل ضد زنگ ،سه موتور مشغول</p>
                    <span class="sm:text-sm text-xs text-[#666666] font-bold">4,000,000,000 تومان</span>
                    <!-- <span class="text-sm  font-bold border-b-1">خرید</span> -->
                    <a href="{{url('product/single/1')}}" class="flex items-center gap-3 py-1 border-b-1 border-[#d2d2d2] relative text-sm font-bold lg:-translate-y-5 lg:invisible lg:opacity-0 group-hover:-translate-y-0 group-hover:visible group-hover:opacity-100 transition_speed">

                        <span>خرید</span>
                        <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>

                    </a>
                </div>
            </div>
            <div class="xl:min-w-24/100 xl:max-w-24/100 lg:min-w-33/100 lg:max-w-33/100 sm:min-w-49/100 sm:max-w-49/100 min-w-full max-w-full h-full flex flex-col group">
                <div class="max-w-full h-8/12 bg-[#ECECEC] flex items-center relative overflow-hidden">
                    <a href="#" class="max-w-full flex items-center overflow-x-auto snap-x snap-mandatory scroll-smooth [scrollbar-width:none]  scroll_gallery_pro">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none" draggable="false" id="img_prodct">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                    </a>
                    <div class="size-7 bg-white absolute right-1 flex justify-center items-center z-2 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('prev' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M273 239c9.4 9.4 9.4 24.6 0 33.9L113 433c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l143-143L79 113c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0L273 239z" />
                        </svg>
                    </div>
                    <div class="size-7 bg-white absolute left-1 flex justify-center items-center z-2 -translate-x-[120%] group-hover:-translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('next' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z" />
                        </svg>
                    </div>
                    <div class="w-8 hover:w-35 transition_speed overflow-x-hidden p-2 bg-white rounded-sm flex justify-start items-center gap-2 absolute bottom-4 right-1 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="min-w-4 h-4">
                            <path d="M144 128v64H304V128c0-44.2-35.8-80-80-80s-80 35.8-80 80zM96 192V128C96 57.3 153.3 0 224 0s128 57.3 128 128v64h32c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H96zM48 256V448c0 8.8 7.2 16 16 16H384c8.8 0 16-7.2 16-16V256c0-8.8-7.2-16-16-16H64c-8.8 0-16 7.2-16 16z" />
                        </svg>

                        <span class="w-25 text-xs font-bold text-nowrap">افزودن به سبد خرید</span>

                    </div>
                </div>
                <div class="w-full h-0 group-hover:h-10 transition_speed overflow-y-hidden  flex gap-1 items-start overflow-x-auto [scrollbar-width:none]">
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-5-87-7-514908-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>


                </div>
                <div class="w-full flex flex-col items-start gap-2 pt-4 pl-2">
                    <h5 class="max-w-full truncate sm:text-sm text-xs font-bold">مستر پرو فوق حرفه ای</h5>
                    <p class="sm:text-sm text-xs text-[#666666]">44 میلی متر ،ساعتی اتوماتک ،با جنس استیل ضد زنگ ،سه موتور مشغول</p>
                    <span class="sm:text-sm text-xs text-[#666666] font-bold">4,000,000,000 تومان</span>
                    <!-- <span class="text-sm  font-bold border-b-1">خرید</span> -->
                    <a href="{{url('product/single/1')}}" class="flex items-center gap-3 py-1 border-b-1 border-[#d2d2d2] relative text-sm font-bold lg:-translate-y-5 lg:invisible lg:opacity-0 group-hover:-translate-y-0 group-hover:visible group-hover:opacity-100 transition_speed">

                        <span>خرید</span>
                        <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>

                    </a>
                </div>
            </div>
            <div class="xl:min-w-24/100 xl:max-w-24/100 lg:min-w-33/100 lg:max-w-33/100 sm:min-w-49/100 sm:max-w-49/100 min-w-full max-w-full h-full flex flex-col group">
                <div class="max-w-full h-8/12 bg-[#ECECEC] flex items-center relative overflow-hidden">
                    <a href="#" class="max-w-full flex items-center overflow-x-auto snap-x snap-mandatory scroll-smooth [scrollbar-width:none]  scroll_gallery_pro">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none" draggable="false" id="img_prodct">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                    </a>
                    <div class="size-7 bg-white absolute right-1 flex justify-center items-center z-2 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('prev' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M273 239c9.4 9.4 9.4 24.6 0 33.9L113 433c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l143-143L79 113c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0L273 239z" />
                        </svg>
                    </div>
                    <div class="size-7 bg-white absolute left-1 flex justify-center items-center z-2 -translate-x-[120%] group-hover:-translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('next' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z" />
                        </svg>
                    </div>
                    <div class="w-8 hover:w-35 transition_speed overflow-x-hidden p-2 bg-white rounded-sm flex justify-start items-center gap-2 absolute bottom-4 right-1 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="min-w-4 h-4">
                            <path d="M144 128v64H304V128c0-44.2-35.8-80-80-80s-80 35.8-80 80zM96 192V128C96 57.3 153.3 0 224 0s128 57.3 128 128v64h32c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H96zM48 256V448c0 8.8 7.2 16 16 16H384c8.8 0 16-7.2 16-16V256c0-8.8-7.2-16-16-16H64c-8.8 0-16 7.2-16 16z" />
                        </svg>

                        <span class="w-25 text-xs font-bold text-nowrap">افزودن به سبد خرید</span>

                    </div>
                </div>
                <div class="w-full h-0 group-hover:h-10 transition_speed overflow-y-hidden  flex gap-1 items-start overflow-x-auto [scrollbar-width:none]">
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-5-87-7-514908-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>


                </div>
                <div class="w-full flex flex-col items-start gap-2 pt-4 pl-2">
                    <h5 class="max-w-full truncate sm:text-sm text-xs font-bold">مستر پرو فوق حرفه ای</h5>
                    <p class="sm:text-sm text-xs text-[#666666]">44 میلی متر ،ساعتی اتوماتک ،با جنس استیل ضد زنگ ،سه موتور مشغول</p>
                    <span class="sm:text-sm text-xs text-[#666666] font-bold">4,000,000,000 تومان</span>
                    <!-- <span class="text-sm  font-bold border-b-1">خرید</span> -->
                    <a href="{{url('product/single/1')}}" class="flex items-center gap-3 py-1 border-b-1 border-[#d2d2d2] relative text-sm font-bold lg:-translate-y-5 lg:invisible lg:opacity-0 group-hover:-translate-y-0 group-hover:visible group-hover:opacity-100 transition_speed">

                        <span>خرید</span>
                        <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>

                    </a>
                </div>
            </div>
            <div class="xl:min-w-24/100 xl:max-w-24/100 lg:min-w-33/100 lg:max-w-33/100 sm:min-w-49/100 sm:max-w-49/100 min-w-full max-w-full h-full flex flex-col group">
                <div class="max-w-full h-8/12 bg-[#ECECEC] flex items-center relative overflow-hidden">
                    <a href="#" class="max-w-full flex items-center overflow-x-auto snap-x snap-mandatory scroll-smooth [scrollbar-width:none]  scroll_gallery_pro">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none" draggable="false" id="img_prodct">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                    </a>
                    <div class="size-7 bg-white absolute right-1 flex justify-center items-center z-2 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('prev' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M273 239c9.4 9.4 9.4 24.6 0 33.9L113 433c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l143-143L79 113c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0L273 239z" />
                        </svg>
                    </div>
                    <div class="size-7 bg-white absolute left-1 flex justify-center items-center z-2 -translate-x-[120%] group-hover:-translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('next' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z" />
                        </svg>
                    </div>
                    <div class="w-8 hover:w-35 transition_speed overflow-x-hidden p-2 bg-white rounded-sm flex justify-start items-center gap-2 absolute bottom-4 right-1 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="min-w-4 h-4">
                            <path d="M144 128v64H304V128c0-44.2-35.8-80-80-80s-80 35.8-80 80zM96 192V128C96 57.3 153.3 0 224 0s128 57.3 128 128v64h32c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H96zM48 256V448c0 8.8 7.2 16 16 16H384c8.8 0 16-7.2 16-16V256c0-8.8-7.2-16-16-16H64c-8.8 0-16 7.2-16 16z" />
                        </svg>

                        <span class="w-25 text-xs font-bold text-nowrap">افزودن به سبد خرید</span>

                    </div>
                </div>
                <div class="w-full h-0 group-hover:h-10 transition_speed overflow-y-hidden  flex gap-1 items-start overflow-x-auto [scrollbar-width:none]">
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-5-87-7-514908-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>


                </div>
                <div class="w-full flex flex-col items-start gap-2 pt-4 pl-2">
                    <h5 class="max-w-full truncate sm:text-sm text-xs font-bold">مستر پرو فوق حرفه ای</h5>
                    <p class="sm:text-sm text-xs text-[#666666]">44 میلی متر ،ساعتی اتوماتک ،با جنس استیل ضد زنگ ،سه موتور مشغول</p>
                    <span class="sm:text-sm text-xs text-[#666666] font-bold">4,000,000,000 تومان</span>
                    <!-- <span class="text-sm  font-bold border-b-1">خرید</span> -->
                    <a href="{{url('product/single/1')}}" class="flex items-center gap-3 py-1 border-b-1 border-[#d2d2d2] relative text-sm font-bold lg:-translate-y-5 lg:invisible lg:opacity-0 group-hover:-translate-y-0 group-hover:visible group-hover:opacity-100 transition_speed">

                        <span>خرید</span>
                        <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>

                    </a>
                </div>
            </div>
            <div class="xl:min-w-24/100 xl:max-w-24/100 lg:min-w-33/100 lg:max-w-33/100 sm:min-w-49/100 sm:max-w-49/100 min-w-full max-w-full h-full flex flex-col group">
                <div class="max-w-full h-8/12 bg-[#ECECEC] flex items-center relative overflow-hidden">
                    <a href="#" class="max-w-full flex items-center overflow-x-auto snap-x snap-mandatory scroll-smooth [scrollbar-width:none]  scroll_gallery_pro">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none" draggable="false" id="img_prodct">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                    </a>
                    <div class="size-7 bg-white absolute right-1 flex justify-center items-center z-2 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('prev' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M273 239c9.4 9.4 9.4 24.6 0 33.9L113 433c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l143-143L79 113c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0L273 239z" />
                        </svg>
                    </div>
                    <div class="size-7 bg-white absolute left-1 flex justify-center items-center z-2 -translate-x-[120%] group-hover:-translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('next' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z" />
                        </svg>
                    </div>
                    <div class="w-8 hover:w-35 transition_speed overflow-x-hidden p-2 bg-white rounded-sm flex justify-start items-center gap-2 absolute bottom-4 right-1 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="min-w-4 h-4">
                            <path d="M144 128v64H304V128c0-44.2-35.8-80-80-80s-80 35.8-80 80zM96 192V128C96 57.3 153.3 0 224 0s128 57.3 128 128v64h32c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H96zM48 256V448c0 8.8 7.2 16 16 16H384c8.8 0 16-7.2 16-16V256c0-8.8-7.2-16-16-16H64c-8.8 0-16 7.2-16 16z" />
                        </svg>

                        <span class="w-25 text-xs font-bold text-nowrap">افزودن به سبد خرید</span>

                    </div>
                </div>
                <div class="w-full h-0 group-hover:h-10 transition_speed overflow-y-hidden  flex gap-1 items-start overflow-x-auto [scrollbar-width:none]">
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-5-87-7-514908-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>


                </div>
                <div class="w-full flex flex-col items-start gap-2 pt-4 pl-2">
                    <h5 class="max-w-full truncate sm:text-sm text-xs font-bold">مستر پرو فوق حرفه ای</h5>
                    <p class="sm:text-sm text-xs text-[#666666]">44 میلی متر ،ساعتی اتوماتک ،با جنس استیل ضد زنگ ،سه موتور مشغول</p>
                    <span class="sm:text-sm text-xs text-[#666666] font-bold">4,000,000,000 تومان</span>
                    <!-- <span class="text-sm  font-bold border-b-1">خرید</span> -->
                    <a href="{{url('product/single/1')}}" class="flex items-center gap-3 py-1 border-b-1 border-[#d2d2d2] relative text-sm font-bold lg:-translate-y-5 lg:invisible lg:opacity-0 group-hover:-translate-y-0 group-hover:visible group-hover:opacity-100 transition_speed">

                        <span>خرید</span>
                        <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>

                    </a>
                </div>
            </div>
            <div class="xl:min-w-24/100 xl:max-w-24/100 lg:min-w-33/100 lg:max-w-33/100 sm:min-w-49/100 sm:max-w-49/100 min-w-full max-w-full h-full flex flex-col group">
                <div class="max-w-full h-8/12 bg-[#ECECEC] flex items-center relative overflow-hidden">
                    <a href="#" class="max-w-full flex items-center overflow-x-auto snap-x snap-mandatory scroll-smooth [scrollbar-width:none]  scroll_gallery_pro">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none" draggable="false" id="img_prodct">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                    </a>
                    <div class="size-7 bg-white absolute right-1 flex justify-center items-center z-2 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('prev' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M273 239c9.4 9.4 9.4 24.6 0 33.9L113 433c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l143-143L79 113c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0L273 239z" />
                        </svg>
                    </div>
                    <div class="size-7 bg-white absolute left-1 flex justify-center items-center z-2 -translate-x-[120%] group-hover:-translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('next' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z" />
                        </svg>
                    </div>
                    <div class="w-8 hover:w-35 transition_speed overflow-x-hidden p-2 bg-white rounded-sm flex justify-start items-center gap-2 absolute bottom-4 right-1 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="min-w-4 h-4">
                            <path d="M144 128v64H304V128c0-44.2-35.8-80-80-80s-80 35.8-80 80zM96 192V128C96 57.3 153.3 0 224 0s128 57.3 128 128v64h32c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H96zM48 256V448c0 8.8 7.2 16 16 16H384c8.8 0 16-7.2 16-16V256c0-8.8-7.2-16-16-16H64c-8.8 0-16 7.2-16 16z" />
                        </svg>

                        <span class="w-25 text-xs font-bold text-nowrap">افزودن به سبد خرید</span>

                    </div>
                </div>
                <div class="w-full h-0 group-hover:h-10 transition_speed overflow-y-hidden  flex gap-1 items-start overflow-x-auto [scrollbar-width:none]">
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-5-87-7-514908-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>


                </div>
                <div class="w-full flex flex-col items-start gap-2 pt-4 pl-2">
                    <h5 class="max-w-full truncate sm:text-sm text-xs font-bold">مستر پرو فوق حرفه ای</h5>
                    <p class="sm:text-sm text-xs text-[#666666]">44 میلی متر ،ساعتی اتوماتک ،با جنس استیل ضد زنگ ،سه موتور مشغول</p>
                    <span class="sm:text-sm text-xs text-[#666666] font-bold">4,000,000,000 تومان</span>
                    <!-- <span class="text-sm  font-bold border-b-1">خرید</span> -->
                    <a href="{{url('product/single/1')}}" class="flex items-center gap-3 py-1 border-b-1 border-[#d2d2d2] relative text-sm font-bold lg:-translate-y-5 lg:invisible lg:opacity-0 group-hover:-translate-y-0 group-hover:visible group-hover:opacity-100 transition_speed">

                        <span>خرید</span>
                        <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>

                    </a>
                </div>
            </div>
            <div class="xl:min-w-24/100 xl:max-w-24/100 lg:min-w-33/100 lg:max-w-33/100 sm:min-w-49/100 sm:max-w-49/100 min-w-full max-w-full h-full flex flex-col group">
                <div class="max-w-full h-8/12 bg-[#ECECEC] flex items-center relative overflow-hidden">
                    <a href="#" class="max-w-full flex items-center overflow-x-auto snap-x snap-mandatory scroll-smooth [scrollbar-width:none]  scroll_gallery_pro">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none" draggable="false" id="img_prodct">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                    </a>
                    <div class="size-7 bg-white absolute right-1 flex justify-center items-center z-2 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('prev' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M273 239c9.4 9.4 9.4 24.6 0 33.9L113 433c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l143-143L79 113c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0L273 239z" />
                        </svg>
                    </div>
                    <div class="size-7 bg-white absolute left-1 flex justify-center items-center z-2 -translate-x-[120%] group-hover:-translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('next' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z" />
                        </svg>
                    </div>
                    <div class="w-8 hover:w-35 transition_speed overflow-x-hidden p-2 bg-white rounded-sm flex justify-start items-center gap-2 absolute bottom-4 right-1 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="min-w-4 h-4">
                            <path d="M144 128v64H304V128c0-44.2-35.8-80-80-80s-80 35.8-80 80zM96 192V128C96 57.3 153.3 0 224 0s128 57.3 128 128v64h32c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H96zM48 256V448c0 8.8 7.2 16 16 16H384c8.8 0 16-7.2 16-16V256c0-8.8-7.2-16-16-16H64c-8.8 0-16 7.2-16 16z" />
                        </svg>

                        <span class="w-25 text-xs font-bold text-nowrap">افزودن به سبد خرید</span>

                    </div>
                </div>
                <div class="w-full h-0 group-hover:h-10 transition_speed overflow-y-hidden  flex gap-1 items-start overflow-x-auto [scrollbar-width:none]">
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-5-87-7-514908-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>


                </div>
                <div class="w-full flex flex-col items-start gap-2 pt-4 pl-2">
                    <h5 class="max-w-full truncate sm:text-sm text-xs font-bold">مستر پرو فوق حرفه ای</h5>
                    <p class="sm:text-sm text-xs text-[#666666]">44 میلی متر ،ساعتی اتوماتک ،با جنس استیل ضد زنگ ،سه موتور مشغول</p>
                    <span class="sm:text-sm text-xs text-[#666666] font-bold">4,000,000,000 تومان</span>
                    <!-- <span class="text-sm  font-bold border-b-1">خرید</span> -->
                    <a href="{{url('product/single/1')}}" class="flex items-center gap-3 py-1 border-b-1 border-[#d2d2d2] relative text-sm font-bold lg:-translate-y-5 lg:invisible lg:opacity-0 group-hover:-translate-y-0 group-hover:visible group-hover:opacity-100 transition_speed">

                        <span>خرید</span>
                        <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>

                    </a>
                </div>
            </div>
            <div class="xl:min-w-24/100 xl:max-w-24/100 lg:min-w-33/100 lg:max-w-33/100 sm:min-w-49/100 sm:max-w-49/100 min-w-full max-w-full h-full flex flex-col group">
                <div class="max-w-full h-8/12 bg-[#ECECEC] flex items-center relative overflow-hidden">
                    <a href="#" class="max-w-full flex items-center overflow-x-auto snap-x snap-mandatory scroll-smooth [scrollbar-width:none]  scroll_gallery_pro">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none" draggable="false" id="img_prodct">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full flex-[0_0_100%] snap-start snap-always select-none">
                    </a>
                    <div class="size-7 bg-white absolute right-1 flex justify-center items-center z-2 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('prev' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M273 239c9.4 9.4 9.4 24.6 0 33.9L113 433c-9.4 9.4-24.6 9.4-33.9 0s-9.4-24.6 0-33.9l143-143L79 113c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0L273 239z" />
                        </svg>
                    </div>
                    <div class="size-7 bg-white absolute left-1 flex justify-center items-center z-2 -translate-x-[120%] group-hover:-translate-x-0 transition_speed cursor-pointer" onclick="chenge_gallery_scrool('next' , this)">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-9/12">
                            <path d="M47 239c-9.4 9.4-9.4 24.6 0 33.9L207 433c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9L97.9 256 241 113c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0L47 239z" />
                        </svg>
                    </div>
                    <div class="w-8 hover:w-35 transition_speed overflow-x-hidden p-2 bg-white rounded-sm flex justify-start items-center gap-2 absolute bottom-4 right-1 translate-x-[120%] group-hover:translate-x-0 transition_speed cursor-pointer">

                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="min-w-4 h-4">
                            <path d="M144 128v64H304V128c0-44.2-35.8-80-80-80s-80 35.8-80 80zM96 192V128C96 57.3 153.3 0 224 0s128 57.3 128 128v64h32c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H96zM48 256V448c0 8.8 7.2 16 16 16H384c8.8 0 16-7.2 16-16V256c0-8.8-7.2-16-16-16H64c-8.8 0-16 7.2-16 16z" />
                        </svg>

                        <span class="w-25 text-xs font-bold text-nowrap">افزودن به سبد خرید</span>

                    </div>
                </div>
                <div class="w-full h-0 group-hover:h-10 transition_speed overflow-y-hidden  flex gap-1 items-start overflow-x-auto [scrollbar-width:none]">
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-5-87-7-514908-hero.avif')}}" alt="" class="size-full">
                    </div>
                    <div class="gallery_item min-w-10 max-w-10 min-h-10 max-h-10 bg-[#ECECEC] flex justify-center items-center border-1 border-[#ECECEC] hover:border-[#00283c] transition_speed rounded-sm">
                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="size-full">
                    </div>


                </div>
                <div class="w-full flex flex-col items-start gap-2 pt-4 pl-2">
                    <h5 class="max-w-full truncate sm:text-sm text-xs font-bold">مستر پرو فوق حرفه ای</h5>
                    <p class="sm:text-sm text-xs text-[#666666]">44 میلی متر ،ساعتی اتوماتک ،با جنس استیل ضد زنگ ،سه موتور مشغول</p>
                    <span class="sm:text-sm text-xs text-[#666666] font-bold">4,000,000,000 تومان</span>
                    <!-- <span class="text-sm  font-bold border-b-1">خرید</span> -->
                    <a href="{{url('product/single/1')}}" class="flex items-center gap-3 py-1 border-b-1 border-[#d2d2d2] relative text-sm font-bold lg:-translate-y-5 lg:invisible lg:opacity-0 group-hover:-translate-y-0 group-hover:visible group-hover:opacity-100 transition_speed">

                        <span>خرید</span>
                        <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>

                    </a>
                </div>
            </div>

        </div>
    </section>

    <section class="w-full sm:max-h-dvh lg:h-dvh  flex max-sm:flex-col justify-between items-center gap-2 px-2">
        <div class="sm:w-1/2 w-full max-h-full relative group overflow-hidden">
            <img src="{{asset('assets/img/hp_women-watches_jennifer_3col_d.webp')}}" alt="" class="w-full h-full object-cover group-hover:scale-102 transition_speed">
            <div class="w-full flex flex-col justify-center items-center gap-4 absolute bottom-1/12 right-0">
                <h3 class="xl:text-4xl sm:text-3xl text-2xl font-bold text-white">ساعت زنانه</h3>
                <a href="" class="relative flex items-center gap-3">
                    <div class="py-1 border-b-1 border-[#d2d2d2] relative ">
                        <span class="sm:text-sm text-xs text-white font-bold">مشاهده مجموعه</span>
                        <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-white absolute bottom-0 right-0"></span>
                    </div>
                </a>
            </div>
        </div>

        <div class="sm:w-1/2 w-full h-full relative group overflow-hidden">
            <img src="{{asset('assets/img/hp_men-watches_henry_3col_d.webp')}}" alt="" class="w-full h-full object-cover group-hover:scale-102 transition_speed">
            <div class="w-full flex flex-col justify-center items-center gap-4 absolute bottom-1/12 right-0">
                <h3 class="xl:text-4xl sm:text-3xl text-2xl font-bold text-white">ساعت مردانه</h3>
                <a href="" class="relative flex items-center gap-3">
                    <div class="py-1 border-b-1 border-[#d2d2d2] relative ">
                        <span class="sm:text-sm text-xs text-white font-bold">مشاهده مجموعه</span>
                        <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-white absolute bottom-0 right-0"></span>
                    </div>
                </a>
            </div>
        </div>


    </section>

    <section class="w-full flex flex-col sm:gap-15 gap-8">
        <div class="w-full flex flex-col items-center justify-center sm:gap-15 gap-8">
            <h3 class="lg:text-3xl sm:text-2xl text-xl font-bold">راهنمای هدایای تعطیلات</h3>
            <div class="flex justify-start items-center sm:gap-20 gap-10 font-bold max-sm:text-sm">
                <div onclick="gift_silder(0 , this)" class="capitalize text-[#1A292C] chenge_color_click transition_speed">مردانه</div>
                <div onclick="gift_silder(1 , this)" class="capitalize text-[#1A292C]/50  chenge_color_click transition_speed">زنانه</div>
            </div>
        </div>
        <div class="max-w-full h-full overflow-x-hidden flex items-start">
            <div class="min-w-full git_item_slider flex items-center transition_speed">
                <div class="min-w-full lg:h-dvh md:max-h-dvh grid md:grid-cols-[57%_41.5%] grid-cols-2 md:grid-rows-2 sm:grid-rows-[100vh_60vh] grid-rows-[50vh_auto] justify-between gap-4">
                    <div class="w-full h-full  md:col-span-1 max-md:col-span-2 md:row-span-2 max-sm:hidden">
                        <img src="{{asset('assets/img/Holiday_Image6.webp')}}" alt="" class="w-full h-full object-cover">
                    </div>
                    <div class="w-full h-full bg-[#F9F8F6] flex justify-center items-center max-md:col-span-1 max-sm:col-span-2">
                        <img src="{{asset('assets/img/NB6050-19W_Catalog.webp')}}" alt="" class="h-10/12 max-w-full object-contain">
                    </div>
                    <div class="w-full h-full flex flex-col justify-start items-start max-sm:items-center gap-6 sm:ps-6 pt-10 max-md:col-span-1 max-sm:col-span-2">
                        <h5 class="lg:text-2xl text-xl text-[#1A202C] font-bold"> هدیه برای او</h5>
                        <p class="xl:w-6/12 lg:w-9/12 w-10/12 lg:text-sm text-xs font-medium leading-6 max-sm:text-center">به او یک ساعت مچی که به طور تخصصی برای این مناسبت ساخته شده است، هدیه دهید. از طرح‌های کلاسیک گرفته تا سبک‌های مدرن مانند سری ۸، هدیه‌ای پیدا کنید که تعطیلاتش را فراموش‌نشدنی کند</p>
                        <a href="" class="lg:w-4/12 w-8/12 py-2 bg-[#C71D35] hover:bg-[#C71D35]/95 flex justify-center items-center text-white font-medium transition_speed">خرید</a>
                    </div>
                </div>
                <div class="min-w-full  lg:h-dvh md:max-h-dvh grid md:grid-cols-[57%_41.5%] grid-cols-2 md:grid-rows-2 sm:grid-rows-[100vh_60vh] grid-rows-[50vh_auto] justify-between gap-4">
                    <div class="w-full h-full  md:col-span-1 max-md:col-span-2 md:row-span-2 max-sm:hidden">
                        <img src="{{asset('assets/img/Holiday_Image6.webp')}}" alt="" class="w-full h-full object-cover">
                    </div>
                    <div class="w-full h-full bg-[#F9F8F6] flex justify-center items-center max-md:col-span-1 max-sm:col-span-2">
                        <img src="{{asset('assets/img/NB6050-19W_Catalog.webp')}}" alt="" class="h-10/12 max-w-full object-contain">
                    </div>
                    <div class="w-full h-full flex flex-col justify-start items-start max-sm:items-center gap-6 sm:ps-6 pt-10 max-md:col-span-1 max-sm:col-span-2">
                        <h5 class="lg:text-2xl text-xl text-[#1A202C] font-bold">بهترین هدیه برای او</h5>
                        <p class="xl:w-6/12 lg:w-9/12 w-10/12 lg:text-sm text-xs font-medium leading-6 max-sm:text-center">به او یک ساعت مچی که به طور تخصصی برای این مناسبت ساخته شده است، هدیه دهید. از طرح‌های کلاسیک گرفته تا سبک‌های مدرن مانند سری ۸، هدیه‌ای پیدا کنید که تعطیلاتش را فراموش‌نشدنی کند</p>
                        <a href="" class="lg:w-4/12 w-8/12 py-2 bg-[#C71D35] hover:bg-[#C71D35]/95 flex justify-center items-center text-white font-medium transition_speed">خرید</a>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <section class="lg:h-dvh lg:max-h-dvh grid md:grid-cols-[32%_66%] grid-cols-2 max-lg:grid-rows-[70vh_auto] max-md:grid-rows-[50vh_auto]   gap-4 group">




        <div class="w-full  flex flex-col max-lg:col-span-2  max-lg:order-2">
            <div class="w-full xl:h-7/12 lg:h-1/2 max-lg:h-[50vh] flex justify-center items-center row-span-1 relative overflow-hidden">
                <img src="{{asset('assets/img/BM7334-58L.webp')}}" alt="" class="h-10/12 max-w-full object-contain absolute z-2 group-hover:-translate-x-40/100  transition_speed">
                <img src="{{asset('assets/img/EW2294-53L.webp')}}" alt="" class="h-10/12 max-w-full object-contain absolute z-1 group-hover:translate-x-40/100  transition_speed">
            </div>
            <div class="w-full xl:h-5/12 h-1/2 flex flex-col justify-start  items-center gap-6 sm:ps-6 pt-10 row-span-1">
                <h5 class="lg:text-2xl text-xl text-[#1A202C] font-bold"> هدیه برای او</h5>
                <p class=" w-11/12 lg:text-sm text-xs font-medium leading-6 text-center">به او یک ساعت مچی که به طور تخصصی برای این مناسبت ساخته شده است، هدیه دهید. از طرح‌های کلاسیک گرفته تا سبک‌های مدرن مانند سری ۸، هدیه‌ای پیدا کنید که تعطیلاتش را فراموش‌نشدنی کند</p>
                <div class="w-full flex justify-center items-center gap-2">
                    <a href="" class=" w-4/12 py-2 bg-[#C71D35] hover:bg-[#C71D35]/95 flex justify-center items-center text-white font-medium transition_speed">خرید مردانه</a>
                    <a href="" class=" w-4/12 py-2 bg-[#C71D35] hover:bg-[#C71D35]/95 flex justify-center items-center text-white font-medium transition_speed">خرید زنانه</a>
                </div>
            </div>
        </div>
        <div class="w-full h-full lg:row-sapn-2 max-lg:col-span-2 max-lg:order-1">
            <img src="{{asset('assets/img/Holiday_Image4__1_.webp')}}" alt="" class="w-full h-full object-cover">
        </div>






    </section>

    <section class="w-full flex flex-col sm:gap-15 gap-8">
        <div class="w-full flex flex-col items-center justify-center sm:gap-15 gap-8">
            <h3 class="lg:text-3xl sm:text-2xl text-xl font-bold">مجموعه های لوکس</h3>
            <div class="flex justify-start items-center sm:gap-20 gap-10 font-bold max-sm:text-sm">
                <div onclick="gift_silder_luxury(0 , this)" class="capitalize text-[#1A292C] chenge_color_click_luxury transition_speed">باتری</div>
                <div onclick="gift_silder_luxury(1 , this)" class="capitalize text-[#1A292C]/50  chenge_color_click_luxury transition_speed">باتری 2</div>
            </div>
        </div>
        <div class="max-w-full h-full overflow-x-hidden flex items-start">
            <div class="min-w-full git_item_slider_luxury flex items-center transition_speed">
                <div class="min-w-full lg:h-dvh md:max-h-dvh grid md:grid-cols-[57%_41.5%] grid-cols-2 md:grid-rows-2 sm:grid-rows-[100vh_60vh] grid-rows-[50vh_auto] justify-between gap-4">
                    <div class="w-full h-full  md:col-span-1 max-md:col-span-2 md:row-span-2 max-sm:hidden">
                        <img src="{{asset('assets/img/Holiday_Image6.webp')}}" alt="" class="w-full h-full object-cover">
                    </div>
                    <div class="w-full h-full bg-[#F9F8F6] flex justify-center items-center max-md:col-span-1 max-sm:col-span-2">
                        <img src="{{asset('assets/img/NB6050-19W_Catalog.webp')}}" alt="" class="h-10/12 max-w-full object-contain">
                    </div>
                    <div class="w-full h-full flex flex-col justify-start items-start max-sm:items-center gap-6 sm:ps-6 pt-10 max-md:col-span-1 max-sm:col-span-2">
                        <h5 class="lg:text-2xl text-xl text-[#1A202C] font-bold"> هدیه برای او</h5>
                        <p class="xl:w-6/12 lg:w-9/12 w-10/12 lg:text-sm text-xs font-medium leading-6 max-sm:text-center">به او یک ساعت مچی که به طور تخصصی برای این مناسبت ساخته شده است، هدیه دهید. از طرح‌های کلاسیک گرفته تا سبک‌های مدرن مانند سری ۸، هدیه‌ای پیدا کنید که تعطیلاتش را فراموش‌نشدنی کند</p>
                        <a href="" class="lg:w-4/12 w-8/12 py-2 bg-[#C71D35] hover:bg-[#C71D35]/95 flex justify-center items-center text-white font-medium transition_speed">خرید</a>
                    </div>
                </div>
                <div class="min-w-full  lg:h-dvh md:max-h-dvh grid md:grid-cols-[57%_41.5%] grid-cols-2 md:grid-rows-2 sm:grid-rows-[100vh_60vh] grid-rows-[50vh_auto] justify-between gap-4">
                    <div class="w-full h-full  md:col-span-1 max-md:col-span-2 md:row-span-2 max-sm:hidden">
                        <img src="{{asset('assets/img/Holiday_Image6.webp')}}" alt="" class="w-full h-full object-cover">
                    </div>
                    <div class="w-full h-full bg-[#F9F8F6] flex justify-center items-center max-md:col-span-1 max-sm:col-span-2">
                        <img src="{{asset('assets/img/NB6050-19W_Catalog.webp')}}" alt="" class="h-10/12 max-w-full object-contain">
                    </div>
                    <div class="w-full h-full flex flex-col justify-start items-start max-sm:items-center gap-6 sm:ps-6 pt-10 max-md:col-span-1 max-sm:col-span-2">
                        <h5 class="lg:text-2xl text-xl text-[#1A202C] font-bold">بهترین هدیه برای او</h5>
                        <p class="xl:w-6/12 lg:w-9/12 w-10/12 lg:text-sm text-xs font-medium leading-6 max-sm:text-center">به او یک ساعت مچی که به طور تخصصی برای این مناسبت ساخته شده است، هدیه دهید. از طرح‌های کلاسیک گرفته تا سبک‌های مدرن مانند سری ۸، هدیه‌ای پیدا کنید که تعطیلاتش را فراموش‌نشدنی کند</p>
                        <a href="" class="lg:w-4/12 w-8/12 py-2 bg-[#C71D35] hover:bg-[#C71D35]/95 flex justify-center items-center text-white font-medium transition_speed">خرید</a>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <section class="w-full">
        <div class="w-full h-dvh sticky top-0 right-0 flex justify-center items-center">
            <!-- <div class="relative"> -->
            <img class="w-full h-full object-cover bg-center" src="{{asset('assets/img/Holiday_Image7.webp')}}" alt="">
            <div class="lg:w-90 w-10/12 absolute lg:left-1/12 max-lg:bottom-4 flex flex-col max-lg:items-center justify-center gap-5">
                <div class="text-white text-3xl max-lg:text-2xl max-sm:text-xl font-bold">Disney | citizen</div>
                <div class="text-zinc-300 text-base line-clamp-3 max-lg:text-center max-lg:text-sm max-sm:text-xs">به او یک ساعت مچی که به طور تخصصی برای این مناسبت ساخته شده است، هدیه دهید. از طرح‌های کلاسیک گرفته تا سبک‌های مدرن مانند سری ۸، هدیه‌ای پیدا کنید که تعطیلاتش را فراموش‌نشدنی کند</div>
                <a href="" class="w-8/12 flex items-center justify-center bg-[#C71D35] hover:bg-[#C71D35]/95 py-2 lg:last:text-lg max-sm:text-sm text-white transition-all">
                    مشاهده محصول
                </a>

            </div>
            <!-- </div> -->
        </div>
        <div class="w-full h-dvh sticky top-0 right-0 flex justify-center items-center">
            <!-- <div class="relative"> -->
            <img class="w-full h-full object-cover bg-center" src="{{asset('assets/img/Holiday_Image8.webp')}}" alt="">
            <div class="lg:w-90 w-10/12 absolute lg:left-1/12 max-lg:bottom-4 flex flex-col max-lg:items-center justify-center gap-5">
                <div class="text-white text-3xl max-lg:text-2xl max-sm:text-xl font-bold">Disney | citizen</div>
                <div class="text-zinc-300 text-base line-clamp-3 max-lg:text-center max-lg:text-sm max-sm:text-xs">به او یک ساعت مچی که به طور تخصصی برای این مناسبت ساخته شده است، هدیه دهید. از طرح‌های کلاسیک گرفته تا سبک‌های مدرن مانند سری ۸، هدیه‌ای پیدا کنید که تعطیلاتش را فراموش‌نشدنی کند</div>
                <a href="" class="w-8/12 flex items-center justify-center bg-[#C71D35] hover:bg-[#C71D35]/95 py-2 lg:last:text-lg max-sm:text-sm text-white transition-all">
                    مشاهده محصول
                </a>

            </div>
            <!-- </div> -->
        </div>
        <div class="w-full h-dvh sticky top-0 right-0 flex justify-center items-center">
            <!-- <div class="relative"> -->
            <img class="w-full h-full object-cover bg-center" src="{{asset('assets/img/Holiday_Image9__1_.webp')}}" alt="">
            <div class="lg:w-90 w-10/12 absolute lg:left-1/12 max-lg:bottom-4 flex flex-col max-lg:items-center justify-center gap-5">
                <div class="text-white text-3xl max-lg:text-2xl max-sm:text-xl font-bold">Disney | citizen</div>
                <div class="text-zinc-300 text-base line-clamp-3 max-lg:text-center max-lg:text-sm max-sm:text-xs">به او یک ساعت مچی که به طور تخصصی برای این مناسبت ساخته شده است، هدیه دهید. از طرح‌های کلاسیک گرفته تا سبک‌های مدرن مانند سری ۸، هدیه‌ای پیدا کنید که تعطیلاتش را فراموش‌نشدنی کند</div>
                <a href="" class="w-8/12 flex items-center justify-center bg-[#C71D35] hover:bg-[#C71D35]/95 py-2 lg:last:text-lg max-sm:text-sm text-white transition-all">
                    مشاهده محصول
                </a>

            </div>
            <!-- </div> -->
        </div>
    </section>

</main>


<script>
    let drap_x_hero = document.querySelectorAll('.drap_x_hero')

    drap_x_hero.forEach(item => {
        item.addEventListener('click', function() {

            if (item.classList.contains('lg:w-35')) {

                drap_x_hero.forEach(element => {
                    // console.log('mahgid')
                    element.classList.remove('lg:w-135')
                    element.classList.add('lg:w-35')
                    element.children[0].children[0].children[0].classList.remove('invisible')
                    element.children[0].children[0].children[0].classList.remove('opacity-0')
                    element.children[0].children[0].children[0].classList.remove('absolute')
                    element.children[0].children[0].classList.add('lg:w-35')
                    element.children[0].children[0].classList.remove('w-33/100')
                    element.children[0].children[0].children[1].classList.remove('h-82/100')
                    element.children[0].children[0].children[1].classList.add('h-70/100')
                })
                item.classList.add('lg:w-135')
                item.classList.remove('lg:w-35')
                item.children[0].children[0].children[0].classList.add('invisible')
                item.children[0].children[0].children[0].classList.add('opacity-0')
                item.children[0].children[0].children[0].classList.add('absolute')
                item.children[0].children[0].classList.remove('lg:w-35')
                item.children[0].children[0].classList.add('w-33/100')
                item.children[0].children[0].children[1].classList.add('h-82/100')
                item.children[0].children[0].children[1].classList.remove('h-70/100')
            }


        })
    })



    let previus_tran = 0

    function hero_vido_fun(item) {
        let hero_video = document.querySelector('.hero_video')
        if (window.innerWidth < 768) {
            hero_video = document.querySelector('.hero_video_mobile')
        }

        hero_video.classList.remove('translate-x-[' + previus_tran + '%]')
        previus_tran = item
        hero_video.classList.add('translate-x-[' + item + '%]')
    }

    function bottom_hero_vidio(item_number) {
        // console.log(item_number)
        let result_tra = item_number * 100
        hero_vido_fun(result_tra)
    }

    let scroller_status = document.getElementById('scroller_status')

    scroller_status.addEventListener('scrollend', function() {
        // console.log(scroller_status.scrollLeft)
        // console.log(scroller_status.clientWidth)
        // console.log(scroller_status.scrollLeft / scroller_status.clientWidth)
        // console.log(Math.abs(scroller_status.scrollLeft / scroller_status.clientWidth))
        // console.log(Math.floor(Math.abs(scroller_status.scrollLeft / scroller_status.clientWidth)))
        let nuber_vidio = Math.floor(Math.abs(scroller_status.scrollLeft / scroller_status.clientWidth))
        // if(nuber_vidio != 0){
        //     nuber_vidio--
        // }
        // console.log(nuber_vidio)
        bottom_hero_vidio(nuber_vidio)
    })


    let previus_scroll_h = 0




    // let scroll_gallery_pro = document.querySelector('.scroll_gallery_pro')

    function chenge_gallery_scrool(status, element) {


        // console.log("scrollLeft:", scroll_gallery_pro.scrollLeft);
        // console.log("clientWidth:", scroll_gallery_pro.clientWidth);
        // console.log("scrollWidth:", scroll_gallery_pro.scrollWidth);
        console.log(element)
        if (status == 'next') {
            element.parentElement.children[0].scrollTo({
                left: element.parentElement.children[0].scrollLeft - element.parentElement.children[0].clientWidth
            });
        }

        if (status == 'prev') {
            element.parentElement.children[0].scrollTo({
                left: element.parentElement.children[0].scrollLeft + element.parentElement.children[0].clientWidth
            });

        }
        // if (status == 'duf') {
        // console.log(scroll_gallery_pro.scrollLeft - scroll_gallery_pro.clientWidth * number_gallery)

        // if (scroll_gallery_pro.scrollLeft > -scroll_gallery_pro.clientWidth * number_gallery) {
        //     console.log("scrollLeft:", scroll_gallery_pro.scrollLeft);
        //     console.log("clientWidth:", scroll_gallery_pro.clientWidth);
        //     console.log("mines:", scroll_gallery_pro.scrollLeft - scroll_gallery_pro.clientWidth);
        //     console.log("zarb:", scroll_gallery_pro.clientWidth * number_gallery);
        //     console.log('mahdi1');
        //     scroll_gallery_pro.scrollTo({
        //         left: scroll_gallery_pro.scrollLeft - scroll_gallery_pro.clientWidth * number_gallery
        //     });
        // } else{
        //    scroll_gallery_pro.scrollTo({
        //         left: scroll_gallery_pro.scrollLeft + scroll_gallery_pro.clientWidth * number_gallery
        //     });
        // }
        // console.log(scroll_gallery_pro.scrollLeft + scroll_gallery_pro.clientWidth * number_gallery)
        //  if (scroll_gallery_pro.scrollLeft < scroll_gallery_pro.scrollLeft - scroll_gallery_pro.clientWidth * number_gallery) {

        //     console.log("scrollLeft:", scroll_gallery_pro.scrollLeft);
        //     console.log("clientWidth:", scroll_gallery_pro.clientWidth);
        //     console.log("mines:", scroll_gallery_pro.scrollLeft + scroll_gallery_pro.clientWidth);
        //     console.log("zarb:", scroll_gallery_pro.scrollLeft + scroll_gallery_pro.clientWidth * number_gallery);
        //     console.log('mahdi2');
        //     // scroll_gallery_pro.scrollTo({
        //     //     left: scroll_gallery_pro.scrollLeft + scroll_gallery_pro.clientWidth * number_gallery
        //     // });
        // } 



        // }
    }


    // function gallery_item(number) {
    //     let kk = 'duf'
    //     chenge_gallery_scrool(kk, numb er)
    // }
    // let img_prodct = document.getElementById('img_prodct')
    let gallery_item = document.querySelectorAll('.gallery_item')
    let prev_img_prodct = 0
    gallery_item.forEach(item => {
        item.addEventListener('mouseenter', function() {
            // console.log(item.children[0].src)
            // console.log( item.parentElement.parentElement.children[0].children[0])
            prev_img_prodct = item.parentElement.parentElement.children[0].children[0].children[0].src
            item.parentElement.parentElement.children[0].children[0].children[0].src = item.children[0].src
        })
        item.addEventListener('mouseleave', function() {
            // console.log(prev_item.parentElement.children[0].children[0].src)
            item.parentElement.parentElement.children[0].children[0].children[0].src = prev_img_prodct
        })
    })

    let git_item_slider = document.querySelector('.git_item_slider')
    let chenge_color_click = document.querySelectorAll('.chenge_color_click')
    let previus_tran_gift = 0


    function gift_silder(number, element) {
        chenge_color_click.forEach(item => {
            item.classList.remove('text-[#1A292C]')
            item.classList.add('text-[#1A292C]/50')

        })
        element.classList.remove('text-[#1A292C]/50')
        element.classList.add('text-[#1A292C]')


        // console.log(number)
        git_item_slider.classList.remove('translate-x-[' + previus_tran_gift + '%]')
        previus_tran_gift = number * 100
        git_item_slider.classList.add('translate-x-[' + number * 100 + '%]')
    }
    let git_item_slider_luxury = document.querySelector('.git_item_slider_luxury')
    let chenge_color_click_luxury = document.querySelectorAll('.chenge_color_click_luxury')
    let previus_tran_luxury = 0


    function gift_silder_luxury(number, element) {
        chenge_color_click_luxury.forEach(item => {
            item.classList.remove('text-[#1A292C]')
            item.classList.add('text-[#1A292C]/50')

        })
        element.classList.remove('text-[#1A292C]/50')
        element.classList.add('text-[#1A292C]')


        // console.log(number)
        git_item_slider_luxury.classList.remove('translate-x-[' + previus_tran_luxury + '%]')
        previus_tran_luxury = number * 100
        git_item_slider_luxury.classList.add('translate-x-[' + number * 100 + '%]')
    }
</script>
@endsection