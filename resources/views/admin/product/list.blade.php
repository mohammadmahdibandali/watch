@extends('admin.panel')
@section('panel')
@section('title' , 'لیست محصولات')



<div class="px-8 py-2 bg-green-500 fixed top-10 left-1/2 -translate-x-1/2  z-20  justify-center items-center transition_speed  -translate-y-20 product_insert">{{session ('message_product_insert')}}</div>
<div class="px-8 py-2 bg-green-500 fixed top-10 left-1/2 -translate-x-1/2  z-20  justify-center items-center transition_speed  -translate-y-20 product_update">{{session ('message_product_update')}}</div>

<div class="lg:py-8 w-95/100 bg-red-500m mx-auto" dir="rtl">

    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>

            <div class="flex items-center gap-2 text-xs text-slate-400 mb-3">
                <span>مدیریت محصولات</span>
                <svg class="w-3 h-3 rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m9 18 6-6-6-6" />
                </svg>
                <span class="text-[#142033] font-bold ">لیست محصولات </span>
            </div>
            <h1 class="text-xl font-black text-[#00143A] my-4">
                لیست محصولات
            </h1>

        </div>

        <a href="{{url('product/create')}}"
            class="inline-flex items-center justify-center gap-2 px-5 py-3
                  rounded-xl bg-[#FF8000] hover:bg-[#e87500]
                  text-white text-sm font-bold transition shadow-lg shadow-orange-500/10">

            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 5v14M5 12h14" />
            </svg>

            ایجاد محصول جدید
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
                <p class="text-xs text-slate-500">تعداد کل محصولات</p>
                <h3 class="font-black text-[#00143A] mt-1 in-fa" id="few_product"></h3>
            </div>
        </div>

    </div>


    <!-- Main Table Card -->
    <div class="w-full bg-white border border-[#E7EBF2] rounded-2xl overflow-hidden mt-4 min-h-[70vh]">
        <form action="{{url('product/search')}}" method="post" class="relative w-full my-2 flex justify-between items-center px-3">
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
        <div class="overflow-y-auto">

            <table class="w-full min-w-[750px] text-right">

                <thead class="bg-[#F8F9FC]">
                    <tr class="text-xs text-slate-500">

                        <th class="px-5 py-4 font-bold">ردیف</th>
                        <th class="px-5 py-4 font-bold">نام محصول</th>
                        <th class="px-5 py-4 font-bold">قیمت (تومان)</th>
                        <th class="px-5 py-4 font-bold">درصد تخفیف</th>
                        <th class="px-5 py-4 font-bold">توضیحات</th>
                        <th class="px-5 py-4 font-bold">خلاصه توضیحات</th>
                        <th class="px-5 py-4 font-bold">مشاهده در خانه</th>
                        <th class="px-5 py-4 font-bold"> دسته بندی</th>
                        
                        <th class="px-5 py-4 font-bold text-center">عملیات</th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-[#E7EBF2]" id="products">
@php
$number =0
@endphp
                    @if($products)
                    @foreach($products as $product)
                    <tr class="hover:bg-[#FAFBFD] transition">


                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class=" text-sm font-bold text-[#00143A]">
                                    {{$product -> id}}
                                </span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class=" text-sm font-bold text-[#00143A]">
                                    {{$product -> name}}
                                </span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class=" text-sm font-bold text-[#00143A]">
                                    {{number_format($product -> price)}}
                                </span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class=" text-sm font-bold text-[#00143A]">
                                    {{$product -> discount }}
                                </span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class=" text-sm font-bold text-[#00143A]">
                                    {{$product ->description }}
                                </span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class=" text-sm font-bold text-[#00143A]">
                                    {{$product ->summery }}
                                </span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class=" text-sm font-bold text-[#00143A]">

                                   @if($product ->show_in_home == 1)
                                   فعال
                                   @else
                                    غیر فعال
                                   @endif
                                </span>
                            </div>
                        </td>
                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">
                                <span class=" text-sm font-bold text-[#00143A]">

                                    @if($product_category)
                                        {{$product_category[$number]}}
                                        
                                    @endif
                                </span>
                            </div>
                        </td>

                        
                        <!-- <td class="px-5 py-4 text-sm text-slate-600 relative">
                                <div class="z-1" onclick="show_child_product(this)">مشاهده</div>
                                <div class="w-40 max-h-0 bg-white shadow-md shadow-slate-300 absolute top-11 -translate-x-1/2 -right-1/2 overflow-y-hidden transition-all duration-100 flex flex-col gap-1 items-center z-2 [&::-webkit-scrollbar]:w-1.5   [&::-webkit-scrollbar-thumb]:bg-black  [&::-webkit-scrollbar-thumb]:rounded-full">
                                   
                                   
                                                                       
                                        <div class="w-full py-0.5 bg-slate-50 flex justify-center items-center"></div>
                                        
                                   
                                 
                                </div>
                        </td> -->


                        <td class="px-5 py-4">
                            <div class="flex items-center justify-center gap-2">

                                <a href="{{url('product/edit/' . $product -> id)}}" class="size-9 rounded-lg bg-[#FFF0DF] text-[#FF8000] hover:bg-[#FFE4C6] transition flex justify-center items-center" title="ویرایش">

                                    <svg class="w-4 h-4 mx-auto" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path d="m16 4 4 4M4 20l4-.8L19 8a2.8 2.8 0 0 0-4-4L4 16l-.8 4Z" />
                                    </svg>
                                </a>
                              
                                <a href="{{url('product/delete/' . $product -> id)}}" class="size-9 rounded-lg bg-red-50 text-red-500 hover:bg-red-100 justify-center items-center  flex">
                                    <svg class="w-4 h-4 mx-auto" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path d="M3 6h18M8 6V4h8v2m-9 0 1 14h8l1-14" />
                                        <path d="M10 11v5M14 11v5" />
                                    </svg>
                                </a>
                                
                               

                            </div>
                        </td>
                    </tr>

@php

$number++
@endphp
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
                        <p class="font-bold text-[#00143A] text-sm">محصول پیدا نشد!</p>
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
    let products = document.getElementById('products')
    let few_product = document.getElementById('few_product')
    console.log(products.children.length)
    few_product.innerText = products.children.length


    let product_insert = document.querySelector('.product_insert')
    @if(session('message_product_insert'))
   
    setTimeout(() => {
        product_insert.classList.remove('-translate-y-20')

        move_img('sign_up')
    }, 300);
    setTimeout(() => {
        product_insert.classList.add('-translate-y-20')


    }, 3000);


    @endif
    let product_update = document.querySelector('.product_update')
    @if(session('message_product_update'))
  
    setTimeout(() => {
        product_update.classList.remove('-translate-y-20')

        move_img('sign_up')
    }, 300);
    setTimeout(() => {
        product_update.classList.add('-translate-y-20')


    }, 3000);


    @endif


    // function show_child_product(item){
    //     item.nextElementSibling.classList.toggle('max-h-0')
    //     item.nextElementSibling.classList.toggle('max-h-30')
    //     item.nextElementSibling.classList.toggle('overflow-y-hidden')
    //     item.nextElementSibling.classList.toggle('overflow-y-auto')
    // }
</script>

@endsection