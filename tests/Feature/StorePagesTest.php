<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorePagesTest extends TestCase
{
    use RefreshDatabase;
    public function test_store_pages_render_and_are_linked_from_the_storefront(): void
    {
        foreach (['about' => 'About us', 'contact' => 'Contact us', 'privacy' => 'Privacy policy', 'terms' => 'Terms and conditions'] as $url => $heading) {
            $this->get('/'.$url)->assertStatus(200)->assertSee($heading);
        }

        $this->get('/')
            ->assertStatus(200)
            ->assertSee(route('about'), false)
            ->assertSee(route('contact'), false)
            ->assertSee(route('privacy'), false)
            ->assertSee(route('terms'), false);
    }
}
