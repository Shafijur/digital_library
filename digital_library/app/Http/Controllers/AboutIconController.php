<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class AboutIconController extends Controller
{
    function index(){
        $banner_icons = DB::table("about_icon")->orderByDesc('id')->get();
        return view("back_end.about_icon.index",compact("banner_icons"));
    }
    function create(){
        $banner_icons = DB::table("about_icon")->get();
        return view("back_end.about_icon.create",compact("banner_icons"));
    }

    // Store a newly created banner
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        DB::table('about_icon')->insert([
            'title' => $request->title,
        ]);
        return redirect()->route('about_icon.index')->with('success','Location created successfully!');
    }

     public function destroy(Request $request)
    {
        DB::table('about_icon')->where('id', $request->id)->delete();
        return redirect()->route('about_icon.index')->with('success', 'Location deleted successfully!');
    }

     // Edit form
        public function edit(Request $request)
        {
            $banner_icons = DB::table('about_icon')->where('id', $request->id)->first();
            return view('back_end.about_icon.edit', compact('banner_icons'));
        }

               // Update student
        public function update(Request $request)
        {
            $request->validate([
                'id' => 'required|integer',
                'title' => 'required',
            ]);

            DB::table('about_icon')->where('id', $request->id)->update([
                'title' => $request->title,
            ]);

            return redirect()->route('about_icon.index')->with('success', 'Location updated successfully!');
            }


}
