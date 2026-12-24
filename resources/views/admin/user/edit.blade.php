@extends('admin.panel')
@section('panel')
@section('title' , 'ویرایش کاربران')

<div class="w-full min-h-screen bg-slate-50 p-4 md:p-8" dir="rtl">
    <div class="max-w-5xl mx-auto">
        <div class="flex items-center justify-between mb-6">
            <div>


                <div class="flex items-center gap-2 text-xs text-slate-400 mb-3">
                    <span>مدیریت کاربران</span>
                    <svg class="w-3 h-3 rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m9 18 6-6-6-6"></path>
                    </svg>
                    <span class="text-[#142033] font-semibold">ویرایش کاربر</span>
                </div>


                <h1 class="md:text-2xl text-lg font-extrabold text-slate-800">
                   ویرایش کاربر
                </h1>

            </div>
            <a href="{{url('user/back')}}" class="flex items-center gap-2 text-sm text-slate-500 hover:text-blue-600 transition">
                <span>بازگشت</span>
                <svg class="size-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M15 18l-6-6 6-6"></path>
                </svg>
            </a>
        </div>
        <form action="{{url('user/update')}}" method="post" class="bg-white border border-slate-100 rounded-2xl shadow-sm overflow-hidden">
            @csrf
            <input type="hidden" name="id" value="{{$user -> id}}" autocomplete="off">
            <div class="px-5 md:px-8 py-5 border-b border-slate-100 flex items-center gap-3">
                <div class="size-11 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="size-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75A2.25 2.25 0 016 4.5h3l2.25 2.25H18A2.25 2.25 0 0120.25 9v8.25A2.25 2.25 0 0118 19.5H6a2.25 2.25 0 01-2.25-2.25V6.75z"></path>
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-slate-800 text-lg">
                        مشخصات کاربر
                    </h2>

                </div>
            </div>
            <div class="p-5 md:p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-6">
                    <input type="hidden" name="name" id="name" value="{{$user -> id}}" required="" placeholder="مثلاً  مهدی فلانی" class="w-full h-12 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">

                    <div class="flex flex-col gap-2">
                        <label for="title" class="text-sm font-semibold text-slate-700">
                             نام و نام خانوادگی
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" value="{{$user -> name}}" id="name" required="" placeholder="مثلاً  مهدی فلانی" class="w-full h-12 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="slug" class="text-sm font-semibold text-slate-700">
                             شماره موبایل
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="number_phone" id="number_phone" value="{{$user -> number_phone}}" required="" dir="ltr" placeholder="09141414141" class="w-full h-12 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 text-left outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="slug" class="text-sm font-semibold text-slate-700">
                              ایمیل
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="email" id="email" value="{{$user -> email}}" dir="ltr" placeholder="example@gamil.com" class="w-full h-12 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 text-left outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="slug" class="text-sm font-semibold text-slate-700">
                              رمز عبور
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="password" name="password" id="password" required=""  dir="ltr" placeholder="m@123456" class="w-full h-12 px-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700 placeholder:text-slate-400 text-left outline-none transition focus:bg-white focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                    </div>
                   
                    
                </div>
            </div>
            <div class="px-5 md:px-8 py-5 bg-slate-50/80 border-t border-slate-100 flex flex-col-reverse sm:flex-row items-center justify-between gap-4">
                <p class="text-xs text-slate-400">
                    <span class="text-red-500">*</span>
                    فیلدهای ستاره‌دار الزامی هستند.
                </p>
                <div class="flex items-center gap-3 w-full sm:w-auto">
                    <button type="reset" class="flex-1 sm:flex-none px-5 py-3 rounded-xl text-sm font-semibold text-slate-500 bg-white border border-slate-200 hover:bg-slate-100 transition">
                        پاک کردن
                    </button>
                    <button type="submit" class="flex-1 sm:flex-none px-7 py-3 rounded-xl text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 active:scale-[0.98] shadow-lg shadow-blue-600/20 transition">
                        ثبت تغییرات
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection