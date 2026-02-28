<?php

declare(strict_types=1);

namespace URLCV\UrlCleaner\Laravel;

use Illuminate\Support\ServiceProvider;

class UrlCleanerServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'url-cleaner');
    }
}
