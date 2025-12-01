<?php

namespace App\Livewire;

use Livewire\Component;

class Footer extends Component
{
    public $socialLinks = [
        'facebook' => 'https://facebook.com',
        'instagram' => 'https://instagram.com',
        'twitter' => 'https://twitter.com',
        'github' => 'https://github.com',
        'youtube' => 'https://youtube.com',
    ];

    public function goToAbout()
    {
        return redirect()->route('about');
    }

    public function goToContact()
    {
        return redirect()->route('contact');
    }

    public function goToSocial($platform)
    {
        $url = $this->socialLinks[$platform] ?? '#';
        return redirect()->away($url);
    }

    public function render()
    {
        return view('livewire.footer');
    }
}
