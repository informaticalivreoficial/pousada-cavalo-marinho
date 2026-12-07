<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\URL;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        Blade::aliasComponent('admin.components.message', 'message');
        Paginator::useBootstrap();

        /*
         * O site é servido somente em HTTPS (Cloudflare + Traefik). Forçar o
         * esquema evita que URLs geradas no servidor saiam como "http://" e
         * sejam bloqueadas pelo navegador (mixed content).
         */
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        /*
         * As consultas ficam dentro de um view composer (executado apenas quando a
         * view é renderizada). Antes eram feitas no boot(), o que quebrava comandos
         * de build como `php artisan config:cache` quando o banco ainda não existe.
         */
        View::composer(['web.*', 'admin.*', 'adminlte::*', 'errors.*', 'errors::*'], function ($view) {
            try {
                $Links = \App\Models\Menu::whereNull('id_pai')
                    ->orderBy('created_at', 'DESC')
                    ->available()
                    ->get();

                $configuracoes = \App\Models\Configuracoes::find(1);

                $newsletterForm = \App\Models\NewsletterCat::where('sistema', 1)->where('status', 1)->get();
                
                $gbGallery = \App\Models\Galeria::available()->inRandomOrder()->limit(3)->get(); 
                
            } catch (\Throwable $e) {
                $Links = collect();
                $configuracoes = null;
                $gbGallery = collect();
                $newsletterForm = collect();
            }

            $view->with([
                'Links' => $Links,
                'configuracoes' => $configuracoes,
                'gbGallery' => $gbGallery,
                'newsletterForm' => $newsletterForm,
            ]);
        });  
    }
}
