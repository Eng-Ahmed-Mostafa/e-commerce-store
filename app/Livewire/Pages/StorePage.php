<?php

namespace App\Livewire\Pages;

use Livewire\Component;

/**
 * The static store pages (About, Contact, Privacy, Terms). One component
 * because they share the same shell; the copy lives in resources/views/pages.
 */
class StorePage extends Component
{
    public string $page = 'about';

    public function mount(): void
    {
        $this->page = match (request()->route()?->getName()) {
            'contact' => 'contact',
            'privacy' => 'privacy',
            'terms' => 'terms',
            default => 'about',
        };

        abort_unless(view()->exists('pages.' . $this->page), 404);
    }

    public function render()
    {
        return view('livewire.pages.store-page')->layout('layouts.user');
    }
}
