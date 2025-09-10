<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Storage;

class QrController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'member')->get();
        return view('admin.qr.index', compact('users'));
    }
    public function download($id)
    {
        $user = User::findOrFail($id);
        $qr = QrCode::format('png')->size(300)->margin(2)->generate($user->unique_key);

        return response($qr)
            ->header('Content-Type', 'image/png')
            ->header('Content-Disposition', 'attachment; filename="' . $user->name . '_qrcode.png"');
    }
}
