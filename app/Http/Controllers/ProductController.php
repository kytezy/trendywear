<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Database\Eloquent\Builder;

class ProductController extends Controller
{
    /**
     * Default items per page
     */
    const PER_PAGE = 8;

    /**
     * Display a listing of products with filtering, sorting, and pagination.
     */
    public function index(Request $request): View
    {
        // Get all active categories for the filter sidebar
        $categories = Category::active()
            ->with('children')
            ->root()
            ->orderBy('sort_order')
            ->get();

        // Build the product query
        $products = Product::query()
            ->with('category')
            ->active()
            ->when($request->filled('category'), function ($query) use ($request) {
                $categorySlug = $request->category;
                
                // Check for special categories first
                if ($categorySlug === 'sale') {
                    $query->onSale();
                } elseif ($categorySlug === 'new-arrivals') {
                    $query->newArrivals();
                } elseif ($categorySlug === 'new') {
                    $query->newArrivals();
                } else {
                    // Regular category filter
                    $category = Category::where('slug', $categorySlug)->first();
                    
                    if ($category) {
                        // Get all subcategory IDs (including the parent)
                        $categoryIds = $this->getCategoryAndDescendantIds($category);
                        $query->whereIn('category_id', $categoryIds);
                    }
                }
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('price_range'), function ($query) use ($request) {
                $priceRange = $request->price_range;
                switch ($priceRange) {
                    case '0-25':
                        $query->where(function ($q) {
                            $q->whereRaw('COALESCE(sale_price, price) <', 25 * 56);
                        });
                        break;
                    case '25-50':
                        $query->where(function ($q) {
                            $q->whereRaw('COALESCE(sale_price, price) >=', 25 * 56)
                                ->whereRaw('COALESCE(sale_price, price) <', 50 * 56);
                        });
                        break;
                    case '50-100':
                        $query->where(function ($q) {
                            $q->whereRaw('COALESCE(sale_price, price) >=', 50 * 56)
                                ->whereRaw('COALESCE(sale_price, price) <', 100 * 56);
                        });
                        break;
                    case '100-200':
                        $query->where(function ($q) {
                            $q->whereRaw('COALESCE(sale_price, price) >=', 100 * 56)
                                ->whereRaw('COALESCE(sale_price, price) <', 200 * 56);
                        });
                        break;
                    case '200+':
                        $query->where(function ($q) {
                            $q->whereRaw('COALESCE(sale_price, price) >=', 200 * 56);
                        });
                        break;
                }
            })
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
            ->when($request->filled('on_sale'), function ($query) use ($request) {
                if ($request->on_sale === '1') {
                    $query->onSale();
                }
            })
            ->when($request->filled('is_new'), function ($query) use ($request) {
                if ($request->is_new === '1') {
                    $query->newArrivals();
                }
            })
            ->when($request->filled('in_stock'), function ($query) use ($request) {
                if ($request->in_stock === '1') {
                    $query->inStock();
                }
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
                    case 'oldest':
                        $query->orderBy('created_at', 'asc');
                        break;
                    case 'name_asc':
                        $query->orderBy('name', 'asc');
                        break;
                    case 'name_desc':
                        $query->orderBy('name', 'desc');
                        break;
                    case 'rating':
                        // Highest Rated - order by average rating (requires join with reviews)
                        $query->orderByDesc('(SELECT AVG(rating) FROM reviews WHERE reviews.product_id = products.id)');
                        break;
                    case 'popularity':
                        // Most Popular - order by number of order items
                        $query->orderByDesc('(SELECT COUNT(*) FROM order_items WHERE order_items.product_id = products.id)');
                        break;
                    default:
                        $query->orderBy('created_at', 'desc');
                }
            }, function ($query) {
                $query->orderBy('created_at', 'desc');
            });

        // Get current category for breadcrumb
        $currentCategory = null;
        if ($request->filled('category')) {
            $currentCategory = Category::where('slug', $request->category)->first();
        }

        // Paginate the results
        $perPage = $request->filled('per_page') ? min((int)$request->per_page, 48) : self::PER_PAGE;
        $products = $products->paginate($perPage)->appends($request->query());

        return view('products.index', compact('products', 'categories', 'currentCategory'));
    }

    /**
     * Display the search results.
     */
    public function search(Request $request): View
    {
        $search = $request->get('q', '');

        $products = Product::query()
            ->with('category')
            ->active()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(self::PER_PAGE);

        // Get categories for sidebar
        $categories = Category::active()
            ->with('children')
            ->root()
            ->orderBy('sort_order')
            ->get();

        return view('products.index', compact('products', 'categories', 'search'));
    }

    /**
     * Display a single product.
     */
    public function show(string $slug): View
    {
        $product = Product::where('slug', $slug)
            ->with(['category', 'reviews'])
            ->active()
            ->firstOrFail();

        // Get related products from the same category
        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        // Get breadcrumbs
        $breadcrumbs = $this->getBreadcrumbs($product->category);

        return view('products.show', compact('product', 'relatedProducts', 'breadcrumbs'));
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
     * Get products on sale (AJAX endpoint)
     */
    public function onSale(Request $request): View
    {
        $request->merge(['on_sale' => '1']);
        return $this->index($request);
    }

    /**
     * Get new arrival products (AJAX endpoint)
     */
    public function newArrivals(Request $request): View
    {
        $request->merge(['is_new' => '1']);
        return $this->index($request);
    }
}
