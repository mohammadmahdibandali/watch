@extends('document')
@section('content')
@section('title' , 'مشاهده محصول')


<!-- ================= بخش اول: گالری و مشخصات محصول ================= -->
<main class="grid grid-cols-1 md:grid-cols-[7fr_5fr] mt-30">

    <!-- گالری تصاویر (موبایل: اسلایدر / دسکتاپ: زیر هم) -->
    <section class="relative min-w-0 bg-[#f9f8f6] md:col-start-1 md:row-start-1">
        <nav class="absolute top-4 start-4 z-10 text-xs md:start-6">مردانه / کلکسیون / <bdi>TSUYOSA</bdi></nav>
        <div id="slider" class="flex snap-x snap-mandatory overflow-x-auto pt-8 [scrollbar-width:none] md:flex-col md:overflow-visible">
            <button type="button" data-open="0" class="w-full shrink-0 snap-start cursor-zoom-in">
                <img src="{{asset('assets/img/single/NJ0150-56L_Catalog.webp')}}" alt="TSUYOSA front view" class="aspect-[560/500] w-full object-contain">
            </button>
            <button type="button" data-open="1" class="w-full shrink-0 snap-start cursor-zoom-in">
                <img src="{{asset('assets/img/single/NJ0150-56L_Profile.webp')}}" alt="Case back" class="aspect-[560/500] w-full object-contain">
            </button>
            <button type="button" data-open="2" class="w-full shrink-0 snap-start cursor-zoom-in">
                <img src="{{asset('assets/img/single/NJ0150-56L_Profile.webp')}}" alt="Side view" class="aspect-[560/500] w-full object-contain">
            </button>
            <button type="button" data-open="3" class="w-full shrink-0 snap-start cursor-zoom-in">
                <img src="{{asset('assets/img/single/NJ0150-56X_Back.webp')}}" alt="Citizen box" class="aspect-[560/500] w-full object-contain">
            </button>
        </div>
        <!-- نقطه‌های اسلایدر موبایل -->
        <div class="flex justify-center gap-2 py-4 md:hidden">
            <span data-dot class="size-2 rounded-full border border-black bg-black"></span>
            <span data-dot class="size-2 rounded-full border border-black "></span>
            <span data-dot class="size-2 rounded-full border border-black "></span>
            <span data-dot class="size-2 rounded-full border border-black "></span>
        </div>
    </section>

    <!-- مشخصات محصول (در دسکتاپ sticky) -->
    <div class="min-w-0 md:col-start-2 md:row-start-1 md:row-span-2">
        <section class="flex flex-col items-center gap-4 p-4 text-center md:sticky md:top-0 md:items-start md:p-6 md:text-start lg:p-8">

            <!-- امتیاز، نام و ویژگی‌ها -->
            <p class="text-sm text-gray-500">★ ۴٫۸ (۸۵)</p>
            <h1 class="text-3xl">TSUYOSA</h1>
            <div class="flex gap-2 text-xs">
                <span class="rounded-lg bg-[#edebe7] px-3 py-2">اتوماتیک</span>
                <span class="rounded-lg bg-[#edebe7] px-3 py-2">استیل ضدزنگ</span>
            </div>

            <!-- توضیحات -->
            <div class="order-2 md:order-none">
                <p id="description" class="line-clamp-3 text-sm">ساعت اتوماتیک <bdi>TSUYOSA</bdi> از سری <bdi>NJ015</bdi>، استایل اسپرت و فوق‌مدرن را به دست شما می‌آورد. طراحی شیک آن در اندازه‌ی کاربردی ۴۰ میلی‌متر، با قاب و بند استیل نقره‌ای جلوه‌ای چشمگیر دارد.</p>
                <button type="button" id="show-more" class="text-sm underline cursor-pointer md:no-underline">مشاهده بیشتر</button>
            </div>

            <!-- قیمت (در موبایل داخل دکمه است) -->
            <p class="hidden md:block">۳۹۶ دلار <del class="text-gray-400">۴۹۵ دلار</del></p>

            <!-- تاریخ عرضه -->
            <p class="order-1 text-xs md:order-none">تاریخ عرضه: ۲ خرداد ۱۴۰۲ <span title="تاریخ عرضه" class="inline-flex size-4 items-center justify-center rounded-full bg-black text-[10px] text-white">i</span><br>۲۰٪ تخفیف؛ قیمت همان است که می‌بینید.</p>

            <!-- انتخاب سایز و افزودن به سبد -->
            <div class="relative flex w-full flex-col gap-2 md:flex-row">
                <button type="button" id="size-toggle" aria-expanded="false" class="flex h-11 items-center justify-between gap-2 border-t border-b border-black px-3 text-sm cursor-pointer md:w-2/5">
                    <span id="size-label" class="truncate">سایز بند</span>
                    <svg id="size-arrow" class="size-4 transition-transform shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                        <path d="M5 9l7 7 7-7" />
                    </svg>
                </button>
                <p class="text-start text-[11px] md:hidden">حلقه‌های جداشده از بند، همراه ساعت برای شما ارسال می‌شوند.</p>
                <button type="button" class="h-11 flex-1 text-sm bg-[#c61f34] text-white cursor-pointer hover:bg-[#a9192c]">
                    <span class="md:hidden">۳۹۶ دلار <del class="opacity-60">۴۹۵ دلار</del> — </span>افزودن به سبد خرید
                </button>

                <!-- پنل باز شده‌ی سایزها -->
                <div id="size-panel" class="absolute inset-x-0 top-12 z-20 hidden max-h-[60vh] overflow-y-auto border border-black bg-white p-3 text-start">
                    <div class="grid grid-cols-4 gap-2 lg:grid-cols-6">
                        <button type="button" data-size="بدون تنظیم سایز" class="col-span-2 h-16 border border-black text-sm cursor-pointer lg:h-20">بدون تنظیم سایز</button>
                        <button type="button" data-size='۶٫۵ اینچ' class="h-16 border border-black text-sm cursor-pointer lg:h-20">۶٫۵ اینچ</button>
                        <button type="button" data-size='۶٫۷۵ اینچ' class="h-16 border border-black text-sm cursor-pointer lg:h-20">۶٫۷۵ اینچ</button>
                        <button type="button" data-size='۷ اینچ' class="h-16 border border-black text-sm cursor-pointer lg:h-20">۷ اینچ</button>
                        <button type="button" data-size='۷٫۲۵ اینچ' class="h-16 border border-black text-sm cursor-pointer lg:h-20">۷٫۲۵ اینچ</button>
                        <button type="button" data-size='۷٫۵ اینچ' class="h-16 border border-black text-sm cursor-pointer lg:h-20">۷٫۵ اینچ</button>
                        <button type="button" data-size='۷٫۷۵ اینچ' class="h-16 border border-black text-sm cursor-pointer lg:h-20">۷٫۷۵ اینچ</button>
                        <button type="button" data-size='۸ اینچ' class="h-16 border border-black text-sm cursor-pointer lg:h-20">۸ اینچ</button>
                        <button type="button" data-size='۸٫۲۵ اینچ' class="h-16 border border-black text-sm cursor-pointer lg:h-20">۸٫۲۵ اینچ</button>
                        <button type="button" data-size='۸٫۵ اینچ' class="h-16 border border-black text-sm cursor-pointer lg:h-20">۸٫۵ اینچ</button>
                        <button type="button" data-size='۸٫۷۵ اینچ' class="h-16 border border-black text-sm cursor-pointer lg:h-20">۸٫۷۵ اینچ</button>
                        <button type="button" data-size='۹ اینچ' class="h-16 border border-black text-sm cursor-pointer lg:h-20">۹ اینچ</button>
                    </div>
                    <p class="mt-3 text-xs">حلقه‌های جداشده از بند، همراه ساعت برای شما ارسال می‌شوند.</p>
                    <p class="mt-1 text-xs">* تنظیم سایز بند ۲ تا ۳ روز کاری به زمان آماده‌سازی اضافه می‌کند</p>
                </div>
            </div>

            <!-- لینک‌های راهنما -->
            <div class="order-3 grid w-full grid-cols-3 gap-2 pt-2 md:order-none">
                <a href="#" class="flex flex-col items-center gap-2 text-center text-xs md:flex-row md:text-start">
                    <svg class="size-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                        <path d="M6 4h12M6 9h12M6 14h12M5 20h14" />
                    </svg><span>راهنمای<br>تنظیم</span>
                </a>
                <a href="#details" class="flex flex-col items-center gap-2 text-center text-xs md:flex-row md:text-start">
                    <svg class="size-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                        <circle cx="12" cy="12" r="6" />
                        <path d="M9 7V2h6v5M9 17v5h6v-5" />
                    </svg><span>مشخصات<br>فنی</span>
                </a>
                <a href="#" class="flex flex-col items-center gap-2 text-center text-xs md:flex-row md:text-start">
                    <svg class="size-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                        <path d="M8 3h8v18H8zM8 7h4M8 11h4M8 15h4" />
                    </svg><span>راهنمای سایز</span>
                </a>
            </div>
        </section>
    </div>

    <!-- عکس اول روی مچ -->
    <div class="min-w-0 md:col-start-1 md:row-start-2">
        <button type="button" data-open="4" class="block size-full cursor-zoom-in">
            <img src="{{asset('assets/img/single/NJ0150-56L_Lifestyle_PDP_Alt.webp')}}" alt="ساعت روی مچ" class="size-full object-cover">
        </button>
    </div>

    <!-- عکس دوم روی مچ (همراه عکس اول بالا می‌آید و روی مشخصات قرار می‌گیرد) -->
    <div class="relative z-10 min-w-0 md:col-start-2 md:row-start-2">
        <button type="button" data-open="5" class="block size-full cursor-zoom-in">
            <img src="{{asset('assets/img/single/NJ0150-56L_Lifestyle_PDP_Alt_2.webp')}}" alt="ساعت روی مچ با دست در جیب" class="size-full object-cover">
        </button>
    </div>

</main>

<!-- ================= بخش دوم: جزئیات بیشتر ================= -->
<section id="details" class="mx-auto grid w-10/12 gap-8 py-16 md:grid-cols-2 md:px-6 lg:py-32">
    <div>
        <h2 class="text-center text-xl md:text-start">جزئیات بیشتر</h2>
        <img src="{{asset('assets/img/single/NJ0150_56L_Diagram.webp')}}" alt="طرح خطی ساعت" class="mx-auto mt-6 w-52 lg:w-64">
    </div>
    <div class="grid content-start gap-8 lg:grid-cols-2">
        <div class="space-y-10">
            <div class="flex gap-4">
                <svg class="size-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                    <path d="M4 4v16M8 4v16M11 4v16M15 4v16M18 4v16M21 4v16" />
                </svg>
                <div class="space-y-2 text-sm">
                    <h3 class="font-medium">مدل و موتور</h3>
                    <p>مدل: <bdi>NJ0150-56L</bdi></p>
                    <p>موتور: ۸۲۱۰ اتوماتیک</p>
                    <p>موتورهای مکانیکی با آزاد شدن فنر کوک‌شده کار می‌کنند و هرگز به باتری نیاز ندارند. موتورهای اتوماتیک وزنه‌ای نوسانی دارند که با حرکت دست، فنر را کوک می‌کند.</p>
                </div>
            </div>
            <div class="flex gap-4">
                <svg class="size-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                    <path d="M8 2h8v20H8zM8 7h8M8 12h8M8 17h8" />
                </svg>
                <div class="space-y-2 text-sm">
                    <h3 class="font-medium">بند و قفل</h3>
                    <p>نوع بند: دستبندی استیل ضدزنگ</p>
                    <p>قفل: تاشو با دکمه‌های فشاری</p>
                </div>
            </div>
            <div class="flex gap-4">
                <svg class="size-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                    <circle cx="12" cy="12" r="7" />
                    <path d="M9 6V1h6v5M9 18v5h6v-5" />
                </svg>
                <div class="space-y-2 text-sm">
                    <h3 class="font-medium">قاب و ابعاد</h3>
                    <p>عرض قاب: ۴۰ میلی‌متر</p>
                    <p>عرض لاگ: ۹٫۱ میلی‌متر</p>
                    <p>جنس قاب: استیل ضدزنگ نقره‌ای</p>
                    <p>مقاومت در برابر آب: ۵۰ متر / ۵ بار (مناسب شنا در آب آرام)</p>
                </div>
            </div>
            <div class="flex gap-4">
                <svg class="size-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M14 8l3 3" />
                </svg>
                <div class="space-y-2 text-sm">
                    <h3 class="font-medium">شیشه</h3>
                    <p>جنس: کریستال سافایر</p>
                    <p>سختی و مقاومت بسیار بالا در برابر خط و خش</p>
                </div>
            </div>
        </div>
        <div class="space-y-10">
            <div class="flex gap-4">
                <svg class="size-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 3v3M12 18v3M3 12h3M18 12h3" />
                </svg>
                <div class="space-y-2 text-sm">
                    <h3 class="font-medium">صفحه و جزئیات</h3>
                    <p>رنگ صفحه: آبی</p>
                    <p>جزئیات: برنج</p>
                </div>
            </div>
            <div class="flex gap-4">
                <svg class="size-6 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                    <circle cx="12" cy="12" r="4" />
                    <circle cx="12" cy="12" r="9" stroke-dasharray="4 2" />
                </svg>
                <div class="space-y-2 text-sm">
                    <h3 class="font-medium">عملکردهای موتور</h3>
                    <p>سه عقربه با تاریخ</p>
                    <p>اتوماتیک</p>
                    <p>۴۲ ساعت ذخیره انرژی</p>
                    <p>توقف ثانیه‌شمار</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ================= بخش سوم: نظرات کاربران ================= -->
