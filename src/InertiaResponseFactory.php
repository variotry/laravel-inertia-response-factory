<?php

namespace Variotry;

use Inertia\ProvidesInertiaProperties;
use Inertia\Response;
use Inertia\ResponseFactory;

class InertiaResponseFactory extends ResponseFactory
{
    /**
     * Create an Inertia response.
     *
     * @param array<array-key, mixed>|\Illuminate\Contracts\Support\Arrayable<array-key, mixed>|ProvidesInertiaProperties $props
     */
    public function render( string $component, $props = [] ): Response
    {
        $enableHash = !( \Vite::isRunningHot() && config( 'vt-inertia-response-factory.disable_hash_on_vite_dev' ) );
        if ( $enableHash && config( 'vt-inertia-response-factory.enable_hash' ) == true )
        {
            $component = substr(
                hash( 'sha256', $component, false ),
                0,
                config( 'vt-inertia-response-factory.hash_length' )
            );
        }
        return parent::render( $component, $props );
    }
}
