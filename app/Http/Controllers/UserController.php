<?php

namespace App\Http\Controllers;

use App\Models\ServiceProvider;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function ServiceProviderList (Request $request){
//       $data=User::where('role','service_provider')->get();
        $data=User::get();

        return $data;
    }
    public function ServiceProviderByID (Request $request){

        $data=ServiceProvider::where('user_id',$request->id)->with('user')->first();
        return $data;
    }
}
