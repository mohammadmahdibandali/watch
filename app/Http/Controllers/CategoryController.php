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
        // $child_category=null;
        $category_eidted = null;
        $category = null;
        $categorys = category::all();
        foreach ($categorys as $category) {
           
                // $gg = category::where('parent_category' , $category->id);


                // foreach($categorys as $category2){
                //     if($category2->parent_category == $category->id){
                //         // dd()
                //     // $child_category [$category->id] = category::find($category2->id)->name;
                //     if($category->id == category::find($category2->id)->parent_category){
                //         // echo'{' . $category->id .'}' .category::find($category2->id)->name . '<br>';
                //         $child_category [$category->id] = category::find(category::find($category2->id)->id)->name;
                    
                //         // echo'{' . $category->id .'}' . $child_category[$category->id]. '<br>';

                //     }
                //     // echo 'startstartstartstartstartstart'. $category->id .'end <br>';
                     
                //     //     =$category2;
                //     }
                // }
                // $child_category[]= $child_category2;


                if(category::find($category->parent_category)){
                    $category->parent_category = category::find($category->parent_category)->name;
                    $category_eidted[] = $category;

                }else{
                        
                    $category->parent_category = 'بدون والد';
                    $category_eidted[] = $category;
                }
                // foreach($child_category4 as $child_category5){
                //     echo 'jj<br>';
                //     $child_category[] = $child_category5;
                //     }
        }
            // dd($child_category);
        return view('admin.category.list', ['categorys' => $category_eidted ]);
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
         $category_finded = null;
        $category_all = category::all();
            
        foreach($category_all as $category ){
           
            if($category -> name == $request -> search){
                // $category -> parent_category == category::find($category->parent_category)->name;
                // $category_finded [] = $category ;

                if(category::find($category->parent_category)){
                    $category->parent_category = category::find($category->parent_category)->name;
                    $category_finded[] = $category;
    
                }else{
                        
                    $category->parent_category = 'بدون والد';
                    $category_finded[] = $category;
                }
            }

            
        }

        if($request -> search == null){
            $category_finded =null ;
        }

         return view('admin.category.search' , ['categorys' => $category_finded]);
    }
     public function back(){
        return redirect('category/list');
    }
}
