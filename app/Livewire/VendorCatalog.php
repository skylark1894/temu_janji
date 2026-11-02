<?php

namespace App\Livewire;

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
        $query = Vendor::with(['packages', 'reviews']);

        if (!empty($this->search)) {
            $s = '%' . $this->search . '%';
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', $s)
                  ->orWhere('description', 'like', $s)
                  ->orWhere('city', 'like', $s)
                  ->orWhere('category', 'like', $s);
            });
        }

        if (!empty($this->selectedCategory)) {
            $query->where('category', $this->selectedCategory);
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

        match($this->sortBy) {
            'rating' => $query->orderBy('rating', 'desc')->orderBy('reviews_count', 'desc'),
            'harga-rendah' => $query->orderBy('starting_price', 'asc'),
            'harga-tinggi' => $query->orderBy('starting_price', 'desc'),
            default => $query->orderBy('is_featured', 'desc')->orderBy('rating', 'desc'),
        };

        $vendors = $query->get();

        $categories = [
            'Venue' => 'Venue & Lokasi',
            'Katering' => 'Katering & Jamuan',
            'Dekorasi' => 'Dekorasi & Florist',
            'Fotografi' => 'Foto & Sinematografi',
            'Gaun & Rias' => 'Gaun & Rias Pengantin',
            'Musik & MC' => 'Musik & Pemandu Acara',
        ];

        $cities = ['Jakarta Selatan', 'Bandung', 'Bali', 'Yogyakarta', 'Surabaya'];

        return view('livewire.vendor-catalog', [
            'vendors' => $vendors,
            'categories' => $categories,
            'cities' => $cities,
        ])->layout('components.layouts.app', [
            'title' => 'Katalog Vendor - Kurasi Vendor Pernikahan Terpercaya'
        ]);
    }
}
