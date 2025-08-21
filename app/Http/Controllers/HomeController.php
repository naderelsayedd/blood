<?php

namespace App\Http\Controllers;

use App\Http\Requests\update_account;
use App\Http\Requests\UserDonationRequest;
use App\Mail\verviy_email;
use App\Models\Ads;
use App\Models\blood;
use App\Models\City;
use App\Models\Contact;
use App\Models\Country;
use App\Models\Department;
use App\Models\DepartmentBlood;
use App\Models\Governorate;
use App\Models\News;
use App\Models\Notfication;
use App\Models\NotficationUser;
use App\Models\Privacy;
use App\Models\Question;
use App\Models\StaticPage;
use App\Models\User;
use App\Models\UserDonation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Hash;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
//        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $bloods=blood::get();
        $governorates=Governorate::get();
        $news=News::latest()->first();


        return view('frontend.home',compact("bloods","governorates","news"));
    }
    public function userdonation(){
        $bloods=blood::get();
        $governorates=Governorate::get();
        $news=News::latest()->first();
        return view('frontend.register',compact("bloods","governorates","news"));

    }
    public function login(){

        $news=News::latest()->first();
        return view('frontend.login',compact("news"));

    }
    public function update_user(){
        $bloods=blood::get();
        $governorates=Governorate::get();
        $news=News::latest()->first();
        $cities=City::where("governorate_id",auth()->user()['governorate_id'])->get();
        return view('frontend.update_user',compact("news",'cities','bloods','governorates'));

    }
    public function post_login(Request $request){
        if(auth()->attempt(['phone' => $request->input("phone"), 'password' => $request->input("password")])
       ){
            return redirect() -> route('home')->with(['success'=>'تم الدخول ']);
        }
        else{
            return redirect()->back()->with(['error' => 'هناك خطا بالبيانات']);
        }
    }
    public function userdonation_save(UserDonationRequest $request){
        User::create([
            "name"=>$request['name'],
            "phone"=>$request['phone'],
        "blood_id"=>$request['blood_id'],
        "governorate_id"=>$request['governorate_id'],
       "city_id"=>$request['city_id'],
            "password"=>Hash::make($request['password'])
        ]);
        return back();

    }
    public function update_account(update_account $request){
        $password=auth()->user()['password'];
        if(!empty($request['password'])){
            $password=Hash::make($request['password']);
        }
        auth()->user()->update([
            "name"=>$request['name'],
            "phone"=>$request['phone'],
        "blood_id"=>$request['blood_id'],
        "governorate_id"=>$request['governorate_id'],
       "city_id"=>$request['city_id'],
            "password"=>$password
        ]);
        return back();

    }
    public function logoutuser(){
         Auth::logout();
         return redirect()->route("home");
    }
 public function get_city_user(Request $request){
     $rows=City::where("governorate_id",$request['id'])->get();
     return $rows;
 }
    public function search(Request $request){
        $count=DepartmentBlood::where("blood_id",$request['blood_id'])->where("count",">",0)->get()->pluck('department_id')
            ->toarray();
        $departments=Department:: with("cities")
            ->when($request['city_id'],function ($query, $request) {

               $query->where("city_id",$request);
            })
            ->wherein("id",$count)
            ->orderBy(DB::raw("3959 * acos( cos( radians({$request['lat']}) ) * cos( radians( lat ) ) * cos( radians( lat ) - radians(-{$request['lng']}) ) + sin( radians({$request['lat']}) ) * sin(radians(lat)) )"), 'ASC')

            ->take(15)->get();
       $users=UserDonation::with("cities")->where(["blood_id"=>$request['blood_id'],"city_id"=>$request['city_id']])->latest()->take(15)->get();
       $array=[
           "departments"=>$departments,
           "users"=>$users
       ];
        return $array;



    }
    public function news(){
         $rows=News::latest()->get();
       return view('frontend.blogs',compact('rows'));
    }
    public function news_show($id){
        $row=News::find($id);
        return view('frontend.show_news',compact('row'));

    }
    public function contact_us(){
         return view('frontend.contactus');
    }
    public function contact_us_store(Request $request){
        Contact::create([
            "name"=>$request['name'],
            "phone"=>$request['phone'],
            "email"=>$request['email'],
            "comment"=>$request['comment']
        ]);
        return back();
    }




}
