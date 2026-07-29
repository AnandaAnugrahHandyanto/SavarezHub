<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\UserRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\EloquentUserRepository;
use App\Contracts\RoleRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\EloquentRoleRepository;
use App\Contracts\ServerRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\EloquentServerRepository;
use App\Contracts\AgentRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\EloquentAgentRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);
        $this->app->bind(RoleRepositoryInterface::class, EloquentRoleRepository::class);
        $this->app->bind(ServerRepositoryInterface::class, EloquentServerRepository::class);
        $this->app->bind(AgentRepositoryInterface::class, EloquentAgentRepository::class);
        $this->app->bind(\App\Contracts\DashboardRepositoryInterface::class, \App\Infrastructure\Persistence\Eloquent\EloquentDashboardRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Gate::policy(\App\Models\User::class, \App\Policies\UserPolicy::class);
        \Illuminate\Support\Facades\Gate::policy(\App\Models\Role::class, \App\Policies\RolePolicy::class);
    }
}
