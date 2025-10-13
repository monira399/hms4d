<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class HrController extends Controller
{
    // Create Designation Index Page
    public function designationIndex()
    {
        return Inertia::render('hr_manage/CreateDesignation');
    }
}
