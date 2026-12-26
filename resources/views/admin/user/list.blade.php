@extends('admin.panel')
@section('panel')
@section('title' , 'لیست کاربران')



<div class="px-8 py-2 bg-green-500 fixed top-10 left-1/2 -translate-x-1/2  z-20  justify-center items-center transition_speed  -translate-y-20 insert_user">{{session ('message_insert_user')}}</div>
<div class="px-8 py-2 bg-green-500 fixed top-10 left-1/2 -translate-x-1/2  z-20  justify-center items-center transition_speed  -translate-y-20 update">{{session ('message_update')}}</div>

<div class="lg:py-8 w-95/100 bg-red-500m mx-auto" dir="rtl">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>

            <div class="flex items-center gap-2 text-xs text-slate-400 mb-3">
                <span>مدیریت کاربران</span>
                <svg class="w-3 h-3 rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m9 18 6-6-6-6" />
                </svg>
                <span class="text-[#142033] font-bold ">لیست کاربران </span>
            </div>
            <h1 class="text-xl font-black text-[#00143A] my-4">
                لیست کاربران
            </h1>

        </div>

        <a href="{{url('user/create')}}"
            class="inline-flex items-center justify-center gap-2 px-5 py-3
                  rounded-xl bg-[#FF8000] hover:bg-[#e87500]
                  text-white text-sm font-bold transition shadow-lg shadow-orange-500/10">

            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 5v14M5 12h14" />
            </svg>

            ایجاد کاربر جدید
        </a>

    </div>


    <!-- Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-white border border-[#E7EBF2] rounded-2xl p-5 flex items-center gap-4">
            <div class="size-8 rounded-xl bg-[#FFF0DF] text-[#FF8000] flex items-center justify-center">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <rect x="3" y="4" width="18" height="16" rx="2" />
                    <path d="M8 4v16M3 9h5" />
                </svg>
            </div>

            <div>
                <p class="text-xs text-slate-500">تعداد کل کاربران</p>
                <h3 class="font-black text-[#00143A] mt-1 in-fa" id="few_user"></h3>
            </div>
        </div>

    </div>


    <!-- Main Table Card -->
    <div class="w-full bg-white border border-[#E7EBF2] rounded-2xl overflow-hidden mt-4">
        <form action="{{url('user/search')}}" method="post" class="relative w-full my-2 flex justify-between items-center px-3">
            @csrf
            <div class="min-w-3/12">
                <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-4-4"></path>
                </svg>
    
                <input type="text" name="search" placeholder="جست‌وجوی نام دسته..." class="w-full h-11 pr-12 pl-4 rounded-xl bg-[#F5F7FC] border border-transparent outline-none text-sm focus:border-[#FF8000] focus:bg-white transition">
            </div>
            <button type="submit" class="px-4 py-2  bg-[#F5F7FC] text-slate-500 rounded-lg font-bold">جستجو</button>

        </form>
        <!-- Table -->
        <div class="overflow-x-auto">

            <table class="w-full min-w-[750px] text-right">

                <thead class="bg-[#F8F9FC]">
                    <tr class="text-xs text-slate-500">

                        <th class="px-5 py-4 font-bold">نام کاربر</th>
                        <th class="px-5 py-4 font-bold">شماره کاربر</th>

                        <th class="px-5 py-4 font-bold text-center">ایمیل </th>
                        <th class="px-5 py-4 font-bold text-center">عملیات</th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E7EBF2]" id="users">
                    @if($users)
                    @foreach($users as $user)
                    <tr class="hover:bg-[#FAFBFD] transition">


                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class=" text-sm font-bold text-[#00143A]">
                                    {{$user -> name}}
                                </span>
                            </div>
                        </td>

                        <td class="px-5 py-4 text-xs text-slate-500">
                            <span
                                class="">{{$user -> number_phone}}</span>
                        </td>

                        <td class="px-5 py-4 text-center">
                            <span
                                class=" inline-flex px-3 py-1 rounded-full bg-green-50 text-green-600 text-[11px] font-bold">
                                {{$user -> email}}
                            </span>
                        </td>

                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-2">

                                <a href="{{url('user/edit/' . $user -> id)}}" class="size-9 rounded-lg bg-[#FFF0DF] text-[#FF8000] hover:bg-[#FFE4C6] transition flex justify-center items-center" title="ویرایش">

                                    <svg class="w-4 h-4 mx-auto" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path d="m16 4 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 16l-.8 4Z" />
                                    </svg>
                                </a>

                                <a href="{{url('user/delete/' . $user -> id)}}" class="size-9 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 flex justify-center items-center">
                                    <svg class="w-4 h-4 mx-auto" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14" />
                                        <path d="M10 11v5M14 11v5" />
                                    </svg>
                                </a>

                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @else
                    <div class="text-center py-14">

                        <div
                            class="size-16 rounded-2xl bg-[#F5F7FC] text-slate-400 flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m20 20-4-4" />
                            </svg>
                        </div>
                        <p class="font-bold text-[#00143A] text-sm">کاربری پیدا نشد!</p>
                    </div>
                    @endif

                </tbody>
            </table>

        </div>


        <!-- Empty State -->
        <div class="hidden text-center py-14">
            <div class="size-16 rounded-2xl bg-[#F5F7FC] text-slate-400 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="11" cy="11" r="7" />
                    <path d="m20 20-4-4" />
                </svg>
            </div>
            <p class="font-bold text-[#00143A] text-sm">دسته‌ای پیدا نشد!</p>
            <p class="text-xs text-slate-400 mt-2">عبارت دیگری را جست‌وجو کنید.</p>
        </div>

    </div>

</div>

<div class="fixed w-full h-dvh top-0 right-0 bg-black/50 transition-all duration-300 flex justify-center items-center invisible opacity-0 z-99999">
    <div class="w-11/12 lg:w-1/3 p-5 rounded-xl bg-white flex flex-col items-center justify-center gap-4 lg:gap-8">
        <div class="size-16 rounded-full border-4 border-[#FF8000] border-t-4 border-t-white animate-spin"></div>
        <span class="lg:text-lg font-bold text-[#FF8000]">لطفا شکیبا باشید ...</span>
    </div>
</div>






<script>
    let users = document.getElementById('users')
    let few_user = document.getElementById('few_user')
    console.log(users.children.length)
    few_user.innerText = users.children.length


    let insert_user = document.querySelector('.insert_user')
    @if(session('message_insert_user'))
    console.log('kkkk')
    setTimeout(() => {
        insert_user.classList.remove('-translate-y-20')

        move_img('sign_up')
    }, 300);
    setTimeout(() => {
        insert_user.classList.add('-translate-y-20')


    }, 3000);


    @endif
    let update = document.querySelector('.update')
    @if(session('message_update'))
    console.log('kkkk')
    setTimeout(() => {
        update.classList.remove('-translate-y-20')

        move_img('sign_up')
    }, 300);
    setTimeout(() => {
        update.classList.add('-translate-y-20')


    }, 3000);


    @endif
</script>

@endsection