<section class="mx-auto grid w-10/12 gap-8 py-10 md:px-6 lg:grid-cols-[2fr_3fr]">

    <!-- خلاصه‌ی امتیاز و عکس‌های کاربران -->
    <div class="min-w-0 lg:border-e lg:border-gray-300 lg:pe-8">
        <h2 class="text-xl">نظرات کاربران</h2>
        <div class="mt-3 flex flex-col gap-4 xl:flex-row xl:gap-8">
            <div>
                <div class="flex items-center justify-between gap-4 lg:block">
                    <p class="text-5xl lg:text-2xl">۴٫۸۵</p>
                    <p class="hidden text-xs text-gray-500 lg:block">از ۵</p>
                    <button type="button" data-review-open="0" class="px-6 py-3 text-sm lg:hidden bg-[#c61f34] text-white cursor-pointer hover:bg-[#a9192c]">ورود برای ثبت نظر</button>
                </div>
                <p class="text-sm text-gray-500 lg:hidden">بر اساس ۸۵ نظر</p>
            </div>
            <div class="text-xs leading-5">
                <p class="mb-2">خلاصه‌شده توسط هوش مصنوعی</p>
                <p>کاربران صفحه‌ی خیره‌کننده‌ی ساعت را به‌خاطر ظاهر شیک و بازتاب زیبای نور تحسین می‌کنند و رنگ آبی تیره‌ی آن را غنی، همه‌کاره و لوکس می‌دانند. خوانایی و وضوح بالا از ویژگی‌های برجسته‌ی آن است. بدنه‌ی استیل باکیفیت، حسی گران‌قیمت را با قیمتی مناسب ارائه می‌کند و ساخت خوب و دوام آن فراتر از انتظار بوده است. راحتی در استفاده‌ی روزمره و طراحی ماندگار، آن را به ساعتی بسیار پیشنهادی تبدیل کرده است.</p>
            </div>
        </div>

        <!-- گالری عکس کاربران -->
        <div class="mt-8 flex gap-3 overflow-x-auto lg:grid lg:grid-cols-3 lg:border-t lg:border-gray-300 lg:pt-8">
            <button type="button" data-review-open="0" aria-label="نمایش عکس‌های کاربران" class="flex aspect-square w-[45%] md:w-[23%] shrink-0 items-center justify-center cursor-pointer lg:w-full"><svg class="size-2/3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                    <rect x="2" y="2" width="20" height="20" rx="6" />
                    <circle cx="12" cy="12" r="5" />
                    <circle cx="17.5" cy="6.5" r="1.2" />
                </svg></button>
                <button type="button" data-review-open="0" class="aspect-square w-[45%] md:w-[23%] shrink-0 cursor-zoom-in lg:w-full"><img src="{{asset('assets/img/single/create (1).webp')}}" alt="Customer photo 1" loading="lazy" class="size-full object-cover"></button>
            <button type="button" data-review-open="1" class="aspect-square w-[45%] md:w-[23%] shrink-0 cursor-zoom-in lg:w-full"><img src="{{asset('assets/img/single/create (2).webp')}}" alt="Customer photo 2" loading="lazy" class="size-full object-cover"></button>
            <button type="button" data-review-open="2" class="aspect-square w-[45%] md:w-[23%] shrink-0 cursor-zoom-in lg:w-full"><img src="{{asset('assets/img/single/create (3).webp')}}" alt="Customer photo 3" loading="lazy" class="size-full object-cover"></button>
            <button type="button" data-review-open="3" class="aspect-square w-[45%] md:w-[23%] shrink-0 cursor-zoom-in lg:w-full"><img src="{{asset('assets/img/single/create (4).webp')}}" alt="Customer photo 4" loading="lazy" class="size-full object-cover"></button>
            <button type="button" data-review-open="4" class="aspect-square w-[45%] md:w-[23%] shrink-0 cursor-zoom-in lg:w-full"><img src="{{asset('assets/img/single/create (5).webp')}}" alt="Customer photo 5" loading="lazy" class="size-full object-cover"></button>
            <button type="button" data-review-open="5" class="aspect-square w-[45%] md:w-[23%] shrink-0 cursor-zoom-in lg:w-full"><img src="{{asset('assets/img/single/create (6).webp')}}" alt="Customer photo 6" loading="lazy" class="size-full object-cover"></button>
            <button type="button" data-review-open="6" class="aspect-square w-[45%] md:w-[23%] shrink-0 cursor-zoom-in lg:w-full"><img src="{{asset('assets/img/single/create (7).webp')}}" alt="Customer photo 7" loading="lazy" class="size-full object-cover"></button>
            <button type="button" data-review-open="7" class="aspect-square w-[45%] md:w-[23%] shrink-0 cursor-zoom-in lg:w-full"><img src="{{asset('assets/img/single/create (8).webp')}}" alt="Customer photo 8" loading="lazy" class="size-full object-cover"></button>
            <button type="button" data-review-open="8" class="aspect-square w-[45%] md:w-[23%] shrink-0 cursor-zoom-in lg:w-full"><img src="{{asset('assets/img/single/create (9).webp')}}" alt="Customer photo 9" loading="lazy" class="size-full object-cover"></button>
            <button type="button" data-review-open="9" class="aspect-square w-[45%] md:w-[23%] shrink-0 cursor-zoom-in lg:w-full"><img src="{{asset('assets/img/single/create (10).webp')}}" alt="Customer photo 10" loading="lazy" class="size-full object-cover"></button>
            <button type="button" data-review-open="10" class="aspect-square w-[45%] md:w-[23%] shrink-0 cursor-zoom-in lg:w-full"><img src="{{asset('assets/img/single/create.webp')}}" alt="Customer photo 11" loading="lazy" class="size-full object-cover"></button>
        </div>
        <button type="button" data-review-open="0" class="mt-8 hidden w-full py-2 text-sm lg:block bg-[#c61f34] text-white cursor-pointer hover:bg-[#a9192c]">ورود برای ثبت نظر</button>
    </div>

    <!-- لیست نظرات -->
    <div class="min-w-0">
        <div class="mb-6 flex items-center justify-between gap-4">
            <p class="hidden text-sm lg:block">بر اساس ۸۵ نظر</p>
            <select id="sort" aria-label="مرتب‌سازی نظرات" class="w-full border border-black p-2 text-sm lg:w-40">
                <option value="">مرتب‌سازی</option>
                <option value="newest">جدیدترین</option>
                <option value="oldest">قدیمی‌ترین</option>
            </select>
        </div>
        <div id="reviews" class="space-y-3">
            <article data-date="2026-12-18" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">بهترین ساعتی که تا حالا خریده‌ام</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">مثل اسمیگل و حلقه‌اش با این ساعت زیبا رفتار می‌کنم؛ نمی‌توانم از نگاه کردن به آن دست بکشم و هر روز همه‌جا می‌بندمش.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>هوگو</b> <span class="text-gray-500">خریدار تأییدشده (آمریکا)</span></p>
                    <time class="text-gray-500">۲۷ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-12-16" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">t-ip2</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">r</p>
                <svg class="my-4 size-20 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3">
                    <rect x="2" y="2" width="20" height="20" rx="6" />
                    <circle cx="12" cy="12" r="5" />
                    <circle cx="17.5" cy="6.5" r="1.2" />
                </svg>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>A B</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۵ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-12-16" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">t-ip</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">r</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>A B</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۵ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-12-16" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">t</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">r</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>A B</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۵ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-12-16" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">t</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">r</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>A B</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۵ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-12-16" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">t</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">r</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>A B</b> <span class="text-gray-500">(آمریکا)</span></p>
                    <time class="text-gray-500">۲۵ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-12-16" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">t</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">r</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>N</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۵ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-12-08" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">تجربه‌ی عالی</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">اندازه‌اش دقیق است و ساعت را دوست دارم. اول مدل ۳۷ میلی‌متری را گرفتم و با ۴۰ میلی‌متری تعویض کردم؛ مرجوع کردنش خیلی راحت بود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>لوک</b> <span class="text-gray-500">خریدار تأییدشده (آمریکا)</span></p>
                    <time class="text-gray-500">۱۷ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-12-03" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">اولین ساعت مکانیکی من؛ بسیار راضی‌ام</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">دنبال اولین ساعت مکانیکی‌ام بودم و چیزی بیشتر از یک «ساعت شروع» می‌خواستم. ظاهرش عالی است، خیلی بزرگ نیست و خوب کار می‌کند. حتی اگر بعداً ساعت حرفه‌ای‌تری بخرم، باز هم از این استفاده می‌کنم.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر اینترنتی</b> <span class="text-gray-500">خریدار تأییدشده (آمریکا)</span></p>
                    <time class="text-gray-500">۱۲ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-30" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۱۰</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۹ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-30" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۱۱</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۹ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-29" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۱۲</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۸ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-29" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۱۳</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۸ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-28" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۱۴</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۷ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-28" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۱۵</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۷ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-27" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۱۶</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۶ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-27" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۱۷</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۶ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-26" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۱۸</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۵ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-26" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۱۹</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۵ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-25" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۲۰</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۴ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-25" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۲۱</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۴ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-24" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۲۲</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۳ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-24" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۲۳</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۳ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-23" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۲۴</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-23" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۲۵</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-22" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۲۶</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۱ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-22" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۲۷</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۱ آذر ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-21" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۲۸</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۳۰ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-21" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۲۹</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۳۰ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-20" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۳۰</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۹ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-20" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۳۱</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۹ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-19" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۳۲</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۸ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-19" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۳۳</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۸ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-18" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۳۴</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۷ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-18" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۳۵</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۷ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-17" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۳۶</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۶ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-17" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۳۷</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۶ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-16" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۳۸</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۵ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-16" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۳۹</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۵ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-15" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۴۰</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۴ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-15" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۴۱</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۴ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-14" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۴۲</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۳ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-14" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۴۳</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۳ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-13" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۴۴</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۲ آبان ۱۴۰۵</time>
                </div>
            </article>
            <article data-date="2026-11-13" class="flex flex-col gap-3 rounded-lg bg-[#edebe7] p-4 lg:p-5">
                <div class="flex flex-col-reverse gap-2 lg:flex-row lg:justify-between">
                    <h3 class="font-medium">نظر نمونه ۴۵</h3>
                    <span class="text-amber-400" aria-label="۵ از ۵">★★★★★</span>
                </div>
                <p class="text-sm">متن آزمایشی؛ با نظر واقعی جایگزین شود.</p>
                <div class="flex flex-col gap-1 text-xs lg:flex-row lg:justify-between">
                    <p><b>کاربر نمونه</b> <span class="text-gray-500"></span></p>
                    <time class="text-gray-500">۲۲ آبان ۱۴۰۵</time>
                </div>
            </article>
        </div>

        <!-- شماره صفحه‌های نظرات -->
        <nav aria-label="صفحه‌های نظرات" class="mt-4 flex items-center justify-center gap-4 text-sm">
            <button type="button" id="page-prev" aria-label="صفحه قبل" class="px-2 text-2xl cursor-pointer disabled:cursor-default disabled:text-gray-300">‹</button>
            <button type="button" data-page="1" class="cursor-pointer border-b border-transparent">۱</button>
            <button type="button" data-page="2" class="cursor-pointer border-b border-transparent">۲</button>
            <button type="button" data-page="3" class="cursor-pointer border-b border-transparent">۳</button>
            <button type="button" data-page="4" class="cursor-pointer border-b border-transparent">۴</button>
            <button type="button" data-page="5" class="cursor-pointer border-b border-transparent">۵</button>
            <button type="button" id="page-next" aria-label="صفحه بعد" class="px-2 text-2xl cursor-pointer disabled:cursor-default disabled:text-gray-300">›</button>
        </nav>
    </div>
