<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class Navbar extends Component
{
    public int $unreadCount = 0;

    public Collection $notifikasi;

    /**
     * Create a new component instance.
     */
    public function __construct(public string $title = '')
    {
        $this->notifikasi = collect();

        if (Auth::check()) {
            $user = Auth::user();
            $this->unreadCount = $user->unreadNotifications()->count();
            $this->notifikasi = $user->notifications()->latest()->limit(8)->get();
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.navbar');
    }
}
