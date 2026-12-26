<?php

namespace App\Http\Controllers;

use App\Models\category;
use Illuminate\Http\Request;

use function Laravel\Prompts\number;

class CategoryController extends Controller
{
    public function create()
    {
        return view('admin.category.create', ['categorys' => category::all()]);
    }

    public function store(Request $request)
    {

        $exist_category = category::where("name", $request->name)->first();

        if (!$exist_category) {
            category::create($request->all());
        } else {
            return redirect()->back()->with('message_exist_category', 'این دسته قبلا ایجاد شده');
        }
        return redirect('category/list')->with('message_category_insert', 'دسته با موفقیت ایجاد شد');
    }
    public function list()
    {
       
        $categorys = category::all();
        foreach ($categorys as $category) {
        
                if(category::find($category->parent_category)){
                    $category->parent_category = category::find($category->parent_category)->name;
                
                }else{                     
                    $category->parent_category = 'بدون والد';
                   
                }
        }
           
        return view('admin.category.list', ['categorys' => $categorys ]);
    }
    public function delete($id)
    {

        // foreach (category::all() as $category) {
        //     if ($category->parent_category == $id) {
        //         $category->parent_category = 1;
        //         $category->save();
        //     }
        // }
        // if ($id != 1) {    
        //     }
            $category = category::find($id);
            $category->delete();
        return redirect('category/list');
    }
    public function edit($id){
        return view('admin.category.edit' , ['category_finded' => category::find($id) , 'categorys' => category::all()]);
    }
    public function update(Request $request){
        $category = category::find($request -> id);
        $category ->name = $request -> name;
        $category -> parent_category = $request -> parent_category;
        $category -> save();
         return redirect('category/list')->with('message_category_update', 'دسته با موفقیت تغییر یافت');
    }
    public function search(Request $request){
       
        $categorys = category::where('name', 'like', "%{$request->search}%")->get();

        foreach($categorys as $category){           
                 if(category::find($category->parent_category)){
                    $category->parent_category = category::find($category->parent_category)->name;
                }else{                  
                    $category->parent_category = 'بدون والد';
                }      
            }
           
        return view('admin.category.search' , ['categorys' => $categorys ]);
    }
     public function back(){
        return redirect('category/list');
    }
}
