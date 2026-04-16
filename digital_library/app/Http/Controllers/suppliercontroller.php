<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class suppliercontroller extends Controller
{
    function index(){
        $banner_icons = DB::table("supplier")->orderByDesc('id')->get();
        return view("back_end.supplier.index",compact("banner_icons"));
    }
    function create(){
        $banner_icons = DB::table("supplier")->get();
        return view("back_end.supplier.create",compact("banner_icons"));
    }

    // Store a newly created banner
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        DB::table('supplier')->insert([
            'title' => $request->title,
        ]);
        return redirect()->route('supplier.index')->with('success','Supplier created successfully!');
    }

     public function destroy(Request $request)
    {
        DB::table('supplier')->where('id', $request->id)->delete();
        return redirect()->route('supplier.index')->with('success', 'Supplier deleted successfully!');
    }

     // Edit form
        public function edit(Request $request)
        {
            $banner_icons = DB::table('supplier')->where('id', $request->id)->first();
            return view('back_end.supplier.edit', compact('banner_icons'));
        }

               // Update student
        public function update(Request $request)
        {
            $request->validate([
                'id' => 'required|integer',
                'title' => 'required',
            ]);

            DB::table('supplier')->where('id', $request->id)->update([
                'title' => $request->title,
            ]);

            return redirect()->route('supplier.index')->with('success', 'Supplier updated successfully!');
            }

}
