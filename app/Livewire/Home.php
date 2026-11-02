<?php

namespace App\Livewire;

use App\Models\Vendor;
use App\Models\Review;
use Livewire\Component;

class Home extends Component
{
    public $quickBudget = 80000000;
    public $quickGuests = 300;
    public $quickCity = 'Jakarta Selatan';

    public function startAiPlanner()
    {
        return redirect()->route('ai-planner', [
            'budget' => $this->quickBudget,
            'guests' => $this->quickGuests,
            'city' => $this->quickCity,
        ]);
    }

    public function render()
    {
        $featuredVendors = Vendor::with(['packages', 'reviews'])->take(6)->get();
        $reviews = Review::with('vendor')->take(3)->get();

        return view('livewire.home', [
            'featuredVendors' => $featuredVendors,
            'reviews' => $reviews,
        ])->layout('components.layouts.app', [
            'title' => 'Temu Janji - Rancang Hari Bahagiamu, Sesuai Anggaran'
        ]);
    }
}
