<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sing</title>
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

<body class="flex h-dvh items-center justify-center overflow-hidden bg-[#f3f3f3] p-2 font-['Vazirmatn',sans-serif] text-[#1a1a1a] sm:p-4 lg:p-6">
   
    <div class="px-8 py-2 bg-red-500 fixed top-10 left-1/2 -translate-x-1/2  z-20  justify-center items-center transition_speed  -translate-y-20 jkjkjk" >{{session ('message')}}</div>
    <div class="px-8 py-2 bg-red-500 fixed top-10 left-1/2 -translate-x-1/2  z-20  justify-center items-center transition_speed  -translate-y-20 jkjkjk3" >{{session ('message_no_pass')}}</div>
    <div class="px-8 py-2 bg-red-500 fixed top-10 left-1/2 -translate-x-1/2  z-20  justify-center items-center transition_speed  -translate-y-20 jkjkjk2" >{{session ('message_sign_up')}}</div>
    
    <main class="h-full max-h-[860px] w-full max-w-[1320px] overflow-hidden rounded-[28px] border border-white bg-[#fcfcfc] shadow-[0_12px_40px_rgba(0,0,0,0.10)] max-md:max-w-lg">
        <div class="relative flex h-full flex-col md:grid md:grid-cols-2 md:grid-rows-[minmax(0,1fr)]">

            <!-- پنل عکس متحرک -->
            <aside  class="relative h-[15dvh] shrink-0 overflow-hidden sm:h-[24dvh] [@media(max-height:560px)]:max-md:hidden md:absolute md:inset-y-0 md:left-0 md:z-10 md:h-full md:w-1/2 md:transition-transform md:duration-700 md:ease-in-out motion-reduce:transition-none img_login">
                <img src="{{asset('assets/img/watch_login.webp')}}" alt="ساعت مچی سیتیزن با صفحه مشکی روی سنگ" class="absolute inset-0 size-full object-cover object-[center_52%] md:object-[60%_center] lg:object-center">

                <div class="absolute inset-y-0 left-0 w-3/5 bg-gradient-to-r from-[#eeebe7] via-[#eeebe7]/80 to-transparent md:hidden"></div>

                <header  class="absolute left-[7%] top-2 text-center transition-opacity duration-300 md:left-[12%] md:top-[6dvh]">
                    <h2  class="text-2xl font-black text-[#0d0d0d] md:text-[clamp(2.25rem,8dvh,4.5rem)]">سیتیزن</h2>
                    <div class="mt-1 flex items-center gap-4 md:mt-3">
                        <p class="text-xs text-[#111] md:text-base xl:text-lg">بهتر، از همین حالا</p>
                        <span class="hidden h-px w-16 bg-[#777] lg:block"></span>
                    </div>
                </header>

                <div data-fade="" class="absolute bottom-2 right-4 text-center text-white transition-opacity duration-300 md:bottom-[6dvh] md:right-[9%]">
                    <p data-text="slogan" class="text-sm font-bold sm:text-lg drop-shadow-[0_1px_6px_rgba(0,0,0,0.6)] md:text-2xl xl:text-3xl">زمان، با شماست...</p>
                    <span class="mx-auto mt-1 block h-[3px] md:mt-3 w-14 bg-[#c6a57c]"></span>
                </div>
            </aside>

            <!-- به سیتیزن خوش آمدید -->
            <section  class="min-h-0 flex-1 overflow-y-auto px-5 pb-2 pt-[1dvh] sm:px-12 md:row-start-1 md:px-8 md:pt-[4dvh] lg:px-16 md:col-start-1 max-md:hidden">
                <div class="mx-auto w-full max-w-[470px]">
                    <nav class="relative mb-[clamp(0.5rem,2.5dvh,2rem)] grid grid-cols-2 items-end text-sm md:text-lg">
                        <button type="button"  class="h-[clamp(2rem,6dvh,3.5rem)] border-b-[3px] border-[#b8946a] font-bold text-[#111] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#b8946a]" onclick="move_img('login')">ورود به حساب</button>
                        <button type="button"  class="h-[clamp(2rem,6dvh,3.5rem)] border-b border-[#d6d6d6] text-[#666] hover:text-[#111] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#b8946a]" onclick="move_img('sign_up')">ثبت نام</button>
                        <span class="absolute left-1/2 top-1/4 h-1/2 w-px bg-[#d6d6d6]"></span>
                    </nav>

                    <h1 class="text-center text-[clamp(1.125rem,3.4dvh,2rem)] font-extrabold [@media(max-height:620px)]:mb-3">به سیتیزن خوش آمدید</h1>
                    <p class="mb-[clamp(0.5rem,2.5dvh,1.75rem)] mt-[0.8dvh] text-center text-xs md:text-sm xl:text-base [@media(max-height:620px)]:hidden">برای ورود به حساب کاربری خود اطلاعات را وارد کنید.</p>

                    <form action="{{url('user/sign_in')}}" method="post" class="space-y-[clamp(0.5rem,1.7dvh,1rem)]">
                        @csrf
                        <!-- <input type="hidden" name="number_phone"  autocomplete="off"> -->
                        <div class="relative">
                            <label for="login-identifier" class="sr-only">شماره موبایل</label>
                            <div class="relative">
                                <!-- <i class="fa-regular fa-envelope pointer-events-none absolute start-5 top-1/2 -translate-y-1/2 text-lg"></i> -->
                                <input name="number_phone" type="text" placeholder="  شماره موبایل"  class="h-[clamp(2.25rem,6dvh,3.5rem)] w-full rounded-xl border border-[#c4c4c4] bg-transparent ps-14 pe-12 text-sm text-[#1a1a1a] placeholder:text-[#6b6b6b] outline-none transition focus:border-[#b8946a] focus:ring-2 focus:ring-[#b8946a]/20 aria-[invalid=true]:border-red-600">
                            </div>
                            <!-- <p id="login-identifier-error" data-error="" class="absolute -bottom-2 start-3 hidden bg-[#fcfcfc] px-1 text-[11px] leading-4 text-red-600"></p> -->
                        </div>
                        <div class="relative">
                            <label for="login-password" class="sr-only">رمز عبور</label>
                            <div class="relative">
                                <i class="fa-solid fa-lock pointer-events-none absolute start-5 top-1/2 -translate-y-1/2 text-lg"></i>
                                <input  name="password" type="text" placeholder="رمز عبور"  class="h-[clamp(2.25rem,6dvh,3.5rem)] w-full rounded-xl border border-[#c4c4c4] bg-transparent ps-14 pe-12 text-sm text-[#1a1a1a] placeholder:text-[#6b6b6b] outline-none transition focus:border-[#b8946a] focus:ring-2 focus:ring-[#b8946a]/20 aria-[invalid=true]:border-red-600">
                                <button type="button"  class="absolute end-3 top-1/2 size-9 -translate-y-1/2 rounded-lg focus-visible:ring-2 focus-visible:ring-[#b8946a]"><i class="fa-regular fa-eye-slash"></i></button>
                            </div>
                            <p id="login-password-error" data-error="" class="absolute -bottom-2 start-3 hidden bg-[#fcfcfc] px-1 text-[11px] leading-4 text-red-600"></p>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <label class="flex w-fit cursor-pointer items-center gap-3 text-sm">
                                <input id="login-remember" name="remember" type="checkbox" class="size-5 accent-[#1c1c1c]">
                                <span>مرا به خاطر بسپار</span>
                            </label>
                            <p id="login-remember-error" data-error="" class="hidden text-xs text-red-600"></p>
                        </div>

                        <button type="submit" class="flex h-[clamp(2.5rem,6.2dvh,3.5rem)] w-full items-center justify-center gap-4 rounded-xl bg-[#1c1c1c] text-base font-bold text-white transition hover:bg-black focus-visible:ring-4 focus-visible:ring-[#b8946a]/50 disabled:opacity-60">
                            <span>ورود به حساب</span><i class="fa-solid fa-arrow-left"></i>
                        </button>
                        <p data-status="" role="status" class="empty:hidden text-center text-sm text-green-700"></p>
                    </form>
                    <div class="my-[clamp(0.375rem,1.8dvh,1.25rem)] flex items-center gap-6 text-sm before:h-px before:flex-1 before:bg-[#dcdcdc] after:h-px after:flex-1 after:bg-[#dcdcdc]">یا ورود با</div>
                    <div dir="ltr" class="flex justify-center gap-4">
                        <button type="button" data-social="گوگل" aria-label="ورود با گوگل" class="grid size-[clamp(2.25rem,5.5dvh,3rem)] place-items-center rounded-full border border-[#d0d0d0] text-lg transition hover:-translate-y-0.5 hover:border-[#b8946a] focus-visible:ring-2 focus-visible:ring-[#b8946a]"><i class="fa-brands fa-google"></i></button>
                        <button type="button" data-social="تلگرام" aria-label="ورود با تلگرام" class="grid size-[clamp(2.25rem,5.5dvh,3rem)] place-items-center rounded-full border border-[#d0d0d0] text-lg transition hover:-translate-y-0.5 hover:border-[#b8946a] focus-visible:ring-2 focus-visible:ring-[#b8946a]"><i class="fa-solid fa-paper-plane"></i></button>
                        <button type="button" data-social="اپل" aria-label="ورود با اپل" class="grid size-[clamp(2.25rem,5.5dvh,3rem)] place-items-center rounded-full border border-[#d0d0d0] text-lg transition hover:-translate-y-0.5 hover:border-[#b8946a] focus-visible:ring-2 focus-visible:ring-[#b8946a]"><i class="fa-brands fa-apple"></i></button>
                    </div>

                    <p class="mt-[clamp(0.375rem,1.8dvh,1.25rem)] text-center text-sm">حساب کاربری ندارید؟
                        <button type="button" data-go="register" class="ms-1 font-bold text-[#a67f50] hover:underline" onclick="move_img('sign_up')">ثبت نام کنید</button>
                    </p>
                </div>
            </section>

            <!-- ساخت حساب کاربری -->
            <section data-view="register" class="min-h-0 flex-1 overflow-y-auto px-5 pb-2 pt-[1dvh] sm:px-12 md:row-start-1 md:px-8 md:pt-[4dvh] lg:px-16 md:col-start-2">
                <div class="mx-auto w-full max-w-[470px]">
                    <nav class="relative mb-[clamp(0.5rem,2.5dvh,2rem)] grid grid-cols-2 items-end text-sm md:text-lg">
                        <button type="button" data-go="login" class="h-[clamp(2rem,6dvh,3.5rem)] border-b border-[#d6d6d6] text-[#666] hover:text-[#111] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#b8946a]" onclick="move_img('login')">ورود به حساب</button>
                        <button type="button" data-go="register" aria-current="page" class="h-[clamp(2rem,6dvh,3.5rem)] border-b-[3px] border-[#b8946a] font-bold text-[#111] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#b8946a]" onclick="move_img('sign_up')">ثبت نام</button>
                        <span class="absolute left-1/2 top-1/4 h-1/2 w-px bg-[#d6d6d6]"></span>
                    </nav>

                    <h1 class="text-center text-[clamp(1.125rem,3.4dvh,2rem)] font-extrabold [@media(max-height:620px)]:mb-3">ساخت حساب کاربری</h1>
                    <p class="mb-[clamp(0.5rem,2.5dvh,1.75rem)] mt-[0.8dvh] text-center text-xs md:text-sm xl:text-base [@media(max-height:620px)]:hidden">برای عضویت در سیتیزن اطلاعات زیر را کامل کنید.</p>
                    
                    <form action="{{url('user/store')}}" method="post" class="space-y-[clamp(0.5rem,1.7dvh,1rem)]">
                        @csrf
                        <input type="hidden" name="name" autocomplete="off"><div class="relative">
                            <label for="register-name" class="sr-only">نام و نام خانوادگی</label>
                            <div class="relative">
                                <i class="fa-regular fa-user pointer-events-none absolute start-5 top-1/2 -translate-y-1/2 text-lg"></i>
                                <input  name="name" type="text" autocomplete="name" placeholder="نام و نام خانوادگی" class="h-[clamp(2.25rem,6dvh,3.5rem)] w-full rounded-xl border border-[#c4c4c4] bg-transparent ps-14 pe-12 text-sm text-[#1a1a1a] placeholder:text-[#6b6b6b] outline-none transition focus:border-[#b8946a] focus:ring-2 focus:ring-[#b8946a]/20 aria-[invalid=true]:border-red-600">
                            </div>
                            <p class="absolute -bottom-2 start-3 hidden bg-[#fcfcfc] px-1 text-[11px] leading-4 text-red-600"></p>
                        </div>
                        <div class="relative">
                            <label for="register-identifier" class="sr-only"> شماره موبایل</label>
                            <div class="relative">
                                <i class="fa-regular fa-envelope pointer-events-none absolute start-5 top-1/2 -translate-y-1/2 text-lg"></i>
                                <input id="register-identifier" name="number_phone" type="text" autocomplete="username" placeholder=" شماره موبایل" aria-describedby="register-identifier-error" class="h-[clamp(2.25rem,6dvh,3.5rem)] w-full rounded-xl border border-[#c4c4c4] bg-transparent ps-14 pe-12 text-sm text-[#1a1a1a] placeholder:text-[#6b6b6b] outline-none transition focus:border-[#b8946a] focus:ring-2 focus:ring-[#b8946a]/20 aria-[invalid=true]:border-red-600">
                            </div>
                            <p class="absolute -bottom-2 start-3 hidden bg-[#fcfcfc] px-1 text-[11px] leading-4 text-red-600"></p>
                        </div>
                        <!-- <div class="relative">
                            <label for="register-email" class="sr-only">ایمیل</label>
                            <div class="relative">
                                <i class="fa-regular fa-user pointer-events-none absolute start-5 top-1/2 -translate-y-1/2 text-lg"></i>
                                <input id="register-email" name="email" type="email" autocomplete="email" placeholder="ایمیل" class="h-[clamp(2.25rem,6dvh,3.5rem)] w-full rounded-xl border border-[#c4c4c4] bg-transparent ps-14 pe-12 text-sm text-[#1a1a1a] placeholder:text-[#6b6b6b] outline-none transition focus:border-[#b8946a] focus:ring-2 focus:ring-[#b8946a]/20 aria-[invalid=true]:border-red-600">
                            </div>
                            <p  class="absolute -bottom-2 start-3 hidden bg-[#fcfcfc] px-1 text-[11px] leading-4 text-red-600"></p>
                        </div> -->
                        <!-- <div class="relative">
                            <label for="register-confirm" class="sr-only">تکرار رمز عبور</label>
                            <div class="relative">
                                <i class="fa-solid fa-lock pointer-events-none absolute start-5 top-1/2 -translate-y-1/2 text-lg"></i>
                                <input id="register-confirm" name="confirm" type="password" autocomplete="new-password" placeholder="تکرار رمز عبور" aria-describedby="register-confirm-error" class="h-[clamp(2.25rem,6dvh,3.5rem)] w-full rounded-xl border border-[#c4c4c4] bg-transparent ps-14 pe-12 text-sm text-[#1a1a1a] placeholder:text-[#6b6b6b] outline-none transition focus:border-[#b8946a] focus:ring-2 focus:ring-[#b8946a]/20 aria-[invalid=true]:border-red-600">
                                <button type="button" data-eye="register-confirm" aria-label="نمایش رمز عبور" aria-pressed="false" class="absolute end-3 top-1/2 size-9 -translate-y-1/2 rounded-lg focus-visible:ring-2 focus-visible:ring-[#b8946a]"><i class="fa-regular fa-eye-slash"></i></button>
                            </div>
                            <p id="register-confirm-error" data-error class="absolute -bottom-2 start-3 hidden bg-[#fcfcfc] px-1 text-[11px] leading-4 text-red-600"></p>
                        </div> -->
                        <div class="relative">
                            <label for="register-password" class="sr-only">رمز عبور</label>
                            <div class="relative">
                                <i class="fa-solid fa-lock pointer-events-none absolute start-5 top-1/2 -translate-y-1/2 text-lg"></i>
                                <input id="register-password" name="password" type="password" autocomplete="new-password" placeholder="رمز عبور"  class="h-[clamp(2.25rem,6dvh,3.5rem)] w-full rounded-xl border border-[#c4c4c4] bg-transparent ps-14 pe-12 text-sm text-[#1a1a1a] placeholder:text-[#6b6b6b] outline-none transition focus:border-[#b8946a] focus:ring-2 focus:ring-[#b8946a]/20 aria-[invalid=true]:border-red-600" aria-autocomplete="list">
                                <button type="button" class="absolute end-3 top-1/2 size-9 -translate-y-1/2 rounded-lg focus-visible:ring-2 focus-visible:ring-[#b8946a]"><i class="fa-regular fa-eye-slash"></i></button>
                            </div>
                            <!-- <p class="absolute -bottom-2 start-3 hidden bg-[#fcfcfc] px-1 text-[11px] leading-4 text-red-600"></p> -->
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <label class="flex w-fit cursor-pointer items-center gap-3 text-sm">
                                <input id="register-terms" name="terms" type="checkbox" class="size-5 accent-[#1c1c1c]">
                                <span>قوانین و مقررات را می‌پذیرم</span>
                            </label>
                            <!-- <p class="hidden text-xs text-red-600"></p> -->
                        </div>

                        <button type="submit" class="flex h-[clamp(2.5rem,6.2dvh,3.5rem)] w-full items-center justify-center gap-4 rounded-xl bg-[#1c1c1c] text-base font-bold text-white transition hover:bg-black focus-visible:ring-4 focus-visible:ring-[#b8946a]/50 disabled:opacity-60">
                            <span>ساخت حساب</span><i class="fa-solid fa-arrow-left"></i>
                        </button>
                        <p data-status="" role="status" class="empty:hidden text-center text-sm text-green-700"></p>
                    </form>
                    <div class="my-[clamp(0.375rem,1.8dvh,1.25rem)] flex items-center gap-6 text-sm before:h-px before:flex-1 before:bg-[#dcdcdc] after:h-px after:flex-1 after:bg-[#dcdcdc]">یا ورود با</div>
                    <div dir="ltr" class="flex justify-center gap-4">
                        <button type="button" data-social="گوگل" aria-label="ورود با گوگل" class="grid size-[clamp(2.25rem,5.5dvh,3rem)] place-items-center rounded-full border border-[#d0d0d0] text-lg transition hover:-translate-y-0.5 hover:border-[#b8946a] focus-visible:ring-2 focus-visible:ring-[#b8946a]"><i class="fa-brands fa-google"></i></button>
                        <button type="button" data-social="تلگرام" aria-label="ورود با تلگرام" class="grid size-[clamp(2.25rem,5.5dvh,3rem)] place-items-center rounded-full border border-[#d0d0d0] text-lg transition hover:-translate-y-0.5 hover:border-[#b8946a] focus-visible:ring-2 focus-visible:ring-[#b8946a]"><i class="fa-solid fa-paper-plane"></i></button>
                        <button type="button" data-social="اپل" aria-label="ورود با اپل" class="grid size-[clamp(2.25rem,5.5dvh,3rem)] place-items-center rounded-full border border-[#d0d0d0] text-lg transition hover:-translate-y-0.5 hover:border-[#b8946a] focus-visible:ring-2 focus-visible:ring-[#b8946a]"><i class="fa-brands fa-apple"></i></button>
                    </div>

                    <p class="mt-[clamp(0.375rem,1.8dvh,1.25rem)] text-center text-sm">قبلاً ثبت نام کرده‌اید؟
                        <button type="button" data-go="login" class="ms-1 font-bold text-[#a67f50] hover:underline" onclick="move_img('login')">وارد شوید</button>
                    </p>
                </div>
            </section>
        </div>
    </main>
   <script>
    let img_login = document.querySelector('.img_login');

    function move_img(status){
        if(status == 'login'){
            img_login.classList.remove('md:translate-x-full')
            img_login.children[2].children[1].children[0].innerHTML="بهتر، از همین حالا"
            img_login.children[3].children[0].innerHTML="زمان، با شماست..."
            
        }
        if(status == 'sign_up'){
            img_login.classList.add('md:translate-x-full')
            img_login.children[2].children[1].children[0].innerHTML="ه خانواده ما بپیوندید"
            img_login.children[3].children[0].innerHTML="لحظه‌ها را از آن خود کنید..."
        }
    }

    let jkjkjk = document.querySelector('.jkjkjk')
      @if (session ('message'))
      console.log('kkkk')
      setTimeout(() => {
          jkjkjk.classList.remove('-translate-y-20')
          
          move_img('sign_up')
        }, 300);
        setTimeout(() => {
          jkjkjk.classList.add('-translate-y-20')
          
        
      }, 3000);
      
      
      @endif                  
    let jkjkjk2 = document.querySelector('.jkjkjk2')
      @if (session ('message_sign_up'))
      console.log('kkkk')
      setTimeout(() => {
          jkjkjk2.classList.remove('-translate-y-20')
          
          move_img('login')
        }, 300);
        setTimeout(() => {
          jkjkjk2.classList.add('-translate-y-20')
          
        
      }, 3000);
      
      
      @endif                  
    let jkjkjk3 = document.querySelector('.jkjkjk3')
      @if (session ('message_no_pass'))
      console.log('kkkk')
      setTimeout(() => {
          jkjkjk3.classList.remove('-translate-y-20')
          
          
        }, 300);
        setTimeout(() => {
          jkjkjk3.classList.add('-translate-y-20')
          
        
      }, 3000);
      
      
      @endif                  

   </script>


</body>

</html>