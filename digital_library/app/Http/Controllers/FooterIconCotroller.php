<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\File;


class FooterIconCotroller extends Controller
{



public function index()
{
    $banner_icons = DB::table("footer_icon")->orderByDesc('id')->get();

    $histories = [];
    foreach ($banner_icons as $student) {
        $histories[$student->id] = DB::table('asset_service_logs')
            ->where('asset_id', $student->id)
            ->orderByDesc('id')
            ->first();
    }

    // 🔹 student already profile create করেছে কি না
    $studentProfileCreated = DB::table('footer_icon')
        ->where('email', auth()->user()->email)
        ->exists();

    return view(
        "back_end.footer_icon.index",
        compact("banner_icons", "histories", "studentProfileCreated")
    );
}



    function create(){
    $banner_icons = DB::table("footer_icon")->get();
    $depart = DB::table("first_anim")->get();
    $suplay = DB::table("supplier")->get();




    return view(
        "back_end.footer_icon.create",
        compact("banner_icons","depart","suplay")
    );
}


    // Store a newly created banner
    public function store(Request $request)
    {

        $request->validate([
    'a_id'       => 'required',
    'a_name'     => 'required',
    'email' => 'required',
    'phone'    => 'required',
    'dep'        => 'required',
    'suplay'     => 'required',
]);


        DB::table('footer_icon')->insert([
            'a_id'        => $request->a_id,
            'a_name'      => $request->a_name,
            'email'  => $request->email,
            'phone'     => $request->phone,
            'dep'         => $request->dep,
            'suplay'      => $request->suplay,
        ]);
        return redirect()->route('footer_icon.index')->with('success','Assets created successfully!');
    }

     public function destroy(Request $request)
    {
        DB::table('footer_icon')->where('id', $request->id)->delete();
        return redirect()->route('footer_icon.index')->with('success', 'Assets deleted successfully!');
    }



        public function edit(Request $request)
{
    $banner_icons = DB::table('footer_icon')->where('id', $request->id)->first();

    $depart     = DB::table("first_anim")->get();
    $suplay     = DB::table("supplier")->get();

    return view('back_end.footer_icon.edit', compact('banner_icons', 'depart', 'suplay'));
}


               // Update student
        public function update(Request $request)
        {
            $request->validate([
                'id' => 'required|integer',
                'a_id' => 'required',
                'a_name' => 'required',
                'email' => 'required',
                'phone' => 'required',
                'dep' => 'required',
                'suplay' => 'required',
            ]);

            DB::table('footer_icon')->where('id', $request->id)->update([
                'a_id'        => $request->a_id,
                'a_name'      => $request->a_name,
                'email'  => $request->email,
                'phone'     => $request->phone,
                'dep'         => $request->dep,
                'suplay'      => $request->suplay,
            ]);

            return redirect()->route('footer_icon.index')->with('success', 'Assets updated successfully!');
            }


public function history($id)
{
    $asset = DB::table('footer_icon')->where('id', $id)->first();

    $histories = DB::table('asset_service_logs')
        ->where('asset_id', $id)
        // ->orderBy('service_date',)
        ->get();

    return view('back_end.footer_icon.history', compact('asset', 'histories'));
}
public function historyStore(Request $request)
{
    $request->validate([
        'asset_id' => 'required|integer',
        'service_date' => 'required|date',
        'problem' => 'required',
        'action_taken' => 'required',
        'notes' => 'required|mimes:pdf|max:2048'
    ]);
        $file = $request->file('notes');
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('.img/st_project/'), $fileName);

    DB::table('asset_service_logs')->insert([
        'asset_id' => $request->asset_id,
        'service_date' => $request->service_date,
        'problem' => $request->problem,
        'action_taken' => $request->action_taken,
        'service_by' => $request->service_by,
        'next_service_date' => null,
        'review' => null,
        'mark' => null,
        'notes' => $fileName,
        'created_at' => now(),
    ]);

//     DB::table('asset_service_logs')->insert([
//     'asset_id' => $request->asset_id,
//     'service_date' => $request->service_date,
//     'service_by' => $request->service_by,
//     'problem' => $request->problem,
//     'action_taken' => $request->action_taken,
//     'notes' => $fileName,
//     'status' => 'Pending', // ✅ default
//     'created_at' => now(),
//     'updated_at' => now(),
// ]);

    return back()->with('success', 'Service history added successfully!');
}

public function reviewEdit($id)
{
    $history = DB::table('asset_service_logs')->where('id', $id)->first();
    return view('back_end.footer_icon.review_edit', compact('history'));
}

// public function reviewUpdate(Request $request, $id)
// {
//     $request->validate([
//         'next_service_date' => 'nullable|date',
//         'review' => 'nullable|string',
//         'mark' => 'nullable|string',
//     ]);

//     // 👉 history record নিলাম
//     $history = DB::table('asset_service_logs')->where('id', $id)->first();

//     DB::table('asset_service_logs')
//         ->where('id', $id)
//         ->update([
//             'next_service_date' => $request->next_service_date,
//             'review' => $request->review,
//             'mark' => $request->mark,
//         ]);

//     // 👉 history page-এ redirect
//     return redirect()
//         ->route('asset.history', $history->asset_id)
//         ->with('success', 'Review updated successfully!');
// }


public function reviewUpdate(Request $request, $id)
{
    $request->validate([
        'next_service_date' => 'nullable|date',
        'review' => 'nullable|string',
        'mark' => 'nullable|string',
        'status' => 'required|in:Pending,Approve,Not Approve', // ✅ Status validation
    ]);

    // 👉 history record নিলাম
    $history = DB::table('asset_service_logs')->where('id', $id)->first();

    DB::table('asset_service_logs')
        ->where('id', $id)
        ->update([
            'next_service_date' => $request->next_service_date,
            'review' => $request->review,
            'mark' => $request->mark,
            'status' => $request->status, // ✅ Status update
        ]);

    return redirect()
        ->route('asset.history', $history->asset_id)
        ->with('success', 'Review & Status updated successfully!');
}




public function historyDelete(Request $request)
{
    $id = $request->id;

    $history = DB::table('asset_service_logs')->where('id', $id)->first();

    if (!$history) {
        return back()->with('error', 'Record not found!');
    }

    if ($history->review !== null) {
        return back()->with('error', 'You already got review. Delete not allowed.');
    }

    $filePath = public_path('.img/st_project/' . $history->notes);
    if ($history->notes && File::exists($filePath)) {
        File::delete($filePath);
    }

    DB::table('asset_service_logs')->where('id', $id)->delete();

    return redirect()->route('asset.history', $history->asset_id)
                     ->with('success', 'Service history deleted successfully!');
}


public function downloadPdf($id)
{
    $asset = DB::table('footer_icon')->where('id', $id)->first();
    $pdf = Pdf::loadView('back_end.footer_icon.asset_pdf', compact('asset'))
        ->setPaper([0, 0, 216, 144]); // 5x3 inch card

    return $pdf->download('asset-card-'.$asset->a_id.'.pdf');
}


public function updateStatus(Request $request, $id)
{
    $request->validate([
        'status' => 'required|in:Approve,Not Approve',
    ]);

    $history = DB::table('asset_service_logs')->where('id', $id)->first();

    if (!$history) {
        return back()->with('error', 'Record not found!');
    }

    if (auth()->user()->role != 3) {
        return back()->with('error', 'Unauthorized!');
    }

    DB::table('asset_service_logs')->where('id', $id)->update([
        'status' => $request->status,
    ]);

    return back()->with('success', 'Status updated successfully!');
}

}
