<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a listing of all categories.
     */
    public function index(Request $request): View
    {
        $categories = Category::active()
            ->with('children')
            ->root()
            ->orderBy('sort_order')
            ->get();

        return view('categories.index', compact('categories'));
    }

    /**
     * Display a specific category with its products.
     */
    public function show(Request $request, string $slug): View
    {
        $category = Category::where('slug', $slug)
            ->with('children')
            ->active()
            ->firstOrFail();

        // Get all descendant category IDs
        $categoryIds = $this->getCategoryAndDescendantIds($category);

        // Build products query
        $products = Product::query()
            ->with('category')
            ->active()
            ->whereIn('category_id', $categoryIds)
            ->when($request->filled('min_price'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('price', '>=', $request->min_price)
                        ->orWhere('sale_price', '>=', $request->min_price);
                });
            })
            ->when($request->filled('max_price'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('price', '<=', $request->max_price)
                        ->orWhere('sale_price', '<=', $request->max_price);
                });
            })
            ->when($request->filled('sort'), function ($query) use ($request) {
                switch ($request->sort) {
                    case 'price_asc':
                        $query->orderByRaw('COALESCE(sale_price, price) ASC');
                        break;
                    case 'price_desc':
                        $query->orderByRaw('COALESCE(sale_price, price) DESC');
                        break;
                    case 'newest':
                        $query->orderBy('created_at', 'desc');
                        break;
                    case 'name_asc':
                        $query->orderBy('name', 'asc');
                        break;
                    default:
                        $query->orderBy('created_at', 'desc');
                }
            }, function ($query) {
                $query->orderBy('created_at', 'desc');
            })
            ->paginate(12)
            ->appends($request->query());

        // Get breadcrumbs
        $breadcrumbs = $this->getBreadcrumbs($category);

        // Get all categories for sidebar
        $allCategories = Category::active()
            ->with('children')
            ->root()
            ->orderBy('sort_order')
            ->get();

        return view('categories.show', compact('category', 'products', 'breadcrumbs', 'allCategories'));
    }

    /**
     * Get categories for the mega menu in navbar.
     */
    public function getMenuCategories()
    {
        return Category::active()
            ->with(['children' => function ($query) {
                $query->active()->orderBy('sort_order');
            }])
            ->root()
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * Get all category IDs including descendants
     */
    private function getCategoryAndDescendantIds(Category $category): array
    {
        $ids = [$category->id];

        foreach ($category->children as $child) {
            $ids = array_merge($ids, $this->getCategoryAndDescendantIds($child));
        }

        return $ids;
    }

    /**
     * Get breadcrumbs for a category
     */
    private function getBreadcrumbs(?Category $category): array
    {
        $breadcrumbs = [];
        
        if ($category) {
            $breadcrumbs[] = [
                'name' => $category->name,
                'slug' => $category->slug
            ];

            // Add parent categories
            $parent = $category->parent;
            while ($parent) {
                array_unshift($breadcrumbs, [
                    'name' => $parent->name,
                    'slug' => $parent->slug
                ]);
                $parent = $parent->parent;
            }
        }

        return $breadcrumbs;
    }

    /**
     * Get categories tree as JSON (for AJAX requests)
     */
    public function getCategoriesTree()
    {
        $categories = Category::active()
            ->with(['children' => function ($query) {
                $query->active()->orderBy('sort_order');
            }])
            ->root()
            ->orderBy('sort_order')
            ->get();

        return response()->json($categories);
    }
}
