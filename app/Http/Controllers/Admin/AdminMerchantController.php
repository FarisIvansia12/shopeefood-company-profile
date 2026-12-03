<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminMerchantController extends Controller
{
    public function index(): View
    {
        return view('admin.merchants.index', [
            'merchants' => Merchant::withCount('menuItems')->orderBy('name')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.merchants.form', ['merchant' => new Merchant]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);
        $validated['slug'] = $this->uniqueSlug($validated['name']);
        $validated['image'] = $request->file('image')->storePublicly('merchants', 'public');
        Merchant::create($validated);

        return redirect()->route('admin.merchants.index')->with('status', 'Merchant berhasil ditambahkan.');
    }

    public function edit(Merchant $merchant): View
    {
        return view('admin.merchants.form', compact('merchant'));
    }

    public function update(Request $request, Merchant $merchant): RedirectResponse
    {
        $validated = $this->validatedData($request, $merchant);
        $validated['slug'] = $this->uniqueSlug($validated['name'], $merchant);

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->storePublicly('merchants', 'public');
            $oldImage = $merchant->image;
            $validated['image'] = $newImage;
        }

        $merchant->update($validated);

        if (isset($oldImage) && str_starts_with($oldImage, 'merchants/')) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.merchants.index')->with('status', 'Merchant berhasil diperbarui.');
    }

    public function destroy(Merchant $merchant): RedirectResponse
    {
        $image = $merchant->image;
        $merchant->delete();

        if (str_starts_with($image, 'merchants/')) {
            Storage::disk('public')->delete($image);
        }

        return redirect()->route('admin.merchants.index')->with('status', 'Merchant berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Merchant $merchant = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:3000'],
            'address' => ['required', 'string', 'max:255'],
            'opening_hours' => ['required', 'string', 'max:60'],
            'price_range' => ['nullable', 'string', 'max:30'],
            'image' => [$merchant ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
    }

    private function uniqueSlug(string $name, ?Merchant $merchant = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $suffix = 2;

        while (Merchant::where('slug', $slug)->when($merchant, fn ($query) => $query->whereKeyNot($merchant->id))->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}