</section>

<!-- ================= پاپ‌آپ تمام‌صفحه‌ی گالری ================= -->
<div id="popup" role="dialog" aria-modal="true" aria-label="گالری محصول" class="fixed inset-0 z-50 hidden bg-[#eaeaea]">

    <!-- عکس‌های بزرگ (موبایل: عمودی / دسکتاپ: افقی) -->
    <div id="track" class="absolute inset-x-0 top-20 bottom-0 flex snap-y flex-col overflow-auto select-none [scrollbar-width:none] md:top-0 md:snap-none md:flex-row md:cursor-grab">
        <div data-slide class="h-[80%] w-full shrink-0 snap-start border-b border-white md:h-full md:w-1/2 md:border-e md:border-b-0 bg-[#f9f8f6]">
            <img src="{{asset('assets/img/single/NJ0150-56L_Catalog.webp')}}" alt="نمای روبه‌روی TSUYOSA" draggable="false" class="size-full object-contain">
        </div>
        <div data-slide class="h-[80%] w-full shrink-0 snap-start border-b border-white md:h-full md:w-1/2 md:border-e md:border-b-0 bg-[#f9f8f6]">
            <img src="{{asset('assets/img/single/NJ0150-56L_Profile.webp')}}" alt="پشت قاب" draggable="false" class="size-full object-contain">
        </div>
        <div data-slide class="h-[80%] w-full shrink-0 snap-start border-b border-white md:h-full md:w-1/2 md:border-e md:border-b-0 bg-[#f9f8f6]">
            <img src="{{asset('assets/img/single/NJ0150-56X_Back.webp')}}" alt="نمای کناری" draggable="false" class="size-full object-contain">
        </div>
        <div data-slide class="h-[80%] w-full shrink-0 snap-start border-b border-white md:h-full md:w-1/2 md:border-e md:border-b-0 bg-[#f9f8f6]">
            <img src="{{asset('assets/img/single/BOX-CIT-26_Box_Set.webp')}}" alt="جعبه سیتیزن" draggable="false" class="size-full object-contain">
        </div>
        <div data-slide class="h-[80%] w-full shrink-0 snap-start border-b border-white md:h-full md:w-1/2 md:border-e md:border-b-0 bg-[#f9f8f6]">
            <img src="{{asset('assets/img/single/NJ0150-56L_Lifestyle_PDP_Alt.webp')}}" alt="ساعت روی مچ" draggable="false" class="size-full object-cover">
        </div>
        <div data-slide class="h-[80%] w-full shrink-0 snap-start border-b border-white md:h-full md:w-1/2 md:border-e md:border-b-0 bg-[#f9f8f6]">
            <img src="{{asset('assets/img/single/NJ0150-56L_Lifestyle_PDP_Alt_2.webp')}}" alt="ساعت روی مچ با دست در جیب" draggable="false" class="size-full object-cover">
        </div>
    </div>

    <!-- عکس‌های کوچک -->
    <div class="absolute top-4 start-4 flex max-w-[calc(100%-5.5rem)] gap-2 overflow-x-auto">
        <button type="button" data-thumb="0" aria-label="نمای روبه‌روی TSUYOSA" class="size-10 shrink-0 border-2 border-transparent bg-white cursor-pointer md:size-16">
            <img src="{{asset('assets/img/single/NJ0150-56L_Catalog.webp')}}" alt="" class="size-full object-cover">
        </button>
        <button type="button" data-thumb="1" aria-label="پشت قاب" class="size-10 shrink-0 border-2 border-transparent bg-white cursor-pointer md:size-16">
            <img src="{{asset('assets/img/single/NJ0150-56L_Profile.webp')}}" alt="" class="size-full object-cover">
        </button>
        <button type="button" data-thumb="2" aria-label="نمای کناری" class="size-10 shrink-0 border-2 border-transparent bg-white cursor-pointer md:size-16">
            <img src="{{asset('assets/img/single/NJ0150-56X_Back.webp')}}" alt="" class="size-full object-cover">
        </button>
        <button type="button" data-thumb="3" aria-label="جعبه سیتیزن" class="size-10 shrink-0 border-2 border-transparent bg-white cursor-pointer md:size-16">
            <img src="{{asset('assets/img/single/BOX-CIT-26_Box_Set.webp')}}" alt="" class="size-full object-cover">
        </button>
        <button type="button" data-thumb="4" aria-label="ساعت روی مچ" class="size-10 shrink-0 border-2 border-transparent bg-white cursor-pointer md:size-16">
            <img src="{{asset('assets/img/single/NJ0150-56L_Lifestyle_PDP_Alt.webp')}}" alt="" class="size-full object-cover">
        </button>
        <button type="button" data-thumb="5" aria-label="ساعت روی مچ با دست در جیب" class="size-10 shrink-0 border-2 border-transparent bg-white cursor-pointer md:size-16">
            <img src="{{asset('assets/img/single/NJ0150-56L_Lifestyle_PDP_Alt_2.webp')}}" alt="" class="size-full object-cover">
        </button>
    </div>

    <!-- دکمه‌ی بستن -->
    <button type="button" id="close" aria-label="بستن" class="absolute top-4 end-4 size-12 bg-white text-2xl shadow cursor-pointer md:size-14">×</button>

    <!-- دکمه‌های قبلی و بعدی -->
    <div class="absolute end-4 bottom-4 flex gap-3">
        <button type="button" id="prev" aria-label="قبلی" class="size-14 bg-white text-xl shadow cursor-pointer disabled:cursor-default disabled:bg-gray-300 disabled:text-gray-500"><span class="inline-block -rotate-90 md:rotate-0">→</span></button>
        <button type="button" id="next" aria-label="بعدی" class="size-14 bg-white text-xl shadow cursor-pointer disabled:cursor-default disabled:bg-gray-300 disabled:text-gray-500"><span class="inline-block -rotate-90 md:rotate-0">←</span></button>
    </div>
