<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MerchantController extends Controller
{
    public function home(): View
    {
        return view('home', [
            'featuredMerchants' => Merchant::orderBy('id')->take(4)->get(),
            'merchantCount' => Merchant::count(),
            'categoryCount' => Merchant::query()->distinct()->count('category'),
        ]);
    }

    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($validated['q'] ?? '');
        $query = Merchant::query()->orderBy('id');

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $merchants = $query->get();

        return view('merchants.index', [
            'merchants' => $merchants,
            'categories' => $merchants->pluck('category')->unique()->values(),
            'search' => $search,
        ]);
    }

    public function show(string $slug): View
    {
        $merchant = Merchant::with('menuItems')->where('slug', $slug)->firstOrFail();

        return view('merchants.show', [
            'merchant' => $merchant,
        ]);
    }
}
