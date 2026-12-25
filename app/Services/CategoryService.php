<?php

namespace App\Services;

use App\DTOs\CategoryData;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CategoryService
{
    /**
     * Icon keys understood by the frontend (mapped to Lucide components).
     *
     * @var list<string>
     */
    public const ICONS = [
        'layout-grid',
        'utensils',
        'shirt',
        'wrench',
        'heart-pulse',
        'car',
        'graduation-cap',
        'shopping-bag',
        'sparkles',
        'home',
        'cpu',
        'tag',
    ];

    public function list(): array
    {
        return Category::query()
            ->withCount('businesses')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get()
            ->map(fn (Category $c) => [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'icon' => $c->icon,
                'sort_order' => $c->sort_order,
                'businesses_count' => $c->businesses_count,
            ])->all();
    }

    public function create(CategoryData $data): Category
    {
        return Category::create([
            'name' => $data->name,
            'slug' => $this->uniqueSlug(Str::slug($data->name) ?: 'category'),
            'icon' => $data->icon,
            'sort_order' => $data->sortOrder ?? ((int) (Category::max('sort_order') ?? 0) + 10),
        ]);
    }

    public function delete(Category $category): void
    {
        if ($category->businesses()->exists()) {
            throw ValidationException::withMessages([
                'category' => 'This category still has business listings and cannot be deleted.',
            ]);
        }

        $category->delete();
    }

    private function uniqueSlug(string $base): string
    {
        $slug = $base;
        $suffix = 2;

        while (Category::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix;
            $suffix++;
        }

        return $slug;
    }
}
