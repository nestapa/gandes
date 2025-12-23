<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyProfileController extends Controller
{
    public function index()
    {
        // Redirect to edit the first record (or create it if not exists)
        $profile = CompanyProfile::firstOrCreate(['id' => 1]);
        return redirect()->route('company-profile.edit', $profile->id);
    }

    public function edit($id)
    {
        $item = CompanyProfile::findOrFail($id);
        return view('pages.company_profile.edit', compact('item'));
    }

    public function update(Request $request, $id)
    {
        $item = CompanyProfile::findOrFail($id);

        $data = $request->validate([
            'header_title' => 'nullable|string|max:255',
            'header_content' => 'nullable|string',
            'header_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'video_url' => 'nullable|string|url',
            'vision_title' => 'nullable|string|max:255',
            'vision_content' => 'nullable|string',
            'vision_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'count_project' => 'nullable|string',
            'count_team' => 'nullable|string',
            'count_review' => 'nullable|string',
            'address' => 'nullable|string',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'open_hours' => 'nullable|string',
            'map_embed_code' => 'nullable|string',
            'footer_description' => 'nullable|string',
        ]);

        if ($request->hasFile('header_image')) {
            if ($item->header_image) {
                Storage::delete($item->header_image);
            }
            $data['header_image'] = $request->file('header_image')->store('assets/company-profile', 'public');
        }

        if ($request->hasFile('vision_image')) {
            if ($item->vision_image) {
                Storage::delete($item->vision_image);
            }
            $data['vision_image'] = $request->file('vision_image')->store('assets/company-profile', 'public');
        }

        $item->update($data);

        return redirect()->route('company-profile.edit', $item->id)->with('success', 'Company Profile updated successfully.');
    }
}
