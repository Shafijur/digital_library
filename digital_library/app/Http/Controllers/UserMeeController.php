<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserMeeController extends Controller
{
    function index(){
        $banner_icons = DB::table("users")->orderByDesc('id')->get();
        return view("back_end.users.index",compact("banner_icons"));
    }



     public function destroy(Request $request)
    {
        DB::table('users')->where('id', $request->id)->delete();
        return redirect()->route('users.index')->with('success', ' One User deleted successfully!');
    }

     // Edit form
        public function edit(Request $request)
        {
            $user = DB::table('users')->where('id', $request->id)->first();
            return view('back_end.users.edit', compact('user'));
        }

               // Update student
        public function update(Request $request)
        {
            $request->validate([
                'id' => 'required|integer',
                'name' => 'required',
                'email' => 'required',
                'email_verified_at' => '',
                'created_at' => '',
                'updated_at' => '',
                'role' => 'required',
            ]);

            DB::table('users')->where('id', $request->id)->update([
                'name' => $request->name,
                'email' => $request->email,
                'email_verified_at' => $request->email_verified_at,
                'created_at' => $request->created_at,
                'updated_at' => $request->updated_at,
                'role' => $request->role,
            ]);

            return redirect()->route('users.index')->with('success', 'One User updated successfully!');
            }


}
