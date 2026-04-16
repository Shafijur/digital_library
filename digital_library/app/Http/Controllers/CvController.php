<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class CvController extends Controller
{

    public function index()
{
    $cvs = DB::table('cv')->orderByDesc('id')->get();

    $alreadyCreated = DB::table('cv')
        ->where('t_email', auth()->user()->email)
        ->exists();

    return view('back_end.cv.index', compact('cvs', 'alreadyCreated'));
}

    public function create()
{
    $exists = DB::table('cv')
        ->where('t_email', auth()->user()->email)
        ->exists();

    if ($exists) {
        return redirect()
            ->route('cv.index')
            ->with('error', 'You already created your profile');
    }

    $depart = DB::table("first_anim")->get();
    $categories = DB::table("about_skill")->get();
    $locas = DB::table("about_icon")->get();

    return view('back_end.cv.create', compact('depart', 'categories', 'locas'));
}


    public function store(Request $request)
    {
        $request->validate([
            'teacher_id'       => 'required',
            't_name'       => 'required',
            'depart'       => 'required',
            'start_year'       => 'required',
            'phone'       => 'required',
            't_email'       => 'required',
            'level' => 'required',
            'role' => 'required',
            'up_date' => 'required',
            'cvt' => 'required|mimes:pdf|max:2048'
        ]);

        $file = $request->file('cvt');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('.img/cv/'), $fileName);

        DB::table('cv')->insert([
            'teacher_id' => $request->teacher_id,
            't_name'       => $request->t_name,
            'depart'     => $request->depart,
            'start_year' => $request->start_year,
            'phone'      => $request->phone,             // Teacher Name
            't_email'      => $request->t_email,           // Teacher Email
            'level'      => $request->level,
            'role'       => $request->role,             // Designation/Level
            'up_date'    => $request->up_date,           // Updated Date
            'cvt' => $fileName,
        ]);

        return redirect()->route('cv.index')->with('success', 'CV Uploaded Successfully!');
    }





    // Edit existing CV
public function edit($id)
{
    $cv = DB::table('cv')->where('id', $id)->first();
    $depart = DB::table("first_anim")->get();
    $categories = DB::table("about_skill")->get();
    $locas = DB::table("about_icon")->get();

    return view('back_end.cv.edit', compact('cv', 'depart', 'categories', 'locas'));
}

// Update existing CV
public function update(Request $request, $id)
{
    $request->validate([
        'teacher_id' => 'required',
        't_name' => 'required',
        'depart' => 'required',
        'start_year' => 'required',
        'phone' => 'required',
        't_email' => 'required',
        'level' => 'required',
        'role' => 'required',
        'up_date' => 'required',
        'cvt' => 'nullable|mimes:pdf|max:2048'
    ]);

    $cv = DB::table('cv')->where('id', $id)->first();

    if (!$cv) {
        return redirect()->route('cv.index')->with('error', 'CV not found!');
    }

    $data = [
        'teacher_id' => $request->teacher_id,
        't_name' => $request->t_name,
        'depart' => $request->depart,
        'start_year' => $request->start_year,
        'phone' => $request->phone,
        't_email' => $request->t_email,
        'level' => $request->level,
        'role' => $request->role,
        'up_date' => $request->up_date,
    ];

    // Handle new PDF upload if exists
    if ($request->hasFile('cvt')) {
        if ($cv->cvt && File::exists(public_path('.img/cv/' . $cv->cvt))) {
            File::delete(public_path('.img/cv/' . $cv->cvt));
        }

        $file = $request->file('cvt');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('.img/cv/'), $fileName);
        $data['cvt'] = $fileName;
    }

    DB::table('cv')->where('id', $id)->update($data);

    return redirect()->route('cv.index')->with('success', 'CV Updated Successfully!');
}

    public function destroy($id)
    {
        $cv = DB::table('cv')->where('id', $id)->first();
        if ($cv && File::exists(public_path('.img/cv/' . $cv->cvt))) {
            File::delete(public_path('.img/cv/' . $cv->cvt));
        }

        DB::table('cv')->where('id', $id)->delete();

        return redirect()->route('cv.index')->with('success', 'CV Deleted Successfully!');
    }
}
