<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CompanyProfileRequest;
use App\Models\CompanyProfile;
use App\Services\ImageUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CompanyProfileController extends Controller
{
    public function __construct(private readonly ImageUploadService $imageUploadService) {}

    public function index(): View
    {
        $profiles = CompanyProfile::latest('id')->paginate(10);

        return view('admin.company-profiles.index', [
            'profiles' => $profiles,
        ]);
    }

    public function create(): View
    {
        return view('admin.company-profiles.create');
    }

    public function store(CompanyProfileRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $isActive = $request->boolean('is_active');
        $data['is_active'] = $isActive;
        $data['image'] = $this->imageUploadService->replace(
            $request->file('image'),
            'profiles',
            null,
            'images/tentang.jpg'
        );

        if ($isActive) {
            CompanyProfile::query()->update(['is_active' => false]);
        }

        CompanyProfile::create($data);

        return redirect()
            ->route('admin.company-profiles.index')
            ->with('success', 'Profil perusahaan berhasil ditambahkan.');
    }

    public function edit(CompanyProfile $companyProfile): View
    {
        return view('admin.company-profiles.edit', [
            'profile' => $companyProfile,
        ]);
    }

    public function update(CompanyProfileRequest $request, CompanyProfile $companyProfile): RedirectResponse
    {
        $data = $request->safe()->except('image');
        $isActive = $request->boolean('is_active');
        $data['is_active'] = $isActive;
        $data['image'] = $this->imageUploadService->replace(
            $request->file('image'),
            'profiles',
            $companyProfile->image,
            'images/tentang.jpg'
        );

        if ($isActive) {
            CompanyProfile::where('id', '!=', $companyProfile->id)->update(['is_active' => false]);
        }

        $companyProfile->update($data);

        return redirect()
            ->route('admin.company-profiles.index')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(CompanyProfile $companyProfile): RedirectResponse
    {
        $this->imageUploadService->delete($companyProfile->image);
        $companyProfile->delete();

        return redirect()
            ->route('admin.company-profiles.index')
            ->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}
