<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Place;

class PlaceController extends Controller
{
    public function index(){
        $places = Place::all();

        return response()->json([
            'success' => true,
            'message' => 'Data places berhasil dimiliki',
            'data' => $places,
        ]);
    }
}
