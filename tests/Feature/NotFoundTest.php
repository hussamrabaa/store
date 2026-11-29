<?php

namespace Tests\Feature;

use Tests\TestCase;

class NotFoundTest extends TestCase
{
    public function test_unknown_pages_render_the_custom_404_page(): void
    {
        $response = $this->get('/this-page-does-not-exist');

        $response->assertNotFound();
        $response->assertSee('Page not found');
        $response->assertSee('We can&#039;t find that page', false);
        $response->assertSee('404');
        $response->assertSee('Back to home');
        $response->assertSee('Browse products');
        $response->assertSee(route('home'), false);
        $response->assertSee(route('products.index'), false);
        $response->assertSee(route('pages.why-us'), false);
        $response->assertSee(route('pages.contact'), false);
    }

    public function test_pages_that_abort_with_404_render_the_custom_404_page(): void
    {
        $response = $this->get('/locale/xx');

        $response->assertNotFound();
        $response->assertSee('Page not found');
    }
}
