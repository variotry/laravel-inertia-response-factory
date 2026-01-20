<?php

namespace Variotry;
use Illuminate\Support\ServiceProvider;
use Variotry\InertiaResponseFactory as MyInertiaResponseFactory;
use Inertia\ResponseFactory;

class InertiaResponseFactoryServiceProvider extends ServiceProvider
{
    const CONF_NAME = "vt-inertia-response-factory";

    protected $config = __DIR__ . '/config/' . self::CONF_NAME . '.php';

    public function register() : void
    {
        // config merge, bind
        $this->mergeConfigFrom( $this->config, self::CONF_NAME );
    }

    public function boot() : void
    {
        $this->publishes( [
            $this->config => config_path( self::CONF_NAME . '.php' ),
        ], 'vt-inertia-response-factory:config' );
        $this->app->bind( ResponseFactory::class, MyInertiaResponseFactory::class );
    }
}