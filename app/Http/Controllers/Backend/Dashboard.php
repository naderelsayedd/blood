<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;

use App\Models\User;
use Illuminate\Http\Request;

class Dashboard extends Controller
{
    public function dashboard(){
        $user_tester=0;
        $admins=0;

        return view('admin.dashboard',compact('user_tester','admins'));
    }
}
