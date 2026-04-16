<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FirstAnimitionController extends Controller
{
    function index(){
        $banner_icons = DB::table("first_anim")->orderByDesc('id')->get();
        return view("back_end.first_anim.index",compact("banner_icons"));
    }
    function create(){
        $banner_icons = DB::table("first_anim")->get();
        return view("back_end.first_anim.create",compact("banner_icons"));
    }

    // Store a newly created banner
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        DB::table('first_anim')->insert([
            'title' => $request->title,
        ]);
        return redirect()->route('first_anim.index')->with('success','Department created successfully!');
    }

     public function destroy(Request $request)
    {
        DB::table('first_anim')->where('id', $request->id)->delete();
        return redirect()->route('first_anim.index')->with('success', 'Department deleted successfully!');
    }

     // Edit form
        public function edit(Request $request)
        {
            $banner_icons = DB::table('first_anim')->where('id', $request->id)->first();
            return view('back_end.first_anim.edit', compact('banner_icons'));
        }

               // Update student
        public function update(Request $request)
        {
            $request->validate([
                'id' => 'required|integer',
                'title' => 'required',
            ]);

            DB::table('first_anim')->where('id', $request->id)->update([
                'title' => $request->title,
            ]);

            return redirect()->route('first_anim.index')->with('success', 'Department updated successfully!');
            }


}
