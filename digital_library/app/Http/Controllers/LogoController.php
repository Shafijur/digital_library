<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class LogoController extends Controller
{
    public function index()
    {
        $f_slaiders = DB::table('logo')->get();
        return view('back_end.logo.index', compact('f_slaiders'));
    }

    public function edit(Request $request)
    {
        $f_slaiders = DB::table('logo')->where('id',$request->id)->first();
        return view('back_end.logo.edit', compact('f_slaiders'));
    }


    public function update(Request $request)
{
    $request->validate([
        'img'    => 'nullable|image|mimes:jpg,jpeg,png' // update এ image optional রাখা ভালো
    ]);

    // আগের data বের করি
    $oldData = DB::table('logo')->where('id', $request->id)->first();

    $updateData = [
    ];

    if ($request->hasFile('img')) {
        // পুরোনো image ডিলিট করি
        if ($oldData && $oldData->img) {
            $oldImagePath = public_path('.img/logo/' . $oldData->img);
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }
        }

        // নতুন image upload করি
        $imgName = time() . '.' . $request->img->extension();
        $request->img->move(public_path('.img/logo/'), $imgName);
        $updateData['img'] = $imgName;
    }

    // database update করি
    DB::table('logo')->where('id', $request->id)->update($updateData);

    return redirect()->route('logo.index')->with('success', 'Logo Updated Successfully!');
}
}
