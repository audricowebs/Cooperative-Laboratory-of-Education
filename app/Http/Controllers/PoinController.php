<?php

namespace App\Http\Controllers;

use App\Services\BadgeService;
use App\Services\PoinService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PoinController extends Controller
{
    /**
     * Halaman Poin & Peringkat murid: total poin, rincian per sumber,
     * lencana (badges), dan tabel peringkat kelasnya.
     */
    public function index()
    {
        $user = Auth::user();

        $rincian = PoinService::rincian($user);
        BadgeService::sinkronkanUntukMurid($user, $rincian['total']);
        $user->load('badges');
        $peringkat = PoinService::peringkatKelas($user);

        return view('murid.poin.index', compact('user', 'rincian', 'peringkat'));
    }
}
