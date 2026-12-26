<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;
use App\Models\category;
use App\Models\product_category;

class ProductController extends Controller
{
    public function create()
    {
        return view('admin.product.create', ['categorys' => category::all()]);
    }

    public function store(Request $request)
    {

    // dd($request -> category_id);
        if ($request->discount <= 100) {

            // dd($request->discount);
            $exist_product = product::where("name", $request->name)->first();

            if (!$exist_product) {
                $kkk =  product::create($request->all());
                // dd($kkk->name);
              
                product_category::create(['product_id' => $kkk->id ,'category_id' => $request -> category_id]);
            } else {
                return redirect()->back()->with('message_exist_product', 'این محصول قبلا ایجاد شده');
            }

            return redirect('product/list')->with('message_product_insert', 'محصول با موفقیت ایجاد شد');
            
        } else {
            return redirect()->back()->with('message_product_no_reng_discount', 'درصد تخفیف باید کمتر  یا مساوی 100 باشد');
         }
}
 public function list(){
     $products =product::all();
     $category_name =null;
    foreach($products as $product){
        $category_product_id= product_category::where('product_id' , $product -> id)->first();
       
        if($category_product_id){
          
            if(category::find($category_product_id -> category_id)){
                
                $category_name [] = category::find($category_product_id -> category_id)->name;
               
            }else{
                 $category_name [] ='بدون والد';
            }
        }else{
            $category_name [] = null;
        }

        }
       
    return view('admin.product.list' , ['products' => $products , 'product_category' => $category_name]);
}

public function delete($id){
       $product = product::find($id);
       $product_category = product_category::where('product_id' , $id)->first();
       if($product_category){
      
           $product_category->delete();
       }

            $product->delete();
        return redirect('product/list');
}

    public function edit($id){
       $category_id =null;
        $product_category = product_category::where('product_id' , $id)->first();
    
            $category_id = $product_category->category_id;
        
        return view('admin.product.edit' , ['product_finded' => product::find($id) , 'categorys' => category::all() , 'category_id' => $category_id]);
    }
    public function update(Request $request){
        $product = product::find($request -> id);
        // $product_category = product::find($request -> id);
        $product_category= product_category::where('product_id' , $request -> id)->first();
        $product ->name = $request ->name ;    
        $product ->price = $request ->price ;
        $product ->discount = $request ->discount ;
        $product ->description = $request ->description ;
        $product ->summery = $request ->summery ;
        $product ->show_in_home = $request ->show_in_home ;
       
        $product_category -> category_id = $request -> product_category;
        
        $product_category -> save();
        $product -> save();
         return redirect('product/list')->with('message_product_update', 'محصول با موفقیت تغییر یافت');
    }

    public function search(Request $request){
        $product_category = null;
       
        $products = product::where('name', 'like', "%{$request->search}%")->get();
        // return view('admin.listproduct', ["products" => $products]);
        
        foreach($products as $product){
            
            $product_id = product_category::where('product_id' , $product->id)->first();
            
            $product_category[] = category::find($product_id ->category_id);
            
            }
          
         return view('admin.product.search' , ['products' => $products , 'product_category' => $product_category]);
}



 public function back(){
        return redirect('product/list');
    }
 public function single($id){

        return view('product.single');
    }


}
   
