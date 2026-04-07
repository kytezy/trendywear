<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Share menu categories with all views
        $this->shareMenuCategories();
    }

    /**
     * Share menu categories with all views for the navbar mega menu
     */
    protected function shareMenuCategories(): void
    {
        try {
            // Check if categories table exists before querying
            if (!\DB::getSchemaBuilder()->hasTable('categories')) {
                view()->share('menuCategories', collect([]));
                return;
            }

            // Cache the categories for performance
            $categories = Category::active()
                ->with(['children' => function ($query) {
                    $query->active()->orderBy('sort_order');
                }])
                ->root()
                ->orderBy('sort_order')
                ->get();

            view()->share('menuCategories', $categories);
        } catch (\Exception $e) {
            // If database doesn't exist yet, share empty collection
            view()->share('menuCategories', collect([]));
        }
    }
}
