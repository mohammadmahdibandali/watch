<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <script src="{{asset('assets/js/tailwind.js')}}"></script>
</head>
<style>
    @import url({{asset('assets/css/fontiran.css')}});

    * {
        font-family: IRANSansXFaNum;
    }

    .transition_speed {
        transition: all 300ms ease-in;
    }

    .transition_normal {
        transition: all 500ms ease-in;
    }

    .transition_slow {
        transition: all 900ms ease-in;
    }
</style>

<body>
    
    <div id="kkkkksdljlk" class="max-h-dvh overflow-y-auto">
        <header id="header" class="w-full hover:bg-[#F4F4F4] flex flex-col items-center sm:py-5 py-3.5 transition-all duration-300 group fixed top-0 right-0 z-20 group">

            <div class="w-10/12  flex flex-col items-center gap-5">
                <div class="w-full flex justify-between items-center ">
                    <div class="w-1/3 flex items-center md:hidden">
                        <div onclick="hamburger_menu(this)">
                            <svg class="sm:size-5 size-4 text-white group-hover:text-[#00283c]  transition_speed" id="hamburger_menu_svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                <line x1="3" y1="6" x2="21" y2="6"></line>
                                <line x1="3" y1="12" x2="21" y2="12"></line>
                                <line x1="3" y1="18" x2="21" y2="18"></line>
                            </svg>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="size-5 fill-white group-hover:fill-[#00283c] hidden" id="hamburger_menu_svg_colse">
                                <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="w-1/3 flex  items-center max-md:hidden">
                        <div class="h-10 overflow-y-hidden flex items-start">
                            <div class="max-h-10 flex flex-col items-center justify-start par_item transition-all duration-300">
                                <div class="min-h-10 flex justify-center items-center gap-1">
                                    <img src="{{asset('assets/img/holiday-sparkles.gif')}}" alt="" class="lg:size-6 size-5">
                                    <span class="lg:text-sm text-xs font-bold text-[#C71D35] items_sile">تخفیف ویژه به مناسبت یلدا </span>
                                </div>
                                <div class="min-h-10 flex justify-center items-center gap-1">
                                    <img src="{{asset('assets/img/holiday-sparkles.gif')}}" alt="" class="lg:size-6 size-5">
                                    <span class="lg:text-sm text-xs font-bold text-[#C71D35] items_sile">تخفیف ویژه به مناسبت یلدا </span>
                                </div>
                                <div class="min-h-10 flex justify-center items-center gap-1">
                                    <img src="{{asset('assets/img/holiday-sparkles.gif')}}" alt="" class="lg:size-6 size-5">
                                    <span class="lg:text-sm text-xs font-bold text-[#C71D35] items_sile">تخفیف ویژه به مناسبت یلدا </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-1/3 flex justify-center items-center">
                        <!-- logo -->
                        <!-- <img src="{{asset('assets/img/logo.svg')}}" alt="" > -->
                        <svg viewBox="0 0 119 30" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false" role="presentation" class="h-9 max-w-2/3 fill-white group-hover:fill-[#00283c] transition_speed" id="logo_svg">
                            <title>Longines Watches</title>
                            <path d="M55.4269 30V25.1724H52.04L50.3465 23.4784H45.8589L43.8098 21.7845H39.3052L37.6117 20.0906H32.887L30.1266 17.7361H52.4295L53.5641 19.7688L54.902 17.7361H63.2676L64.5208 19.8027L66.2143 17.7361H87.6704L85.1302 20.0906H80.2022L78.712 21.7845H73.8856L72.3446 23.4784H67.7214L66.1635 25.1724H62.7765V30H55.4269ZM56.6462 29.2208H61.5742L60.6428 27.8487H57.5099L56.6462 29.2208ZM59.5759 24.7828L61.8959 28.3908V21.2764L59.5759 24.7828ZM56.189 28.2722L58.4751 24.7828L56.189 21.2594V28.2722ZM58.0857 27.1034H60.0501L59.0509 25.4095L58.0857 27.1034ZM62.7427 19.6502V24.3423H65.8756L66.6376 23.5462H63.7757L64.4869 22.8009H71.9381L72.8357 21.8862H67.7553L68.4327 21.1408H78.3225L79.2031 20.2092H71.4979L72.1922 19.4639H84.8084L85.7737 18.6339H66.5021L64.4869 21.4627L62.7935 18.6169H55.3761L53.5641 21.3949L51.8707 18.6H32.1757L33.2087 19.4469H45.8927L46.7225 20.2092H38.8818L39.8471 21.1408H49.5845L50.3296 21.8692H45.1138L46.1637 22.7839H53.5302L54.3092 23.5293H51.5489L52.294 24.3254H55.41V19.5994L62.7427 19.6502ZM58.001 22.4282L59.1017 23.9697L60.1009 22.4282H58.001ZM57.5607 21.8184H60.6258L61.5742 20.3278H56.6801L57.5607 21.8184ZM108.364 14.3991L107.535 15.6018H106.349V9.4698H107.839C107.924 10.4009 108.258 11.292 108.807 12.0491C109.355 12.8063 110.097 13.4016 110.955 13.7723C111.675 14.0621 112.449 14.1925 113.223 14.1544C113.998 14.1164 114.755 13.9109 115.443 13.5521C115.776 13.2823 116.008 12.9086 116.103 12.491C116.199 12.0733 116.151 11.6358 115.968 11.2484C115.545 10.5539 114.512 10.0627 112.107 9.55449C110.312 9.19877 106.163 8.6906 106.163 4.76072C106.163 0.83085 109.414 0.068589 111.531 0.068589C113.112 0.0530404 114.652 0.572373 115.9 1.54229L116.679 0.424309H118.017V6.21748H116.442C116.343 5.00584 115.777 3.88016 114.864 3.07758C113.951 2.27501 112.762 1.8582 111.548 1.91495C111.102 1.87251 110.652 1.93808 110.236 2.10612C109.821 2.27417 109.452 2.53977 109.16 2.88048C109.023 3.07802 108.929 3.30255 108.886 3.53914C108.842 3.77572 108.849 4.01892 108.906 4.25255C109.008 4.69296 109.143 5.52299 112.92 6.33606C114.224 6.60709 118.966 7.14914 118.966 11.2315C118.966 14.8056 116.019 16.0083 113.292 16.0083C111.501 16.0799 109.748 15.4752 108.381 14.3144L108.364 14.3991ZM51.0578 15.246C49.7818 14.4232 48.7634 13.2574 48.1195 11.8823C47.4755 10.5071 47.232 8.97823 47.4169 7.47098C47.3851 6.08299 47.7534 4.71519 48.4778 3.53089C49.2021 2.34659 50.2519 1.39584 51.5018 0.792151C52.7517 0.188465 54.1489 -0.0426445 55.5266 0.126415C56.9042 0.295475 58.2041 0.857558 59.2711 1.74556L59.8977 0.559825H61.5911V6.40381H59.8807C59.7141 5.51631 59.3362 4.682 58.7791 3.97143C58.222 3.26086 57.5021 2.69492 56.6801 2.32149C55.9971 2.03162 55.2418 1.95739 54.5154 2.10876C53.7891 2.26013 53.1263 2.62986 52.6158 3.16844C51.6828 4.65876 51.188 6.38167 51.188 8.14008C51.188 9.89849 51.6828 11.6214 52.6158 13.1117C53.1047 13.6812 53.7643 14.0777 54.4964 14.2425C55.2286 14.4073 55.9944 14.3315 56.6801 14.0264C57.4142 13.7722 58.0386 13.2733 58.4487 12.6133C58.8587 11.9533 59.0295 11.1724 58.9324 10.4014C58.9324 9.28346 58.6276 9.28347 57.4421 9.30041H56.4938V7.6065H64.1652V9.30041H63.5386C62.5733 9.30041 62.2177 9.3004 62.2008 10.4014V15.6864H60.5073C60.2363 15.3307 59.9823 14.9411 59.6775 14.5854C58.2697 15.6067 56.5732 16.1525 54.8342 16.1438C53.5165 16.2015 52.2087 15.8906 51.0578 15.246ZM22.6246 16.0252C22.0579 16.0285 21.4918 15.9889 20.9312 15.9067C19.5101 15.6878 18.1773 15.0798 17.0803 14.15C15.9834 13.2202 15.1651 12.0049 14.7162 10.6386C14.2513 9.2142 14.1806 7.69052 14.5116 6.22919C14.8425 4.76786 15.5628 3.4234 16.5959 2.33843C18.2271 0.807807 20.3883 -0.0301804 22.6246 0.000831018C23.3239 0.00132335 24.0214 0.0693943 24.7076 0.204099C25.7849 0.419853 26.8053 0.858245 27.7034 1.49121C28.6016 2.12417 29.3577 2.93777 29.9234 3.87989C30.6473 5.24346 31.0002 6.7734 30.9467 8.31638C30.8932 9.85936 30.4352 11.3612 29.6186 12.6713C28.8199 13.7663 27.7642 14.648 26.5445 15.2388C25.3249 15.8296 23.9787 16.1113 22.6246 16.0591V16.0252ZM20.0167 2.59251C18.5095 3.57498 17.9507 5.98034 17.9507 8.06385C17.9507 10.1474 18.6111 12.8915 20.6433 13.7723C21.2665 14.0251 21.9354 14.1462 22.6077 14.1281C23.2634 14.1513 23.9178 14.0536 24.5382 13.8401C26.8244 12.9423 27.2647 10.3676 27.2816 8.04691C27.4006 7.04463 27.2817 6.0284 26.9345 5.0807C26.5873 4.13301 26.0216 3.28055 25.2833 2.59251C24.4931 2.08191 23.5647 1.82755 22.6246 1.86413C21.724 1.84641 20.8389 2.10021 20.0844 2.59251H20.0167ZM90.8033 15.5509V13.7046C92.8016 13.7046 93.2588 13.874 93.2588 12.7052V3.25314C93.2588 2.1521 92.7169 2.35537 90.8033 2.35537V0.475124H105.096V6.77648H103.403V5.72625C103.46 4.77247 103.217 3.82468 102.708 3.01599C102.081 2.54359 101.308 2.30408 100.524 2.33843H96.4425V6.87811C97.1896 6.96397 97.9458 6.84083 98.6271 6.52239C99.2198 6.04809 99.2706 4.10009 99.2706 4.10009H100.862V11.8582H99.169C99.169 11.8582 99.169 9.7747 98.5424 9.11408C97.9158 8.45345 96.3578 8.72448 96.3578 8.72448V13.8062H100.524C100.854 13.8567 101.191 13.8415 101.515 13.7615C101.84 13.6815 102.145 13.5383 102.414 13.3401C102.683 13.1418 102.911 12.8924 103.083 12.6061C103.256 12.3199 103.37 12.0024 103.42 11.6719C103.436 11.4803 103.436 11.2876 103.42 11.096V9.13101H105.113V15.5679L90.8033 15.5509ZM84.8423 15.5509L77.3911 4.45582V12.5866C77.3911 13.9587 77.933 13.7385 79.9821 13.7385V15.5509H72.5986V13.7215C74.4275 13.7215 74.834 13.9417 74.834 12.4511V3.57499C74.834 2.82966 74.7324 2.35537 73.8856 2.35537H72.5986V0.475124H78.6442L85.1302 9.96103C85.1302 9.96103 85.1302 5.81095 85.1302 3.28702C85.1302 2.77884 85.1302 2.30455 84.148 2.32149H82.7594V0.458188H89.8211V2.32149H88.1276C87.4841 2.32149 87.501 2.86354 87.501 3.21927V15.5509H84.8423ZM63.9789 15.5509V13.7215C64.995 13.7215 66.0957 13.8909 66.0957 12.8407V3.03293C66.0957 2.18598 65.1135 2.33843 63.9789 2.33843V0.475124H71.5656V2.33843C70.2278 2.33843 69.4657 2.18597 69.4657 3.01599V12.8407C69.4657 13.857 70.1092 13.7385 71.5656 13.7385V15.5509H63.9789ZM0.0677383 15.5509V13.7554C1.7612 13.7554 2.01522 13.586 2.16763 13.315C2.2265 13.03 2.2265 12.736 2.16763 12.4511V3.55804C2.18609 3.29413 2.15154 3.02919 2.06602 2.77884C1.84587 2.18598 0.372561 2.32149 0 2.32149V0.458188H7.87459V2.30455C6.80771 2.30455 5.91017 2.30455 5.62228 2.71109C5.4692 2.95916 5.40362 3.25139 5.436 3.54111C5.436 3.84601 5.436 13.7046 5.436 13.7046H6.62142C9.24629 13.7046 10.9228 13.7046 11.3292 12.5019C11.5962 11.3906 11.755 10.256 11.8034 9.11408H13.3614V15.5509H0.0677383ZM42.726 15.5509C42.726 15.5509 37.7641 8.18243 35.2748 4.45582V12.5866C35.2748 13.9078 35.8675 13.7215 37.8657 13.7215V15.5509H30.4823V13.7215C32.4467 13.7215 32.7176 13.857 32.7176 12.4511V3.55804C32.7176 2.81272 32.87 2.42312 32.1419 2.35537H30.4484V0.458188H36.494L42.9461 9.96103C42.9461 9.96103 42.9461 5.81095 42.9461 3.28702C42.9461 2.77884 42.9461 2.30455 41.9639 2.32149H40.5753V0.458188H47.637V2.32149H45.9436C45.2492 2.32149 45.317 2.8466 45.317 3.20232V15.5509H42.726Z"></path>
                        </svg>
                        <!-- logo -->
                    </div>

                    <div class="w-1/3 flex justify-end items-center gap-4">
                        @if(Auth::check())
                        <div class="relative group/cart">
                            <div class="w-full h-dvh fixed top-0 right-0 z-10 invisible opacity-0 trnasition_speed" onclick="pup_up_user_accant('colse',this)"></div>
                            <div onclick="pup_up_user_accant('open',this)">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="sm:size-5 size-4 fill-white group-hover:fill-[#00283c] hover:fill-blue-400 transition_speed" id="user_svg">
                                    <path
                                        d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z" />
                                </svg>
                            </div>

                            <div class="invisible opacity-0 translate-y-2
                            pointer-events-none
                            group-hover/cart:visible group-hover/cart:opacity-100
                            group-hover/cart:translate-y-0 group-hover/cart:pointer-events-auto
                            transition-all duration-200
                            absolute left-0 top-full pt-3
                            w-[250px] z-50">

                                <div class="bg-white rounded-2xl
                                border border-slate-100
                                shadow-[0_15px_45px_rgba(20,32,51,0.12)]
                                p-3">

                                    <div class="px-3 py-3 border-b border-slate-100">
                                        <p class="text-sm font-bold text-[#142033]">

                                            {{Auth::user() -> name}}

                                        </p>
                                        <p class="text-xs text-slate-400 mt-1">
                                            خوش آمدی!
                                        </p>
                                    </div>

                                    <a href="{{url('panel')}}" class="flex items-center gap-3 p-3 mt-2
                                     text-slate-600                                         rounded-xl text-sm
                                        hover:bg-orange-50 hover:text-[#FF9018]
                                        transition-colors">
                                        پروفایل من
                                    </a>
                                    <!-- <a href="https://rinso.ir/dashboard" class="flex items-center gap-3 p-3 mt-2
                                     text-slate-600                                         rounded-xl text-sm
                                        hover:bg-orange-50 hover:text-[#FF9018]
                                        transition-colors">
                                        داشبورد
                                    </a> -->


                                    <div class="border-t border-slate-100 mt-2 pt-2">
                                        <a href="{{url('user/logout')}}" class=" block p-3 rounded-xl text-sm
                                            text-rose-500 hover:bg-rose-50
                                            transition-colors">
                                            خروج از حساب کاربری
                                        </a>
                                    </div>


                                </div>
                            </div>
                        </div>

                        @else

                        <a href="{{url('login')}}">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="sm:size-5 size-4 fill-white group-hover:fill-[#00283c] hover:fill-blue-400 transition_speed" id="user_svg">
                                <path
                                    d="M304 128a80 80 0 1 0 -160 0 80 80 0 1 0 160 0zM96 128a128 128 0 1 1 256 0A128 128 0 1 1 96 128zM49.3 464H398.7c-8.9-63.3-63.3-112-129-112H178.3c-65.7 0-120.1 48.7-129 112zM0 482.3C0 383.8 79.8 304 178.3 304h91.4C368.2 304 448 383.8 448 482.3c0 16.4-13.3 29.7-29.7 29.7H29.7C13.3 512 0 498.7 0 482.3z" />
                            </svg>
                        </a>

                        @endif
                        <!-- <a href="">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="sm:size-5 size-4 fill-white group-hover:fill-[#00283c] hover:fill-blue-400 transition_speed">
                                <path
                                    d="M336 192c0-79.5-64.5-144-144-144S48 112.5 48 192c0 12.4 4.5 31.6 15.3 57.2c10.5 24.8 25.4 52.2 42.5 79.9c28.5 46.2 61.5 90.8 86.2 122.6c24.8-31.8 57.8-76.4 86.2-122.6c17.1-27.7 32-55.1 42.5-79.9C331.5 223.6 336 204.4 336 192zm48 0c0 87.4-117 243-168.3 307.2c-12.3 15.3-35.1 15.3-47.4 0C117 435 0 279.4 0 192C0 86 86 0 192 0S384 86 384 192zm-160 0a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm-112 0a80 80 0 1 1 160 0 80 80 0 1 1 -160 0z" />
                            </svg>
                        </a> -->
                        <div>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" class="sm:size-5 size-4 fill-white group-hover:fill-[#00283c] hover:fill-blue-400 transition_speed" id="search_svg">
                                <path
                                    d="M416 208c0 45.9-14.9 88.3-40 122.7L502.6 457.4c12.5 12.5 12.5 32.8 0 45.3s-32.8 12.5-45.3 0L330.7 376c-34.4 25.2-76.8 40-122.7 40C93.1 416 0 322.9 0 208S93.1 0 208 0S416 93.1 416 208zM208 352a144 144 0 1 0 0-288 144 144 0 1 0 0 288z" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="w-full flex justify-center items-center max-md:hidden">
                    <ul class="flex justify-center items-center gap-8 text-sm font-bold pr-7 text-white group-hover:text-[#00283c]" id="list_menu_ul">
                        <li>
                            <a href="{{url('/')}}" class="hover:text-blue-400 active:text-blue-400 transition_speed">
                                خانه
                            </a>
                        </li>
                        <li class="relative">
                            <span class="hover:text-blue-400 active:text-blue-400 transition_speed cursor-pointer" onclick="watchs_drapdown('open')">
                                ساعت ها
                            </span>
                            <span class="w-0 h-[1px] rounded-full bg-blue-400 absolute -bottom-5 right-0 transition_speed" id="watchs_drapdown_select"></span>



                        </li>

                        <li>
                            <a href="" class="hover:text-blue-400 active:text-blue-400 transition_speed">
                                درباره ما
                            </a>
                        </li>
                        <li>
                            <a href="" class="hover:text-blue-400 active:text-blue-400 transition_speed">
                                تماس با ما
                            </a>
                        </li>
                    </ul>
                </div>
            </div>


            <!-- watchs_drapdown -->
            <div class="w-full h-dvh bg-black/50 fixed top-30 right-0 invisible opacity-0 transition_speed max-md;hidden" onclick="watchs_drapdown('close')" id="watchs_drapdown_close_black"></div>
            <div class="w-full md:max-h-0 md:min-h-0 max-md:h-[90vh] overflow-y-hidden bg-[#F4F4F4] fixed md:top-30 top-16 right-0  flex justify-center items-start gap-4 transition-all duration-300 z-10 max-md:translate-x-full" id="watchs_drapdown_item">
                <div class="w-10/12 max-h-full flex justify-between pt-8">
                    <div class="md:w-20/100 w-full max-h-[79vh] flex flex-col gap-5 bg-[#F4F4F4]">
                        <div class="w-full flex flex-col  gap-6 max-h-90/100 pb-1 overflow-y-auto [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-thumb]:bg-blue-400 [&::-webkit-scrollbar-thumb]:rounded-full pl-2">
                            <div class="w-full pb-3 border-b-1 border-[#d2d2d2] mb-4 flex items-center md:hidden">
                                <div class="flex gap-2 items-center" onclick="watch_in_mobile('close')">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="lg:size-4 size-2.5 fill-[#4F4F4F] group-hover:fill-blue-400 transition_speed rotate-180">
                                            <path d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 246.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                                        </svg>
                                    </div>
                                    <span class="text-sm text-[#00283c]">برگشت</span>
                                </div>
                            </div>

                            <div class="w-full flex justify-between items-center group cursor-pointer item_invisible2  transition-all duration-500 translate-x-10 invisible opacity-0" onclick="category_watch_in_mobile('open')">
                                <span class="xl:text-2xl lg:text-lg font-bold text-[#00283c] group-hover:text-blue-400 transition_speed">Conquest</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="lg:size-4 size-2.5 fill-[#4F4F4F] group-hover:fill-blue-400 transition_speed">
                                    <path d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 246.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                                </svg>
                            </div>
                            <div class="w-full flex justify-between items-center group cursor-pointer item_invisible2  transition-all duration-500 translate-x-10 invisible opacity-0">
                                <span class="xl:text-2xl lg:text-lg font-bold text-[#00283c] group-hover:text-blue-400 transition_speed">Conquest</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="lg:size-4 size-2.5 fill-[#4F4F4F] group-hover:fill-blue-400 transition_speed">
                                    <path d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 246.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                                </svg>
                            </div>
                            <div class="w-full flex justify-between items-center group cursor-pointer item_invisible2  transition-all duration-500 translate-x-10 invisible opacity-0">
                                <span class="xl:text-2xl lg:text-lg font-bold text-[#00283c] group-hover:text-blue-400 transition_speed">Conquest</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="lg:size-4 size-2.5 fill-[#4F4F4F] group-hover:fill-blue-400 transition_speed">
                                    <path d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 246.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                                </svg>
                            </div>

                            <div class="w-full flex justify-between items-center group cursor-pointer item_invisible2  transition-all duration-500 translate-x-10 invisible opacity-0">
                                <span class="xl:text-2xl lg:text-lg font-bold text-[#00283c] group-hover:text-blue-400 transition_speed">Conquest</span>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="lg:size-4 size-2.5 fill-[#4F4F4F] group-hover:fill-blue-400 transition_speed">
                                    <path d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 246.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                                </svg>
                            </div>
                        </div>
                        <div class="w-full flex flex-col gap-3 mt-3 lg:text-xs text-[9px] pb-4">
                            <a href="" class="relative flex items-center gap-3 group item_invisible2  transition-all duration-500 translate-x-10 invisible opacity-0">
                                <div class="py-0.5 border-b-1 border-[#d2d2d2] relative ">
                                    <span>همه ساعت ها</span>
                                    <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>
                                </div>
                            </a>
                            <a href="" class="relative flex items-center gap-3 group item_invisible2  transition-all duration-500 translate-x-10 invisible opacity-0">
                                <div class="py-0.5 border-b-1 border-[#d2d2d2] relative ">
                                    <span> ساعت های مردانه</span>
                                    <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>
                                </div>
                            </a>
                            <a href="" class="relative flex items-center gap-3 group item_invisible2  transition-all duration-500 translate-x-10 invisible opacity-0">
                                <div class="py-0.5 border-b-1 border-[#d2d2d2] relative ">
                                    <span> ساعت ها زنانه</span>
                                    <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>
                                </div>
                            </a>
                        </div>

                    </div>
                    <div class="md:w-75/100 w-full flex justify-center py-5 max-md:fixed max-md:top-16 max-md:right-0 z-11 bg-[#F4F4F4] transition-all duration-300 max-md:translate-x-full" id="category_watch_item">
                        <div class="w-10/12 flex flex-col items-start md:gap-10 gap-6 md:max-h-[74vh] max-md:h-[90vh] overflow-y-auto [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-thumb]:bg-blue-400 [&::-webkit-scrollbar-thumb]:rounded-full">
                            <div class="w-full pb-3 border-b-1 border-[#d2d2d2] mb-4 flex items-center md:hidden">
                                <div class="flex gap-2 items-center" onclick="category_watch_in_mobile('close')">
                                    <div>
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="lg:size-4 size-2.5 fill-[#4F4F4F] group-hover:fill-blue-400 transition_speed rotate-180">
                                            <path d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 246.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                                        </svg>
                                    </div>
                                    <span class="text-sm text-[#00283c]">برگشت</span>
                                </div>
                            </div>
                            <div class="w-full  grid xl:grid-cols-5 lg:grid-cols-4 md:grid-cols-3 grid-cols-2 gap-x-2 gap-y-4">
                                <div class="flex flex-col justify-between items-center gap-2 group h-65 item_invisible  transition-all duration-500 invisible opacity-0 translate-y-5 ">
                                    <div class="w-full h-80/100 bg-[#ECECEC] flex justify-center items-center relative overflow-hidden ">
                                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full  max-h-full absolute z-3 transition_speed">
                                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-4-97-6-57ca24-hero.avif')}}" alt="" class="w-9/10 max-h-full absolute z-2 group-hover:-translate-x-21/100 transition_speed">
                                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-5-87-7-514908-hero.avif')}}" alt="" class="w-9/10 max-h-full absolute z-1 group-hover:translate-x-21/100 transition_speed">
                                    </div>
                                    <div class="w-full h-15/100 xl:text-sm text-xs text-[#00283c] group-hover:text-blue-400 transition_speed font-black flex">
                                        <p class="max-w-full line-clamp-2">مجموعه پر طرفدار مستر سری کورنوگرافی</p>
                                    </div>
                                </div>
                                <div class="flex flex-col justify-between items-center gap-2 group h-65 item_invisible  transition-all duration-500 invisible opacity-0 translate-y-5 ">
                                    <div class="w-full h-80/100 bg-[#ECECEC] flex justify-center items-center relative overflow-hidden">
                                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full  max-h-full absolute z-3 transition_speed">
                                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-4-97-6-57ca24-hero.avif')}}" alt="" class="w-9/10 max-h-full absolute z-2 group-hover:-translate-x-21/100 transition_speed">
                                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-5-87-7-514908-hero.avif')}}" alt="" class="w-9/10 max-h-full absolute z-1 group-hover:translate-x-21/100 transition_speed">
                                    </div>
                                    <div class="w-full h-15/100 xl:text-sm text-xs text-[#00283c] group-hover:text-blue-400 transition_speed font-black flex">
                                        <p class="max-w-full line-clamp-2">مجموعه پر طرفدار مستر سری کورنوگرافی</p>
                                    </div>
                                </div>
                                <div class="flex flex-col justify-between items-center gap-2 group h-65 item_invisible  transition-all duration-500 invisible opacity-0 translate-y-5 ">
                                    <div class="w-full h-80/100 bg-[#ECECEC] flex justify-center items-center relative overflow-hidden">
                                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full  max-h-full absolute z-3 transition_speed">
                                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-4-97-6-57ca24-hero.avif')}}" alt="" class="w-9/10 max-h-full absolute z-2 group-hover:-translate-x-21/100 transition_speed">
                                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-5-87-7-514908-hero.avif')}}" alt="" class="w-9/10 max-h-full absolute z-1 group-hover:translate-x-21/100 transition_speed">
                                    </div>
                                    <div class="w-full h-15/100 xl:text-sm text-xs text-[#00283c] group-hover:text-blue-400 transition_speed font-black flex">
                                        <p class="max-w-full line-clamp-2">مجموعه پر طرفدار مستر سری کورنوگرافی</p>
                                    </div>
                                </div>
                                <div class="flex flex-col justify-between items-center gap-2 group h-65 item_invisible  transition-all duration-500 invisible opacity-0 translate-y-5 ">
                                    <div class="w-full h-80/100 bg-[#ECECEC] flex justify-center items-center relative overflow-hidden">
                                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full  max-h-full absolute z-3 transition_speed">
                                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-4-97-6-57ca24-hero.avif')}}" alt="" class="w-9/10 max-h-full absolute z-2 group-hover:-translate-x-21/100 transition_speed">
                                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-5-87-7-514908-hero.avif')}}" alt="" class="w-9/10 max-h-full absolute z-1 group-hover:translate-x-21/100 transition_speed">
                                    </div>
                                    <div class="w-full h-15/100 xl:text-sm text-xs text-[#00283c] group-hover:text-blue-400 transition_speed font-black flex">
                                        <p class="max-w-full line-clamp-2">مجموعه پر طرفدار مستر سری کورنوگرافی</p>
                                    </div>
                                </div>
                                <div class="flex flex-col justify-between items-center gap-2 group h-65 item_invisible  transition-all duration-500 invisible opacity-0 translate-y-5">
                                    <div class="w-full h-80/100 bg-[#ECECEC] flex justify-center items-center relative overflow-hidden">
                                        <img src="{{asset('assets/img/watch-collection-longines-master-collection-l2-950-4-99-2-77842e-hero.avif')}}" alt="" class="w-full  max-h-full absolute z-3 transition_speed">
                                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-4-97-6-57ca24-hero.avif')}}" alt="" class="w-9/10 max-h-full absolute z-2 group-hover:-translate-x-21/100 transition_speed">
                                        <img src="{{asset('assets/img/watch-collection-the-longines-master-collection-l2-450-5-87-7-514908-hero.avif')}}" alt="" class="w-9/10 max-h-full absolute z-1 group-hover:translate-x-21/100 transition_speed">
                                    </div>
                                    <div class="w-full h-15/100 xl:text-sm text-xs text-[#00283c] group-hover:text-blue-400 transition_speed font-black flex">
                                        <p class="max-w-full line-clamp-2">مجموعه پر طرفدار مستر سری کورنوگرافی</p>
                                    </div>
                                </div>


                            </div>
                            <span class="w-full h-[1px] bg-[#d2d2d2]"></span>
                            <a href="" class="relative flex items-center gap-3 group">
                                <div class="py-1 border-b-1 border-[#d2d2d2] relative ">
                                    <span> مشاهده همه مجموعه مستر</span>
                                    <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>
                                </div>
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" class="size-3 fill-[#4F4F4F]">
                                    <path d="M7.4 273.4C2.7 268.8 0 262.6 0 256s2.7-12.8 7.4-17.4l176-168c9.6-9.2 24.8-8.8 33.9 .8s8.8 24.8-.8 33.9L83.9 232 424 232c13.3 0 24 10.7 24 24s-10.7 24-24 24L83.9 280 216.6 406.6c9.6 9.2 9.9 24.3 .8 33.9s-24.3 9.9-33.9 .8l-176-168z" />
                                </svg>

                            </a>
                        </div>
                    </div>
                </div>
                <div class="absolute top-4 left-6 max-md:hidden" onclick="watchs_drapdown('close')">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" class="size-5 fill-[#00283c]">
                        <path d="M345 137c9.4-9.4 9.4-24.6 0-33.9s-24.6-9.4-33.9 0l-119 119L73 103c-9.4-9.4-24.6-9.4-33.9 0s-9.4 24.6 0 33.9l119 119L39 375c-9.4 9.4-9.4 24.6 0 33.9s24.6 9.4 33.9 0l119-119L311 409c9.4 9.4 24.6 9.4 33.9 0s9.4-24.6 0-33.9l-119-119L345 137z" />
                    </svg>
                </div>
            </div>
            <!-- watchs_drapdown -->

            <!-- hamburger_menu -->
            <div class="w-full h-[90vh] fixed top-16 right-0 bg-[#F4F4F4] flex justify-center pt-8 overflow-y-auto translate-x-full transition_speed" id="hamburger_menu_item">
                <div class="w-10/12 flex flex-col gap-5">
                    <div class="w-full flex flex-col  gap-6 ">



                        <div class="w-full flex justify-between items-center group cursor-pointer">
                            <span class="xl:text-2xl text-lg font-bold text-[#00283c] group-hover:text-blue-400 transition_speed">خانه</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-4 fill-[#4F4F4F] group-hover:fill-blue-400 transition_speed">
                                <path d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 246.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                            </svg>
                        </div>
                        <div class="w-full flex justify-between items-center group cursor-pointer" onclick="watch_in_mobile('open')">
                            <span class="xl:text-2xl text-lg font-bold text-[#00283c] group-hover:text-blue-400 transition_speed">ساعت ها</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-4 fill-[#4F4F4F] group-hover:fill-blue-400 transition_speed">
                                <path d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 246.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                            </svg>
                        </div>
                        <div class="w-full flex justify-between items-center group cursor-pointer">
                            <span class="xl:text-2xl text-lg font-bold text-[#00283c] group-hover:text-blue-400 transition_speed">درباره ما</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-4 fill-[#4F4F4F] group-hover:fill-blue-400 transition_speed">
                                <path d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 246.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                            </svg>
                        </div>

                        <div class="w-full flex justify-between items-center group cursor-pointer">
                            <span class="xl:text-2xl text-lg font-bold text-[#00283c] group-hover:text-blue-400 transition_speed">تماس با ما</span>
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512" class="size-4 fill-[#4F4F4F] group-hover:fill-blue-400 transition_speed">
                                <path d="M41.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.3 256 246.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z" />
                            </svg>
                        </div>
                    </div>
                    <div class="w-full flex flex-col gap-3 mt-3 text-xs pb-4">
                        <a href="" class="relative flex items-center gap-3 group">
                            <div class="py-0.5 border-b-1 border-[#d2d2d2] relative ">
                                <span>همه ساعت ها</span>
                                <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>
                            </div>
                        </a>
                        <a href="" class="relative flex items-center gap-3 group">
                            <div class="py-0.5 border-b-1 border-[#d2d2d2] relative ">
                                <span> ساعت های مردانه</span>
                                <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>
                            </div>
                        </a>
                        <a href="" class="relative flex items-center gap-3 group">
                            <div class="py-0.5 border-b-1 border-[#d2d2d2] relative ">
                                <span> ساعت ها زنانه</span>
                                <span class="w-0 group-hover:w-full transition_speed h-[1px] bg-[#4F4F4F] absolute bottom-0 right-0"></span>
                            </div>
                        </a>
                    </div>

                </div>
            </div>
            <!-- hamburger_menu -->
        </header>
        


         <script>
            // let items_sile = document.querySelectorAll('.items_sile')
            let par_item = document.querySelector('.par_item')
            let number_child = par_item.children.length
            let presen = 0
            let m = 0
            // console.log(number_child)
            function slide_ad() {
                if (par_item.classList.contains('duration-200')) {
                    par_item.classList.remove('duration-200')
                    par_item.classList.add('duration-300')

                }
                par_item.classList.remove('-translate-y-[' + presen + '%]')
                presen = presen + 100
                par_item.classList.add('-translate-y-[' + presen + '%]')
                m++

                if (m == number_child) {
                    par_item.classList.remove('-translate-y-[' + presen + '%]')
                    par_item.classList.remove('duration-300')
                    par_item.classList.add('duration-200')
                    presen = 0
                    m = 0
                }
            }
            // let result = setInterval(() => {
            //     slide_ad()

            // }, 3000)

            let watchs_drapdown_item = document.getElementById('watchs_drapdown_item')
            let watchs_drapdown_select = document.getElementById('watchs_drapdown_select')
            let watchs_drapdown_close_black = document.getElementById('watchs_drapdown_close_black')

            // const item_invisible = document.querySelectorAll('.item_invisible')

            function watchs_drapdown(state) {
                if (state == 'open') {

                    if (watchs_drapdown_item.classList.contains('max-h-0')) {

                        setTimeout(() => {
                            loading_watchs_items()
                            loading_watchs_sidbar()
                        }, 350);
                    } else {
                        loading_watchs_items()
                        loading_watchs_sidbar()
                    }
                    watchs_drapdown_item.classList.toggle('md:max-h-0')
                    watchs_drapdown_item.classList.toggle('md:min-h-0')
                    watchs_drapdown_item.classList.toggle('md:max-h-[84vh]')
                    watchs_drapdown_item.classList.toggle('md:min-h-[67vh]')
                    // watchs_drapdown_item.classList.add('delay-250')

                    // watchs_drapdown_item.classList.toggle('delay-300')
                    watchs_drapdown_item.classList.toggle('md:pb-6')
                    watchs_drapdown_close_black.classList.toggle('invisible')
                    watchs_drapdown_close_black.classList.toggle('opacity-0')
                    watchs_drapdown_select.classList.toggle('w-0')
                    watchs_drapdown_select.classList.toggle('w-full')




                }
                if (state == 'close') {
                    loading_watchs_items()
                    loading_watchs_sidbar()
                    watchs_drapdown_item.classList.add('md:delay-500')
                    watchs_drapdown_item.classList.add('md:max-h-0')
                    watchs_drapdown_item.classList.add('md:min-h-0')
                    watchs_drapdown_item.classList.remove('md:max-h-[84vh]')
                    watchs_drapdown_item.classList.remove('md:min-h-[67vh]')
                    // watchs_drapdown_item.classList.remove('delay-250')
                    watchs_drapdown_item.classList.remove('max-md:pb-6')
                    watchs_drapdown_close_black.classList.add('invisible')
                    watchs_drapdown_close_black.classList.add('opacity-0')
                    watchs_drapdown_select.classList.add('w-0')
                    watchs_drapdown_select.classList.remove('w-full')


                }

            }

            function loading_watchs_items() {
                let ll = 50
                const item_invisibled = document.querySelectorAll('.item_invisible')
                item_invisibled.forEach(item => {
                    if (!item.classList.contains('delay-[' + ll + 'ms]')) {
                        item.classList.add('delay-[' + ll + 'ms]')
                    }
                    item.classList.toggle('opacity-0')
                    item.classList.toggle('invisible')
                    item.classList.toggle('translate-y-5')
                    ll = ll + 50
                })
            }

            function loading_watchs_sidbar() {
                const item_invisibled2 = document.querySelectorAll('.item_invisible2')
                let m = item_invisibled2.length
                let ll = m * 50
                // console.log(m)
                item_invisibled2.forEach(item => {

                    if (!item.classList.contains('delay-[' + ll + 'ms]')) {
                        item.classList.add('delay-[' + ll + 'ms]')
                    }
                    item.classList.toggle('opacity-0')
                    item.classList.toggle('invisible')
                    item.classList.toggle('translate-x-10')
                    ll = ll - 50
                })
            }


            function loading_watchs_items_hidden() {

                const item_invisibled = document.querySelectorAll('.item_invisible')
                // const item_invisibled2 = document.querySelectorAll('.item_invisible2')
                item_invisibled.forEach(item => {

                    item.classList.add('opacity-0')
                    item.classList.add('invisible')
                    item.classList.add('translate-y-5')

                })

            }

            function loading_watchs_items_hidden_sidbar() {
                const item_invisibled2 = document.querySelectorAll('.item_invisible2')

                item_invisibled2.forEach(item2 => {


                    item2.classList.add('opacity-0')
                    item2.classList.add('invisible')
                    item2.classList.add('translate-x-10')

                })
            }

            function watch_in_mobile(state) {
                if (state == 'open') {
                    watchs_drapdown_item.classList.remove('max-md:translate-x-full')
                    loading_watchs_sidbar()
                }
                if (state == 'close') {
                    watchs_drapdown_item.classList.add('max-md:translate-x-full')
                    // loading_watchs_sidbar()
                    // console.log('mahdi2222')

                    loading_watchs_items_hidden_sidbar()

                }

            }

            let category_watch_item = document.getElementById('category_watch_item')

            function category_watch_in_mobile(state) {
                if (state == 'open') {
                    category_watch_item.classList.remove('max-md:translate-x-full')
                    setTimeout(() => {
                        loading_watchs_items()
                    }, 250);
                    loading_watchs_items_hidden_sidbar()
                }
                if (state == 'close') {
                    category_watch_item.classList.add('max-md:translate-x-full')
                    setTimeout(() => {
                        loading_watchs_sidbar()
                    }, 250);
                    loading_watchs_items_hidden()

                }
            }

            function hamburger_menu(item) {
                let hamburger_menu_item = document.getElementById('hamburger_menu_item')
                hamburger_menu_item.classList.toggle('translate-x-full')
                item.children[0].classList.toggle('hidden')
                item.children[1].classList.toggle('hidden')
                if (!watchs_drapdown_item.classList.contains('max-md:translate-x-full')) {
                    // console.log('mahdi2')

                    watchs_drapdown_item.classList.add('max-md:translate-x-full')
                    loading_watchs_items_hidden_sidbar()
                }
                if (!category_watch_item.classList.contains('max-md:translate-x-full')) {
                    // console.log('mahdi1')

                    category_watch_item.classList.add('max-md:translate-x-full')
                    loading_watchs_items_hidden()
                }

            }
            let kkkkksdljlk = document.getElementById('kkkkksdljlk')
            console.log(kkkkksdljlk)
             
            let header = document.getElementById('header')
            let hamburger_menu_svg_colse = document.getElementById('hamburger_menu_svg_colse')
            let hamburger_menu_svg = document.getElementById('hamburger_menu_svg')
            let logo_svg = document.getElementById('logo_svg')
            let search_svg = document.getElementById('search_svg')
            let user_svg = document.getElementById('user_svg')
            let list_menu_ul = document.getElementById('list_menu_ul')
            kkkkksdljlk.addEventListener('scroll', function() {
                console.log('sdfkshdfhksdf')

                let new_scroll_h = kkkkksdljlk.scrollTop
                // console.log(new_scroll_h)
                if (kkkkksdljlk.scrollTop > 230 && new_scroll_h >= previus_scroll_h) {
                    // console.log('kjhdkhj')
                    header.classList.add('-translate-y-full')
                    header.classList.remove('bg-[#F4F4F4]')

                    hamburger_menu_svg.classList.remove('text-[#00283c]')
                    hamburger_menu_svg_colse.classList.remove('bg-[#00283c]')
                    logo_svg.classList.remove('fill-[#00283c]')
                    search_svg.classList.remove('fill-[#00283c]')
                    user_svg.classList.remove('fill-[#00283c]')
                    list_menu_ul.classList.remove('text-[#00283c]')

                    hamburger_menu_svg.classList.add('text-white')
                    hamburger_menu_svg_colse.classList.add('bg-white')
                    logo_svg.classList.add('fill-white')
                    search_svg.classList.add('fill-white')
                    user_svg.classList.add('fill-white')
                    list_menu_ul.classList.add('text-white')
                }
                if (kkkkksdljlk.scrollTop > 230 && new_scroll_h <= previus_scroll_h) {
                    // console.log('kjhdkhj')
                    header.classList.remove('-translate-y-full')
                    header.classList.add('bg-[#F4F4F4]')
                    hamburger_menu_svg.classList.add('text-[#00283c]')
                    hamburger_menu_svg_colse.classList.add('bg-[#00283c]')
                    logo_svg.classList.add('fill-[#00283c]')
                    search_svg.classList.add('fill-[#00283c]')
                    user_svg.classList.add('fill-[#00283c]')
                    list_menu_ul.classList.add('text-[#00283c]')

                    hamburger_menu_svg.classList.remove('text-white')
                    hamburger_menu_svg_colse.classList.remove('bg-white')
                    logo_svg.classList.remove('fill-white')
                    search_svg.classList.remove('fill-white')
                    user_svg.classList.remove('fill-white')
                    list_menu_ul.classList.remove('text-white')
                }
                if (kkkkksdljlk.scrollTop < 230) {
                    // console.log('kjhdkhj')
                    // header.classList.remove('-translate-y-full')
                    header.classList.remove('bg-[#F4F4F4]')
                    hamburger_menu_svg.classList.remove('text-[#00283c]')
                    hamburger_menu_svg_colse.classList.remove('bg-[#00283c]')
                    logo_svg.classList.remove('fill-[#00283c]')
                    search_svg.classList.remove('fill-[#00283c]')
                    user_svg.classList.remove('fill-[#00283c]')
                    list_menu_ul.classList.remove('text-[#00283c]')

                    hamburger_menu_svg.classList.add('text-white')
                    hamburger_menu_svg_colse.classList.add('bg-white')
                    logo_svg.classList.add('fill-white')
                    search_svg.classList.add('fill-white')
                    user_svg.classList.add('fill-white')
                    list_menu_ul.classList.add('text-white')
                }

                previus_scroll_h = new_scroll_h
            })

            function pup_up_user_accant(status, item) {
                if (status == 'open') {
                    item.nextElementSibling.classList.remove('invisible')
                    item.nextElementSibling.classList.remove('opacity-0')
                    item.nextElementSibling.classList.remove('translate-y-2')
                    item.previousElementSibling.classList.remove('invisible')
                    item.previousElementSibling.classList.remove('opacity-0')
                }
                if (status == 'colse') {
                    item.nextElementSibling.nextElementSibling.classList.add('invisible')
                    item.nextElementSibling.nextElementSibling.classList.add('opacity-0')
                    item.nextElementSibling.nextElementSibling.classList.add('translate-y-2')
                    item.classList.add('invisible')
                    item.classList.add('opacity-0')
                }

            }

        </script>


     
