<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use App\Models\User;

class ProfilSuperAdminController extends Controller
{
    public function index()
    {
        $iduser = Session::get('iduser');
        $user = User::find($iduser);
        return view('superadmin.setting.profil', [
            'title' => 'Profil Super Admin',
            'page_title' => 'Profil Super Admin',
            'data' => $user
        ]);
    }
}
