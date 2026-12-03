<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminCompanyProfileController extends Controller
{
    public function index(): View
    {
        return view('admin.company-profiles.index', [
            'profiles' => CompanyProfile::orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.company-profiles.form', ['profile' => new CompanyProfile]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $validated['logo'] = $request->file('logo')?->storePublicly('company-profiles', 'public');
        CompanyProfile::create($validated);

        return redirect()->route('admin.company-profiles.index')->with('status', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit(CompanyProfile $companyProfile): View
    {
        return view('admin.company-profiles.form', ['profile' => $companyProfile]);
    }

    public function update(Request $request, CompanyProfile $companyProfile): RedirectResponse
    {
        $validated = $this->validatedData($request);

        if ($request->hasFile('logo')) {
            $newLogo = $request->file('logo')->storePublicly('company-profiles', 'public');
            $oldLogo = $companyProfile->logo;
            $validated['logo'] = $newLogo;
        }

        $companyProfile->update($validated);

        if (isset($oldLogo)) {
            Storage::disk('public')->delete($oldLogo);
        }

        return redirect()->route('admin.company-profiles.index')->with('status', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(CompanyProfile $companyProfile): RedirectResponse
    {
        $logo = $companyProfile->logo;
        $companyProfile->delete();

        if ($logo) {
            Storage::disk('public')->delete($logo);
        }

        return redirect()->route('admin.company-profiles.index')->with('status', 'Profil perusahaan berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:180'],
            'tagline' => ['required', 'string', 'max:255'],
            'about' => ['required', 'string', 'max:5000'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }
}
