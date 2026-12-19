<?php

namespace Templates\Tattoo\Providers;

use Illuminate\Support\Facades\View;
use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class TattooTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Tattoo';

    protected string $moduleNameLower = 'tattoo';

    public function boot(): void
    {
        // Other templates compose the Base master and hide its header and
        // footer on every site. Register after they do, and only put this
        // chrome back when Tattoo is the active template. empty(false) still
        // prints the black bar and the footer.
        $this->app->booted(function () {
            View::composer('templates.base::layouts.master', function ($view) {
                $name = '';
                try {
                    if (function_exists('template_name')) {
                        $name = strtolower((string) template_name());
                    }
                } catch (\Throwable $e) {
                    $name = '';
                }
                if ($name === 'tattoo') {
                    $view->with('disable_header', false);
                    $view->with('disable_footer', false);
                }
            });
        });
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
