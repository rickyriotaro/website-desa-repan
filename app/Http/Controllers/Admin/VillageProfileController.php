<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VillageProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profile = VillageProfile::first();
        return view('admin.village-profile.index', compact('profile'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $profile = VillageProfile::first();
        if ($profile) {
            return redirect()->route('admin.village-profile.edit');
        }
        return view('admin.village-profile.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'village_name' => 'required|string|max:255',
            'head_of_village' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'history' => 'nullable|string',
            'welcome_message' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Ganti organization_chart dengan logo
            'map_embed_url' => 'nullable|string',
            'organization_members' => 'nullable|array',
            'organization_members.*.name' => 'nullable|string',
            'organization_members.*.position' => 'nullable|string',
            'organization_members.*.photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->except(['logo', 'organization_members']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('village_profile', 'public');
        }

        // Handle organization_members
        if ($request->has('organization_members')) {
            $members = [];
            foreach ($request->organization_members as $index => $member) {
                $photoPath = null;
                if ($request->hasFile("organization_members.{$index}.photo")) {
                    $photoPath = $request->file("organization_members.{$index}.photo")->store('organization_members', 'public');
                }
                $members[] = [
                    'name' => $member['name'],
                    'position' => $member['position'],
                    'photo' => $photoPath,
                ];
            }
            $data['organization_members'] = $members;
        }

        VillageProfile::create($data);

        return redirect()->route('admin.village-profile.index')->with('success', 'Profil desa berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit()
    {
        $profile = VillageProfile::first();
        if (!$profile) {
            return redirect()->route('admin.village-profile.create');
        }
        return view('admin.village-profile.edit', compact('profile'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $profile = VillageProfile::first();

        $request->validate([
            'village_name' => 'required|string|max:255',
            'head_of_village' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'history' => 'nullable|string',
            'welcome_message' => 'nullable|string',
            'vision' => 'nullable|string',
            'mission' => 'nullable|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', // Ganti organization_chart dengan logo
            'map_embed_url' => 'nullable|string',
            'organization_members' => 'nullable|array',
            'organization_members.*.name' => 'nullable|string',
            'organization_members.*.position' => 'nullable|string',
            'organization_members.*.photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->except(['logo', 'organization_members']);

        if ($request->hasFile('logo')) {
            if ($profile->logo) {
                Storage::disk('public')->delete($profile->logo);
            }
            $data['logo'] = $request->file('logo')->store('village_profile', 'public');
        }

        // Handle organization_members
        if ($request->has('organization_members')) {
            $members = [];
            foreach ($request->organization_members as $index => $member) {
                $photoPath = $profile->organization_members[$index]['photo'] ?? null;
                if ($request->hasFile("organization_members.{$index}.photo")) {
                    if ($photoPath) {
                        Storage::disk('public')->delete($photoPath);
                    }
                    $photoPath = $request->file("organization_members.{$index}.photo")->store('organization_members', 'public');
                }
                $members[] = [
                    'name' => $member['name'],
                    'position' => $member['position'],
                    'photo' => $photoPath,
                ];
            }
            $data['organization_members'] = $members;
        }

        $profile->update($data);

        return redirect()->route('admin.village-profile.index')->with('success', 'Profil desa berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy()
    {
        $profile = VillageProfile::first();
        if ($profile) {
            if ($profile->logo) {
                Storage::disk('public')->delete($profile->logo);
            }
            if ($profile->organization_chart_url) {
                Storage::disk('public')->delete($profile->organization_chart_url);
            }
            $profile->delete();
        }

        return redirect()->route('admin.village-profile.index')->with('success', 'Profil desa berhasil dihapus!');
    }
}
