<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Models\Menu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function menus(Request $request): View
    {
        $category = $request->string('category')->toString();
        $bestSellerOnly = $request->boolean('best_seller');

        $menus = $this->filteredMenus($category, $bestSellerOnly);

        return view('admin.reports.menus', [
            'menus' => $menus,
            'categories' => ['Kopi', 'Non-Kopi', 'Makanan', 'Dessert'],
            'selectedCategory' => $category,
            'bestSellerOnly' => $bestSellerOnly,
            'totalPrice' => $menus->sum('price'),
            'bestSellerCount' => $menus->where('is_best_seller', true)->count(),
        ]);
    }

    public function exportMenusPdf(Request $request): Response
    {
        $category = $request->string('category')->toString();
        $bestSellerOnly = $request->boolean('best_seller');

        $menus = $this->filteredMenus($category, $bestSellerOnly);
        $profile = CompanyProfile::current();

        $pdf = Pdf::loadView('admin.reports.menus-pdf', [
            'menus' => $menus,
            'profile' => $profile,
            'selectedCategory' => $category,
            'bestSellerOnly' => $bestSellerOnly,
            'totalPrice' => $menus->sum('price'),
            'bestSellerCount' => $menus->where('is_best_seller', true)->count(),
            'printedAt' => now(),
        ])->setPaper('a4', 'portrait');

        $filename = 'laporan-menu-ruang-seduh-'.now()->format('Ymd-His').'.pdf';

        if ($request->boolean('download')) {
            return $pdf->download($filename);
        }

        return $pdf->stream($filename);
    }

    /**
     * @return Collection<int, Menu>
     */
    private function filteredMenus(string $category, bool $bestSellerOnly)
    {
        return Menu::query()
            ->when($category !== '', fn ($query) => $query->where('category', $category))
            ->when($bestSellerOnly, fn ($query) => $query->where('is_best_seller', true))
            ->orderBy('category')
            ->orderBy('name')
            ->get();
    }
}
