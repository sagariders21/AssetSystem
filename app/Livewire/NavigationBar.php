<?php

namespace App\Livewire;

use Livewire\Component;

class NavigationBar extends Component
{
    public $isMobileMenuOpen = false;
    public $isAccountMenuOpen = false;

    public function toggleMobileMenu()
    {
        $this->isMobileMenuOpen = !$this->isMobileMenuOpen;
    }

    public function closeMobileMenu()
    {
        $this->isMobileMenuOpen = false;
    }

    public function toggleAccountMenu()
    {
        $this->isAccountMenuOpen = !$this->isAccountMenuOpen;
    }

    public function closeAccountMenu()
    {
        $this->isAccountMenuOpen = false;
    }

    public function logout()
    {
        auth()->logout();
        return redirect('/login');
    }

    public function render()
    {
        return view('livewire.navigation-bar');
    }
}
