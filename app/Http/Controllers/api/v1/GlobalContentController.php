<?php

namespace App\Http\Controllers\api\v1;

// Controllers
use App\Http\Controllers\Controller;

// Laravel
use Illuminate\Http\Request;

class GlobalContentController extends Controller
{
    public function index(Request $partial)
    {
        // Validate $page parameter

        // Get Global content


        return response()->json(
            [
                'message' => 'Hello Global Page Content! Paratial: ' . $partial->get('partial')
            ]
        );
    }
}
