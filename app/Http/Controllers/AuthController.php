<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class AuthController extends Controller
{
    public function registerdata(Request $request){
        $data = new User;

        $data->fullname=$request->fullname;
        $data->email=$request->email;
        $data->number=$request->number;
        $data->password=$request->password;
        $data->cpassword=$request->cpassword;

        $data->save();
        return redirect('/login');
    }
}
