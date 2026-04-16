<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $u_id = Auth::id();
        $role = (int) DB::table('users')->where('id', $u_id)->value('role');

        // ---------- ADMIN DASHBOARD ----------
        if ($role === 1) {
            return $this->dashboard(); // Dashboard function call
        }
        if ($role === 2) {
            return $this->dashboard(); // Dashboard function call
        }
        if ($role === 3) {
            return $this->dashboard(); // Dashboard function call
        }

        // ---------- NORMAL USER PAGE ----------
        $logo = DB::table("logo")->first();

        return view('index', [
            'logo'  => $logo,
        ]);
    }

    // ============================
    //      ADMIN DASHBOARD
    // ============================
public function dashboard()
{
    // existing totals
    $totalAssets      = DB::table('footer_icon')->count();
    $totalUsers       = DB::table('users')->count();
    $totalSkills      = DB::table('about_skill')->count();
    $totalFirstAnim   = DB::table('first_anim')->count();
    $totalAbouticon   = DB::table('about_icon')->count();
    $totalBannericon  = DB::table('banner_icon')->count();
    $totalCv          = DB::table('cv')->count();
    $totalSupplier    = DB::table('supplier')->count();
    $logo = DB::table('logo')->first();

    // ✅ HISTORY STATUS COUNTS
    // $noReview   = DB::table('asset_service_logs')->where('status', 'Pending')->count();
    // $goodReview = DB::table(table: 'asset_service_logs')->where('status', 'Approved')->count();
    // $badReview  = DB::table('asset_service_logs')->where('status', 'Not Approved')->count();

    // ✅ HISTORY STATUS COUNTS (TEXT BASED)
// $noReview = DB::table('asset_service_logs')
//             ->where('status', 'Pending')
//             ->count();

// $goodReview = DB::table('asset_service_logs')
//             ->where('status', 'Approved')
//             ->count();

// $badReview = DB::table('asset_service_logs')
//             ->where('status', 'Not Approved')
//             ->count();


   return view('dashboard', compact(
    'totalAssets','totalUsers','totalSkills','totalFirstAnim',
    'totalAbouticon','totalBannericon','totalCv','totalSupplier','logo',
    // 'noReview','goodReview','badReview'
));

}




}