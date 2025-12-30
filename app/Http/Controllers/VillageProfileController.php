<?php

namespace App\Http\Controllers;

use App\Models\VillageProfile;
use Illuminate\Http\Request;

class VillageProfileController extends Controller
{
    public function index()
    {
        $profile = VillageProfile::first();
        return view("village-profile.index", compact("profile"));
    }

    public function history()
    {
        $profile = VillageProfile::first();
        return view("village-profile.history", compact("profile"));
    }

    public function visionMission()
    {
        $profile = VillageProfile::first();
        return view("village-profile.vision-mission", compact("profile"));
    }

    public function organization()
    {
        $profile = VillageProfile::first();
        return view("village-profile.organization", compact("profile"));
    }
}
