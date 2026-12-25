<?php

namespace Templates\Mgviolinmaker\Providers;

use MicroweberPackages\LaravelTemplates\Providers\BaseTemplateServiceProvider;

class MgviolinmakerTemplateServiceProvider extends BaseTemplateServiceProvider
{
    protected string $moduleName = 'Mgviolinmaker';

    protected string $moduleNameLower = 'mgviolinmaker';

    public function boot(): void
    {
    }

    public function register(): void
    {
        $this->registerConfig();
        $this->registerViews();
    }
}
