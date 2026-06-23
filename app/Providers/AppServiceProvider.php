<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Issue;
use App\Models\Project;
use App\Policies\IssuePolicy;
use App\Policies\ProjectPolicy;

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
            Gate::policy(Issue::class, IssuePolicy::class);
            Gate::policy(Project::class, ProjectPolicy::class);

    }
}
