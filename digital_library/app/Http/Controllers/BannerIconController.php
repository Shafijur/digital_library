<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class BannerIconController extends Controller
{
    // Show all reports
    public function index()
    {
        $banner_icons = DB::table('banner_icon')->orderByDesc('id')->get();

        return view('back_end.banner_icon.index', compact('banner_icons'));
    }

    // Show create form
    public function create()
    {
        return view('back_end.banner_icon.create');
    }

    // Store new report
    public function store(Request $request)
    {
        $request->validate([
            'link' => 'required',
        ]);

        DB::table('banner_icon')->insert([
            'link' => $request->link,
            'user_id' => auth()->user()->id, // creator id
        ]);

        return redirect()->route('banner_icon.index')->with('success','Report created successfully!');
    }

    // Edit form
    public function edit(Request $request)
    {
        $banner_icons = DB::table('banner_icon')->where('id', $request->id)->first();
        return view('back_end.banner_icon.edit', compact('banner_icons'));
    }

    // Update report
    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'link' => 'required',
        ]);

        DB::table('banner_icon')->where('id', $request->id)->update([
            'link' => $request->link,
        ]);

        return redirect()->route('banner_icon.index')->with('success', 'Report updated successfully!');
    }

    // Delete report
    public function destroy(Request $request)
    {
        $banner = DB::table('banner_icon')->where('id', $request->id)->first();

        if (!$banner) {
            abort(404);
        }

        // Only admin or report creator can delete
        if (auth()->user()->role != 1 && auth()->user()->id != $banner->user_id) {
            abort(403, 'Unauthorized action.');
        }

        DB::table('banner_icon')->where('id', $request->id)->delete();

        return redirect()->route('banner_icon.index')->with('success', 'Report deleted successfully!');
    }

    // Download PDF
    public function downloadPdf($id)
    {
        $banner = DB::table('banner_icon')->where('id', $id)->first();

        if (!$banner) {
            abort(404);
        }

        $pdf = Pdf::loadView('back_end.banner_icon.pdf', [
            'banner' => $banner
        ]);

        return $pdf->download('report_'.$banner->id.'.pdf');
    }
}
