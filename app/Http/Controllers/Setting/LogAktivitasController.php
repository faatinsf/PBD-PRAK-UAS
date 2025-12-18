<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Models\Setting\LogAktivitas;

class LogAktivitasController extends Controller
{
    public function index()
    {
        $data = LogAktivitas::all();
        return view('superadmin.setting.log', [
            'title' => 'Log Aktivitas',
            'page_title' => 'Log Aktivitas',
            'data' => $data
        ]);
    }
}
