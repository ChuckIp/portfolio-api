<?php

namespace App\Http\Controllers\api\v1;

// Controllers
use App\Http\Controllers\Controller;

// Laravel
use Illuminate\Http\Request;

class PageContentController extends Controller
{
    public function index(Request $page)
    {
        // Validate $page parameter

        // Get Page content


        return response()->json(
            [
                'message' => 'Hello Page Content! Page: ' . $page->get('page')
            ]
        );
    }
}
