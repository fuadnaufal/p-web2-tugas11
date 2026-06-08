<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Buku; // Pastikan import model Buku

class BukuCard extends Component
{
    // Daftarkan properti secara publik agar bisa langsung dipakai di Blade View
    public $buku;
    public $showActions;

    /**
     * Create a new component instance.
     */
    public function __construct($buku, $showActions = true)
    {
        $this->buku = $buku;
        $this->showActions = $showActions;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.buku-card');
    }
}