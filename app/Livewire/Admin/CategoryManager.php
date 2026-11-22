<?php

namespace App\Livewire\Admin;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;

class CategoryManager extends Component
{
    public $editingId = null;
    public $name = '';
    public $slug = '';
    public $icon = 'category';
    public $isRequired = true;
    public $minBudgetPercent = 5;
    public $maxBudgetPercent = 25;
    public $description = '';
    public $successMessage = null;

    public function startEdit(int $id)
    {
        $cat = Category::findOrFail($id);
        $this->editingId = $cat->id;
        $this->name = $cat->name;
        $this->slug = $cat->slug;
        $this->icon = $cat->icon ?? 'category';
        $this->isRequired = (bool) $cat->is_required;
        $this->minBudgetPercent = (float) $cat->min_budget_percent;
        $this->maxBudgetPercent = (float) $cat->max_budget_percent;
        $this->description = $cat->description ?? '';
    }

    public function resetForm()
    {
        $this->reset(['editingId', 'name', 'slug', 'description']);
        $this->icon = 'category';
        $this->isRequired = true;
        $this->minBudgetPercent = 5;
        $this->maxBudgetPercent = 25;
    }

    public function saveCategory()
    {
        $slugValue = $this->slug ?: Str::slug($this->name);
        $this->slug = $slugValue;

        $this->validate([
            'name' => 'required|string|max:150',
            'slug' => ['required', 'string', Rule::unique('categories', 'slug')->ignore($this->editingId)],
            'minBudgetPercent' => 'required|numeric|min:0|max:100',
            'maxBudgetPercent' => 'required|numeric|gte:minBudgetPercent|max:100',
        ], [
            'maxBudgetPercent.gte' => 'Batas maksimum persentase harus >= batas minimum.',
        ]);

        $payload = [
            'name' => $this->name,
            'slug' => $this->slug,
            'icon' => $this->icon ?: 'category',
            'is_required' => (bool) $this->isRequired,
            'min_budget_percent' => $this->minBudgetPercent,
            'max_budget_percent' => $this->maxBudgetPercent,
            'description' => $this->description,
        ];

        if ($this->editingId) {
            Category::findOrFail($this->editingId)->update($payload);
            $this->successMessage = "Kategori \"{$this->name}\" berhasil diperbarui (FR-09).";
        } else {
            Category::create($payload);
            $this->successMessage = "Kategori baru \"{$this->name}\" berhasil ditambahkan (FR-09).";
        }

        $this->resetForm();
    }

    public function deleteCategory(int $id)
    {
        Category::findOrFail($id)->delete();
        $this->successMessage = 'Kategori berhasil dihapus.';
    }

    public function render()
    {
        return view('livewire.admin.category-manager', [
            'categories' => Category::withCount('vendors')->orderByDesc('is_required')->orderBy('name')->get(),
        ])->layout('components.layouts.admin', [
            'title' => 'Manajemen Kategori Layanan - Admin Temu Janji'
        ]);
    }
}
