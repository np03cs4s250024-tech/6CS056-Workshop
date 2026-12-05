<?php

namespace App\Providers;

use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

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
        Gate::define('manage-course', function (User $user, Course $course) {

            // Admin can manage every course.
            if ($user->role === 'admin') {
                return true;
            }

            // Normal users can manage only their own courses.
            return $user->id === $course->user_id;
        });
    }
}
