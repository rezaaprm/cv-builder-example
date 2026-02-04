<?php

namespace App\Http\Controllers\Frontend;

use Carbon\Carbon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// Import Model
use App\Models\About;
use App\Models\Achievement;
use App\Models\Dashboard;
use App\Models\Education;
use App\Models\Expertise;
use App\Models\Organisational;
use App\Models\Practical;

class ViewController extends Controller
{
    public function index()
    {
        $profile = Dashboard::first();

        $about = About::first();
        $achievements = Achievement::all();
        $profile = Dashboard::first();
        $educations = Education::all();
        $expertises = Expertise::all();
        $organisations = Organisational::all();
        $practicals = Practical::all();

        return view('frontend.index', compact(
            'profile',

            'about',
            'achievements',
            'profile',
            'educations',
            'expertises',
            'organisations',
            'practicals'
        ));
    }
}