</div>

<!-- ================= پاپ‌آپ عکس‌های کاربران ================= -->
<div id="review-popup" role="dialog" aria-modal="true" aria-label="عکس‌های کاربران" class="fixed inset-0 z-50 hidden flex-col items-center justify-center gap-4 bg-black/90 p-4">
    <button type="button" id="review-close" aria-label="بستن" class="absolute top-4 end-4 size-12 bg-white text-2xl cursor-pointer">×</button>
    <img id="review-image" src="images/review-1.jpg" alt="عکس کاربر" class="aspect-square w-full max-w-[min(32rem,60vh)] object-cover">
    <div class="flex items-center gap-6 text-white">
        <button type="button" id="review-prev" aria-label="عکس قبلی" class="size-12 bg-white text-xl text-black cursor-pointer disabled:opacity-30">→</button>
        <p id="review-count" class="text-sm"></p>
        <button type="button" id="review-next" aria-label="عکس بعدی" class="size-12 bg-white text-xl text-black cursor-pointer disabled:opacity-30">←</button>
    </div>
    <div class="flex max-w-full shrink-0 gap-2 overflow-x-auto">
        <button type="button" data-review-thumb="0" aria-label="عکس 1" class="size-12 shrink-0 border-2 border-transparent cursor-pointer"><img src="{{asset('assets/img/single/create (1).webp')}}" alt="" class="size-full object-cover"></button>
        <button type="button" data-review-thumb="1" aria-label="عکس 2" class="size-12 shrink-0 border-2 border-transparent cursor-pointer"><img src="{{asset('assets/img/single/create (2).webp')}}" alt="" class="size-full object-cover"></button>
        <button type="button" data-review-thumb="2" aria-label="عکس 3" class="size-12 shrink-0 border-2 border-transparent cursor-pointer"><img src="{{asset('assets/img/single/create (3).webp')}}" alt="" class="size-full object-cover"></button>
        <button type="button" data-review-thumb="3" aria-label="عکس 4" class="size-12 shrink-0 border-2 border-transparent cursor-pointer"><img src="{{asset('assets/img/single/create (4).webp')}}" alt="" class="size-full object-cover"></button>
        <button type="button" data-review-thumb="4" aria-label="عکس 5" class="size-12 shrink-0 border-2 border-transparent cursor-pointer"><img src="{{asset('assets/img/single/create (5).webp')}}" alt="" class="size-full object-cover"></button>
        <button type="button" data-review-thumb="5" aria-label="عکس 6" class="size-12 shrink-0 border-2 border-transparent cursor-pointer"><img src="{{asset('assets/img/single/create (6).webp')}}" alt="" class="size-full object-cover"></button>
        <button type="button" data-review-thumb="6" aria-label="عکس 7" class="size-12 shrink-0 border-2 border-transparent cursor-pointer"><img src="{{asset('assets/img/single/create (7).webp')}}" alt="" class="size-full object-cover"></button>
        <button type="button" data-review-thumb="7" aria-label="عکس 8" class="size-12 shrink-0 border-2 border-transparent cursor-pointer"><img src="{{asset('assets/img/single/create (8).webp')}}" alt="" class="size-full object-cover"></button>
        <button type="button" data-review-thumb="8" aria-label="عکس 9" class="size-12 shrink-0 border-2 border-transparent cursor-pointer"><img src="{{asset('assets/img/single/create (9).webp')}}" alt="" class="size-full object-cover"></button>
        <button type="button" data-review-thumb="9" aria-label="عکس 10" class="size-12 shrink-0 border-2 border-transparent cursor-pointer"><img src="{{asset('assets/img/single/create (10).webp')}}" alt="" class="size-full object-cover"></button>
        <button type="button" data-review-thumb="10" aria-label="عکس 11" class="size-12 shrink-0 border-2 border-transparent cursor-pointer"><img src="{{asset('assets/img/single/create.webp')}}" alt="" class="size-full object-cover"></button>
    </div>
