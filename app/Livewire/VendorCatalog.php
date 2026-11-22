<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Vendor;
use Livewire\Component;

class VendorCatalog extends Component
{
    public $search = '';
    public $selectedCategory = '';
    public $selectedCity = '';
    public $maxPrice = 100000000;
    public $minRating = 0;
    public $sortBy = 'relevan';
    public $bookmarked = [];

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCategory' => ['as' => 'category', 'except' => ''],
        'selectedCity' => ['as' => 'city', 'except' => ''],
        'sortBy' => ['as' => 'sort', 'except' => 'relevan'],
    ];

    public function mount()
    {
        if (request()->has('category')) {
            $this->selectedCategory = request('category');
        }
        if (request()->has('city')) {
            $this->selectedCity = request('city');
        }
    }

    public function resetFilters()
    {
        $this->search = '';
        $this->selectedCategory = '';
        $this->selectedCity = '';
        $this->maxPrice = 100000000;
        $this->minRating = 0;
        $this->sortBy = 'relevan';
    }

    public function toggleBookmark($vendorId)
    {
        if (in_array($vendorId, $this->bookmarked)) {
            $this->bookmarked = array_diff($this->bookmarked, [$vendorId]);
        } else {
            $this->bookmarked[] = $vendorId;
        }
    }

    public function render()
    {
        // FR-06 & BR-03: Show ONLY active vendors in public catalog
        $query = Vendor::active()->with(['activePackages', 'reviews', 'activeSubscription.plan', 'categoryRef']);

        if (!empty($this->search)) {
            $s = '%' . $this->search . '%';
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', $s)
                  ->orWhere('description', 'like', $s)
                  ->orWhere('city', 'like', $s)
                  ->orWhere('category', 'like', $s);
            });
        }

        if (!empty($this->selectedCategory)) {
            $cat = $this->selectedCategory;
            $query->where(function ($q) use ($cat) {
                $q->where('category', 'like', '%' . $cat . '%')
                  ->orWhere('category_id', $cat)
                  ->orWhereHas('categoryRef', fn ($cq) => $cq->where('slug', $cat)->orWhere('name', 'like', '%' . $cat . '%'));
            });
        }

        if (!empty($this->selectedCity)) {
            $query->where('city', 'like', '%' . $this->selectedCity . '%');
        }

        if ($this->maxPrice < 100000000) {
            $query->where('starting_price', '<=', $this->maxPrice);
        }

        if ($this->minRating > 0) {
            $query->where('rating', '>=', $this->minRating);
        }

        // BM Sec 3 & 10: Order catalog by package priority then rating on default sort
        $prioritySql = "COALESCE((SELECT sp.catalog_priority FROM vendor_subscriptions vs JOIN subscription_plans sp ON vs.subscription_plan_id = sp.id WHERE vs.vendor_id = vendors.id AND vs.status IN ('active','trialing','grace_period') ORDER BY vs.id DESC LIMIT 1), 1)";

        match ($this->sortBy) {
            'rating' => $query->orderBy('rating', 'desc')->orderBy('reviews_count', 'desc'),
            'harga-rendah' => $query->orderBy('starting_price', 'asc'),
            'harga-tinggi' => $query->orderBy('starting_price', 'desc'),
            default => $query->orderByRaw("{$prioritySql} DESC")->orderBy('rating', 'desc')->orderBy('reviews_count', 'desc'),
        };

        $vendors = $query->get();

        // Dynamic categories managed by Admin (FR-09)
        $categories = Category::orderByDesc('is_required')->orderBy('name')->get();

        $cities = Vendor::active()->distinct()->pluck('city')->filter()->values()->all();
        if (empty($cities)) {
            $cities = ['Jakarta Selatan', 'Bandung', 'Bali', 'Yogyakarta', 'Surabaya'];
        }

        return view('livewire.vendor-catalog', [
            'vendors' => $vendors,
            'categories' => $categories,
            'cities' => $cities,
        ])->layout('components.layouts.app', [
            'title' => 'Katalog Vendor - Kurasi Vendor Pernikahan Terpercaya'
        ]);
    }
}
