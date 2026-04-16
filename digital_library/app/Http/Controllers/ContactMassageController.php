<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;

// class ContactMassageController extends Controller
// {
//     public function store(Request $request)
//     {
//         $request->validate([
//             'name' => 'required',
//             'email' => 'required',
//             'phone' => 'required',
//             'massag' => 'required',
//         ]);

//         DB::table('massagee')->insert([
//             'name' => $request->name,
//             'email' => $request->email,
//             'phone' => $request->phone,
//             'massag' => $request->massag,
//         ]);
//         return redirect()->back()->with('success','Submit successfully!');


//     }
// }

        // return redirect()->route('about_icon.index')->with('success','About Icon created successfully!');