</div>

<script>
    // ================= انتخاب سایز =================
    const sizeToggle = document.getElementById('size-toggle');
    const sizePanel = document.getElementById('size-panel');
    const sizeLabel = document.getElementById('size-label');
    const sizeArrow = document.getElementById('size-arrow');
    const sizeButtons = document.querySelectorAll('[data-size]');

    // باز و بسته کردن پنل سایز
    function toggleSizePanel() {
        sizePanel.classList.toggle('hidden');
        sizeArrow.classList.toggle('rotate-180');
        sizeToggle.setAttribute('aria-expanded', !sizePanel.classList.contains('hidden'));
    }

    sizeToggle.addEventListener('click', toggleSizePanel);

    sizeButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            // رنگ همه دکمه‌ها را پاک کن
            sizeButtons.forEach(function(item) {
                item.classList.remove('bg-black', 'text-white');
            });

            // دکمه انتخاب شده را مشکی کن
            button.classList.add('bg-black', 'text-white');
            sizeLabel.textContent = button.dataset.size;
            toggleSizePanel();
        });
    });

    // ================= دکمه Show More =================
    const description = document.getElementById('description');
    const showMore = document.getElementById('show-more');

    showMore.addEventListener('click', function() {
        description.classList.toggle('line-clamp-3');

        if (description.classList.contains('line-clamp-3')) {
            showMore.textContent = 'مشاهده بیشتر';
        } else {
            showMore.textContent = 'مشاهده کمتر';
        }
    });

    // ================= نقطه‌های اسلایدر موبایل =================
    const slider = document.getElementById('slider');
    const dots = document.querySelectorAll('[data-dot]');

    slider.addEventListener('scroll', function() {
        // شماره عکسی که الان دیده می‌شود
        const index = Math.round(Math.abs(slider.scrollLeft) / slider.clientWidth);

        dots.forEach(function(dot, i) {
            dot.classList.toggle('bg-black', i === index);
        });
    });

    // ================= پاپ‌آپ گالری =================
    const popup = document.getElementById('popup');
    const track = document.getElementById('track');
    const slides = document.querySelectorAll('[data-slide]');
    const thumbs = document.querySelectorAll('[data-thumb]');
    const prevButton = document.getElementById('prev');
    const nextButton = document.getElementById('next');
    let currentIndex = 0;

    // عکسی که کاربر خودش انتخاب کرده (با عکس کوچک یا دکمه)
    let selectedIndex = null;

    // در موبایل اسکرول عمودی است و در دسکتاپ افقی
    // چون صفحه راست‌به‌چپ است، scrollLeft در اسکرول افقی منفی می‌شود
    function isMobile() {
        return window.innerWidth < 768;
    }

    // شماره عکسی که الان در ابتدای صفحه است
    function getScrollIndex() {
        if (isMobile()) {
            return Math.round(track.scrollTop / slides[0].offsetHeight);
        }
        return Math.round(Math.abs(track.scrollLeft) / slides[0].offsetWidth);
    }

    // آیا به آخر گالری رسیده‌ایم؟
    function isAtEnd() {
        if (isMobile()) {
            return track.scrollTop + track.clientHeight >= track.scrollHeight - 2;
        }
        return Math.abs(track.scrollLeft) + track.clientWidth >= track.scrollWidth - 2;
    }

    // عکس کوچک فعال و وضعیت دکمه‌ها را مشخص کن
    function updateGallery() {
        let activeIndex = getScrollIndex();

        if (selectedIndex !== null) {
            activeIndex = selectedIndex;
        } else if (isAtEnd()) {
            activeIndex = slides.length - 1;
        }

        thumbs.forEach(function(thumb, i) {
            thumb.classList.toggle('border-black', i === activeIndex);
            thumb.classList.toggle('border-transparent', i !== activeIndex);
        });

        prevButton.disabled = getScrollIndex() === 0;
        nextButton.disabled = isAtEnd();
    }

    // اسکرول به عکس مورد نظر
    // در موبایل فقط top اثر دارد و در دسکتاپ فقط left
    function goTo(index, behavior) {
        selectedIndex = index;
        track.scrollTo({
            left: -index * slides[0].offsetWidth,
            top: index * slides[0].offsetHeight,
            behavior: behavior
        });
        updateGallery();
    }

    function openPopup(index) {
        popup.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        goTo(index, 'instant');
    }

    function closePopup() {
        popup.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // کلیک روی عکس‌های صفحه
    document.querySelectorAll('[data-open]').forEach(function(button) {
        button.addEventListener('click', function() {
            openPopup(Number(button.dataset.open));
        });
    });

    // کلیک روی عکس‌های کوچک
    thumbs.forEach(function(thumb) {
        thumb.addEventListener('click', function() {
            goTo(Number(thumb.dataset.thumb), 'smooth');
        });
    });

    prevButton.addEventListener('click', function() {
        goTo(getScrollIndex() - 1, 'smooth');
    });

    nextButton.addEventListener('click', function() {
        goTo(getScrollIndex() + 1, 'smooth');
    });

    track.addEventListener('scroll', updateGallery);

    // وقتی کاربر خودش با انگشت یا موس اسکرول می‌کند
    track.addEventListener('touchstart', function() {
        selectedIndex = null;
    });

    // ---------- اسکرول با چرخ موس ----------
    track.addEventListener('wheel', function(event) {
        selectedIndex = null;

        if (!isMobile() && Math.abs(event.deltaY) > Math.abs(event.deltaX)) {
            event.preventDefault();
            track.scrollLeft -= event.deltaY;
        }
    });

    // ---------- کشیدن عکس‌ها با موس ----------
    let isDragging = false;
    let lastX = 0;

    track.addEventListener('mousedown', function(event) {
        isDragging = true;
        lastX = event.clientX;
        selectedIndex = null;
    });

    window.addEventListener('mousemove', function(event) {
        if (isDragging) {
            track.scrollLeft -= event.clientX - lastX;
            lastX = event.clientX;
        }
    });

    window.addEventListener('mouseup', function() {
        isDragging = false;
    });

    document.getElementById('close').addEventListener('click', closePopup);

    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closePopup();
            closeReviewPopup();
        }
    });

    // ================= پاپ‌آپ عکس‌های کاربران =================
    const reviewPopup = document.getElementById('review-popup');
    const reviewImage = document.getElementById('review-image');
    const reviewCount = document.getElementById('review-count');
    const reviewThumbs = document.querySelectorAll('[data-review-thumb]');
    const reviewPrev = document.getElementById('review-prev');
    const reviewNext = document.getElementById('review-next');
    let photoIndex = 0;

    function showPhoto(index) {
        photoIndex = index;
        reviewImage.src = 'images/review-' + (index + 1) + '.jpg';
        reviewImage.src = "{{asset('assets/img/single/create (9).webp')}}";
        reviewCount.textContent = (index + 1).toLocaleString('fa-IR') + ' از ' + reviewThumbs.length.toLocaleString('fa-IR');
        reviewPrev.disabled = index === 0;
        reviewNext.disabled = index === reviewThumbs.length - 1;

        reviewThumbs.forEach(function(thumb, i) {
            thumb.classList.toggle('border-white', i === index);
            thumb.classList.toggle('border-transparent', i !== index);
        });
    }

    function openReviewPopup(index) {
        reviewPopup.classList.remove('hidden');
        reviewPopup.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        showPhoto(index);
    }

    function closeReviewPopup() {
        reviewPopup.classList.add('hidden');
        reviewPopup.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
    }

    // عکس‌های کاربران و دکمه زیر آن‌ها
    document.querySelectorAll('[data-review-open]').forEach(function(button) {
        button.addEventListener('click', function() {
            openReviewPopup(Number(button.dataset.reviewOpen));
        });
    });

    reviewThumbs.forEach(function(thumb) {
        thumb.addEventListener('click', function() {
            showPhoto(Number(thumb.dataset.reviewThumb));
        });
    });

    reviewPrev.addEventListener('click', function() {
        showPhoto(photoIndex - 1);
    });

    reviewNext.addEventListener('click', function() {
        showPhoto(photoIndex + 1);
    });

    document.getElementById('review-close').addEventListener('click', closeReviewPopup);

    // ================= صفحه‌بندی و مرتب‌سازی نظرات =================
    const sortSelect = document.getElementById('sort');
    const reviewList = document.getElementById('reviews');
    const pageButtons = document.querySelectorAll('[data-page]');
    const pagePrev = document.getElementById('page-prev');
    const pageNext = document.getElementById('page-next');
    const reviewsPerPage = 9;
    let currentPage = 1;

    // فقط نظرات همان صفحه را نشان بده
    function showPage(page) {
        currentPage = page;
        const firstIndex = (page - 1) * reviewsPerPage;
        const lastIndex = firstIndex + reviewsPerPage;

        Array.from(reviewList.children).forEach(function(review, i) {
            review.hidden = i < firstIndex || i >= lastIndex;
        });

        pageButtons.forEach(function(button) {
            const isActive = Number(button.dataset.page) === page;
            button.classList.toggle('border-black', isActive);
            button.classList.toggle('border-transparent', !isActive);
        });

        pagePrev.disabled = page === 1;
        pageNext.disabled = page === pageButtons.length;
    }

    // بعد از عوض کردن صفحه، برو به ابتدای لیست
    function changePage(page) {
        showPage(page);
        sortSelect.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
        });
    }

    pageButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            changePage(Number(button.dataset.page));
        });
    });

    pagePrev.addEventListener('click', function() {
        changePage(currentPage - 1);
    });

    pageNext.addEventListener('click', function() {
        changePage(currentPage + 1);
    });

    sortSelect.addEventListener('change', function() {
        const reviews = Array.from(reviewList.children);

        reviews.sort(function(a, b) {
            if (sortSelect.value === 'oldest') {
                return a.dataset.date.localeCompare(b.dataset.date);
            }
            return b.dataset.date.localeCompare(a.dataset.date);
        });

        reviews.forEach(function(review) {
            reviewList.appendChild(review);
        });

        showPage(1);
    });

    showPage(1);
</script>



@endsection