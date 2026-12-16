<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pagination memakai Bootstrap (template memakai Bootstrap 4)
        Paginator::useBootstrapFour();

        // Link menu "Author" di navbar
        View::composer('layouts.app', function ($view) {
            $view->with('navAuthor', User::orderBy('id')->first());
        });

        // Data widget sidebar: kategori, artikel terbaru, artikel populer
        View::composer('frontend.partials.sidebar', function ($view) {
            $view->with([
                'sidebarCategories' => Category::withCount(['posts' => fn ($q) => $q->published()])
                    ->orderBy('name')->get(),
                'sidebarLatest' => Post::published()->latest('published_at')->take(3)->get(),
                'sidebarPopular' => Post::published()->orderByDesc('views')->take(3)->get(),
            ]);
        });
    }
}
