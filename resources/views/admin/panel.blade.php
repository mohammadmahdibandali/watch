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
    




 <div class="w-full h-dvh min-h-screen flex justify-end">

        {{-- سایدبار دسکتاپ --}}
        <aside class="hidden lg:flex fixed right-0 top-0 z-50 xl:w-20/100 lg:w-26/100 w-1/2 h-dvh flex-col bg-[#101827] text-white">

            {{-- لوگو --}}
            <div class="px-5 pt-6 pb-5">
                <a href="#" target="_blank" class="flex items-center gap-3">

                    <div
                        class="size-11 rounded-2xl bg-[#FB9413] flex items-center justify-center shadow-lg shadow-[#FB9413]/20">
                        <span class="text-white text-2xl font-black">R</span>
                    </div>

                    <div class="flex flex-col">
                        <span class="text-xl font-black tracking-wide">RINSO</span>
                        <span class="text-[10px] text-slate-400 tracking-widest">PANEL MANAGEMENT</span>
                    </div>
                </a>
            </div>

            <div class="mx-5 border-t border-white/10"></div>

            {{-- لینک صفحه اصلی --}}
            <div class="px-4 pt-5 flex-1 overflow-y-auto py-5 space-y-2" style="scrollbar-width:none;">
                <a href="{{url('/')}}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 transition-all">
                    <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10.5L12 3L21 10.5" />
                        <path d="M5 9.5V20C5 20.55 5.45 21 6 21H18C18.55 21 19 20.55 19 20V9.5" />
                        <path d="M9 21V14H15V21" />
                    </svg>
                    <span class="text-sm font-medium">خانه</span>
                </a>

                <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all bg-[#FB9413] text-white shadow-lg shadow-[#FB9413]/20' 'text-slate-300 hover:bg-white/5 hover:text-white">

                    <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                    </svg>

                    <span class="text-sm font-bold">پروفایل من</span>


                </a>


                <details class="group rounded-xl overflow-hidden" >

                    <summary
                        class="flex items-center gap-3 px-4 py-3 rounded-xl cursor-pointer list-none transition-all">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="8" height="8" rx="2" />
                            <rect x="13" y="3" width="8" height="5" rx="2" />
                            <rect x="13" y="10" width="8" height="11" rx="2" />
                            <rect x="3" y="13" width="8" height="8" rx="2" />
                        </svg>

                        <span class="text-sm font-medium">کاربران</span>

                        <svg viewBox="0 0 24 24" class="size-4 mr-auto transition-transform group-open:rotate-180"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>

                    <div class="pr-5 pt-1 pb-2 space-y-1">
                        <a href="{{url('user/create')}}"
                            class="block px-4 py-2.5 rounded-lg text-xs transition-all bg-[#FB9413]/10 text-slate-400 hover:text-white hover:bg-white/5">
                            ایجاد کاربر جدید
                        </a>

                        <a href="{{url('user/list')}}"
                            class="block px-4 py-2.5 rounded-lg text-xs transition-all
                            bg-[#FB9413]/10 text-slate-400 hover:text-white hover:bg-white/5">
                            لیست کاربران
                        </a>
                    </div>
                </details>
                <details class="group rounded-xl overflow-hidden" >

                    <summary
                        class="flex items-center gap-3 px-4 py-3 rounded-xl cursor-pointer list-none transition-all
                       ">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="8" height="8" rx="2" />
                            <rect x="13" y="3" width="8" height="5" rx="2" />
                            <rect x="13" y="10" width="8" height="11" rx="2" />
                            <rect x="3" y="13" width="8" height="8" rx="2" />
                        </svg>

                        <span class="text-sm font-medium">دسته بندی ها</span>

                        <svg viewBox="0 0 24 24" class="size-4 mr-auto transition-transform group-open:rotate-180"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>

                    <div class="pr-5 pt-1 pb-2 space-y-1">
                        <a href="{{url('category/create')}}"
                            class="block px-4 py-2.5 rounded-lg text-xs transition-all bg-[#FB9413]/10 text-slate-400 hover:text-white hover:bg-white/5">
                            ایجاد دسته بندی  جدید
                        </a>

                        <a href="{{url('category/list')}}"
                            class="block px-4 py-2.5 rounded-lg text-xs transition-all
                            bg-[#FB9413]/10 text-slate-400 hover:text-white hover:bg-white/5">
                            لیست دسته بندی ها
                        </a>
                    </div>
                </details>
                <details class="group rounded-xl overflow-hidden" >

                    <summary
                        class="flex items-center gap-3 px-4 py-3 rounded-xl cursor-pointer list-none transition-all
                       ">

                        <svg viewBox="0 0 24 24" class="size-5 shrink-0" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="3" width="8" height="8" rx="2" />
                            <rect x="13" y="3" width="8" height="5" rx="2" />
                            <rect x="13" y="10" width="8" height="11" rx="2" />
                            <rect x="3" y="13" width="8" height="8" rx="2" />
                        </svg>

                        <span class="text-sm font-medium">محصولات</span>

                        <svg viewBox="0 0 24 24" class="size-4 mr-auto transition-transform group-open:rotate-180"
                            fill="none" stroke="currentColor" stroke-width="2">
                            <path d="m6 9 6 6 6-6" />
                        </svg>
                    </summary>

                    <div class="pr-5 pt-1 pb-2 space-y-1">
                        <a href="{{url('product/create')}}"
                            class="block px-4 py-2.5 rounded-lg text-xs transition-all bg-[#FB9413]/10 text-slate-400 hover:text-white hover:bg-white/5">
                            ایجاد  محصول  جدید
                        </a>

                        <a href="{{url('product/list')}}"
                            class="block px-4 py-2.5 rounded-lg text-xs transition-all
                            bg-[#FB9413]/10 text-slate-400 hover:text-white hover:bg-white/5">
                            لیست  محصولات
                        </a>
                    </div>
                </details>








            </div>

            {{-- پایین سایدبار --}}
            <div class="p-4 border-t border-white/10">
                <div class="rounded-xl bg-white/5 p-3 flex items-center gap-3">
                    <div class="size-9 rounded-xl bg-blue-500/20 text-[#FB9413] flex items-center justify-center">
                        <svg viewBox="0 0 24 24" class="size-5" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3v2M12 19v2M3 12h2M19 12h2" />
                            <circle cx="12" cy="12" r="7" />
                            <path d="m9 12 2 2 4-4" />
                        </svg>
                    </div>

                    <div>
                        <p class="text-xs font-bold text-white">پنل مدیریت رینسو</p>
                        <p class="text-[10px] text-slate-500 mt-1">مدیریت هوشمند صفحه ها</p>
                    </div>
                </div>
            </div>

        </aside>
        <div class="xl:w-80/100 lg:w-74/100 w-full max-h-full overflow-y-auto">
            @yield('panel')
        </div>

 <script>
    let dashboards = document.querySelectorAll(".dashboard")
dashboards.forEach(dashboard => {
    dashboard.children[0].addEventListener('click', () => {
        if (dashboard.children[1].classList.contains('max-h-0')) {
            dashboards.forEach((item) => {
                item.children[1].classList.remove('max-h-[500px]')
                item.children[1].classList.add('max-h-0')
                item.children[0].children[0].classList.remove('rotate-180')
                item.children[0].children[0].classList.add('rotate-0')
            })
            dashboard.children[1].classList.remove('max-h-0')
            dashboard.children[1].classList.add('max-h-[500px]')
            dashboard.children[0].children[0].classList.remove('rotate-0')
            dashboard.children[0].children[0].classList.add('rotate-180')
        } else {
            dashboard.children[1].classList.remove('max-h-[500px]')
            dashboard.children[1].classList.add('max-h-0')
            dashboard.children[0].children[0].classList.remove('rotate-180')
            dashboard.children[0].children[0].classList.add('rotate-0')
        }
    })
})
 </script>
</body>
</html>