<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Models\Anak;
use Carbon\Carbon;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer('layouts.navbar1', function ($view) {

            $anakNavbar = null;

            if (Auth::check()) {

                $cacheKey = 'anak_navbar_' . Auth::id();

                // Ambil dari cache, kalau ga ada baru query
                $anakNavbar = Cache::remember(
                    $cacheKey,
                    now()->addMinutes(10),
                    function () {
                        // Ambil anak terakhir yang dibuat atau diedit
                        $anak = Anak::where('user_id', Auth::id())
                                    ->latest('updated_at')
                                    ->first();

                        if ($anak && $anak->tanggal_lahir) {
                            $anak->usia = Carbon::parse($anak->tanggal_lahir)->age;
                        }

                        return $anak;
                    }
                );
            }

            $view->with('anakNavbar', $anakNavbar);
        });
    }
}
