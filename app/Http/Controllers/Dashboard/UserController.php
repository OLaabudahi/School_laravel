<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;

class UserController extends Controller
{

    //************view all users************//

    public function index()
    {
        $data['users'] = User::all();
        return view('dashboard.users.index', $data);
    }

    //************add new user************//

    public function create()
    {
        return view('dashboard.users.create');
    }

    public function store(Request $request)
    {

        $validatedData = $request->validate([
            'email' => 'required|unique:users|email',
            'name' => 'required|string',
        ]);
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->usertype = $request->usertype;
        $user->password = bcrypt($request->password);
        $user->save();

        $notification = array(
            'message' => 'User Inserted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('dashboard.users.index')->with($notification);
    }

    //************update user************//

    public function edit( $id)
    {
        $user = User::findOrFail($id);
        return view('dashboard.users.edit', compact('user'));
    }

    public function update(Request $request,$id)
    {

        $user = User::findOrFail($id);
        $validatedData = $request->validate([
            'email' => ['required',Rule::unique('users')->ignore($id,'id'),'email'],
            'name' => 'required|string',
        ]);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->usertype = $request->usertype;
        $user->save();

        $notification = array(
            'message' => 'User updated Successfully',
            'alert-type' => 'info'
        );
        return redirect()->route('dashboard.users.index')->with($notification);

    }
    //************delete user************//
    public function destroy($id)
    {

        $user = User::findOrFail($id);
        $user->delete();
        $notification = array(
            'message' => 'User deleted Successfully',
            'alert-type' => 'danger'
        );
        return redirect()->route('dashboard.users.index')->with($notification);

    }
}
