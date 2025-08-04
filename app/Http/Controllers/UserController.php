<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index(){
        return view('users.index');
    }

    public function data(){
        $users = User::select(['id', 'name', 'email', 'created_at']);//list user in datatable
        return DataTables::of($users)
                ->addColumn('action', function($user){
                    return 
                    '<button class="btn btn-sm btn-warning edit" data-id="'.Crypt::encrypt($user->id).'">Edit</button>
                    <button class="btn btn-sm btn-danger delete" data-id="'.Crypt::encrypt($user->id).'">Delete</button>';
                })
                ->rawColumns(['action'])
                ->make(true);
    }

    public function getUser($id){
        $id = $id ? Crypt::decrypt($id) : null;
        $user = User::find($id);//query to get user detail
        return response()->json($user);
    }
    public function store(request $request){
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed'
        ]);
        $user = new User(); //save user
        $user->name = $request->name;
        $user->email = $request->email;
        if(!empty($request->password)){
            $user->password = Hash::make($request->password);
        }
        $user->save();
        return response()->json(['success' => true, 'user' => $user]);
    }

    public function update(request $request, User $user){
        $id = $request->id;
        $data = $request->validate([
            'name' => 'required',
            'email' => ['required', 'email', Rule::unique('users')->ignore($id)],
            'password' => 'nullable|min:6|confirmed'
        ]);
        $user = User::find($id); //update user
        $user->name = $request->name;
        $user->email = $request->email;
        if(!empty($request->password)){
            $user->password = Hash::make($request->password);
        }
        $user->save();
        return response()->json(['success' => true, 'user' => $user]);
    }

    public function destroy(request $request){
        $id = isset($request->id) && $request->id ? Crypt::decrypt($request->id) : NULL;
        User::where('id', $id)->delete();
        return response()->json(['success' => true]);
    }
}
