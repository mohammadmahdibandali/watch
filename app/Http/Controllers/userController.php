<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class userController extends Controller
{
    public function sing_page (){
        return view('user.login');
    }
    public function store(Request $request){
        
        $sign_up_user = user::where("number_phone" , $request -> number_phone) -> first();
       
        if(!$sign_up_user){
            user::create($request -> all());
            $sign_up_users = user::where("number_phone" , $request -> number_phone) -> first();
            Auth::login($sign_up_users);
            
        }else{
            return redirect()->back()->with('message_sign_up' , 'این شماره قبلا ثبت نام کرده لطفا وارد شوید');
        }
        return redirect('/');

    }
    public function sign_in(Request $request){
        $login_user = user::where("number_phone" , $request -> number_phone) -> first();
        // dd($login_user);
        
        if($login_user){
            if(!Hash::check($request ->password , $login_user -> password)){
                return redirect()->back()->with('message_no_pass' , ' زمز شما اشتباه است');
            }else{
                Auth::login($login_user);
            }
        }else{
            return redirect()->back()->with('message' , 'لطفا ابتدا ثبت نام کنید');
        }


        return redirect('/');
        
    }
    
    public function logout(){
        Auth::logout();
        return redirect('/');
        
    }

    public function check(Request $request){
       
        if(Auth::check()){
            echo 'yes';
        }else{
            echo 'no';
        }
        
    }



    public function create(){
        return view('admin.user.create');
    }
    public function insert_user(Request $request){
        // return view('admin.user.create');

         $sign_up_user = user::where("number_phone" , $request -> number_phone) -> first();
       
        if(!$sign_up_user){
            user::create($request -> all());
            
        }else{
            return redirect()->back()->with('message_exist_user' , 'این شماره قبلا ثبت نام کرده');
        }
        return redirect('user/list')->with('message_insert_user' , 'کاربر با موفقیت ثبت شد');
    }

     public function list(){
       
        return view('admin.user.list' , ['users' => user::all()]);
    }
     public function delete($id){

        $user = user::find($id);
        $user -> delete();
        return redirect('user/list');
    }
     public function edit($id){

        $user = user::find($id);
    
        return view('admin/user/edit' , ['user' => $user]);
    }
     public function update(Request $request){

        $user = user::find($request -> id);
        // dd($request);
        $user -> name = $request -> name;
        $user -> number_phone = $request -> number_phone;
        $user -> email = $request -> email;
        $user -> password = $request -> password;
        $user -> save();
       return redirect('user/list')->with('message_update' , 'تغییرات با موفقیت ثبت شد');
    }
     public function back(){
        return redirect('user/list');
    }
    public function search(Request $request){
        $user_finded = null;
      
        $user_finded = user::where('name', 'like', "%{$request->search}%")->orwhere('number_phone', 'like', "%{$request->search}%")->orwhere('email', 'like', "%{$request->search}%")->get();
      
        return view('admin.user.search' , ['users' => $user_finded]);
    }


    
}
