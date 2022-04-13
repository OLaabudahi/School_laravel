<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $id = Auth::user()->id;
        $user = User::findOrFail($id);
        return view('dashboard.profile.index', compact('user'));
    }
    public function edit()
    {
        $id = Auth::user()->id;
        $user = User::findOrFail($id);
        return view('dashboard.profile.edit', compact('user'));
    }
    public function store(Request $request)
    {
        $user = User::findOrFail(Auth::user()->id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile = $request->mobile;
        $user->gender = $request->gender;
        $user->address = $request->address;

        if ($request->file('image')) {
            $file = $request->file('image');
            @unlink(public_path('uploads/user_images' . $user->image));
            $filename = date('YmdHi') . $file->getClientOriginalName();
            $file->move(public_path('uploads/user_images'), $filename);
            $user['image'] = $filename;
        }
        $user->save();
        $notification = array(
            'message' => 'تم تحديث الملف الشخصي بنجاح',
            'alert-type' => 'success'
        );
        return view('dashboard.profile.index', compact('notification', 'user'));
    }
    public function password()
    {
        return view('dashboard.profile.password');
    }
    public function changePassword(Request $request)
    {
        $validatedData = $request->validate([
    		'oldpassword' => 'required',
    		'password' => 'required|confirmed',
    	]);

        $user = User::findOrFail(Auth::user()->id);
        $hashedPassword=$user->password;
    	if (Hash::check($request->oldpassword,$hashedPassword)) {
    		$user->password = Hash::make($request->password);
    		$user->save();
    		Auth::logout();
    		return redirect()->route('login');
    	}else{
    		return redirect()->back();
    	}

    }
}
