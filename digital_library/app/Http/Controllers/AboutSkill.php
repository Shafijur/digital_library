<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AboutSkill extends Controller
{
    function index(){
        $banner_icons = DB::table("about_skill")->orderByDesc('id')->get();
        return view("back_end.about_skill.index",compact("banner_icons"));
    }
    function create(){
        $banner_icons = DB::table("about_skill")->get();
        return view("back_end.about_skill.create",compact("banner_icons"));
    }

    // Store a newly created banner
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        DB::table('about_skill')->insert([
            'title' => $request->title,
        ]);
        return redirect()->route('about_skill.index')->with('success','Categories created successfully!');
    }

     public function destroy(Request $request)
    {
        DB::table('about_skill')->where('id', $request->id)->delete();
        return redirect()->route('about_skill.index')->with('success', 'Categories deleted successfully!');
    }

     // Edit form
        public function edit(Request $request)
        {
            $banner_icons = DB::table('about_skill')->where('id', $request->id)->first();
            return view('back_end.about_skill.edit', compact('banner_icons'));
        }

               // Update student
        public function update(Request $request)
        {
            $request->validate([
                'id' => 'required|integer',
                'title' => 'required',
            ]);

            DB::table('about_skill')->where('id', $request->id)->update([
                'title' => $request->title,
            ]);

            return redirect()->route('about_skill.index')->with('success', 'Categories updated successfully!');
            }


}
