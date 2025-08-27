<?php

namespace App\View\Components;

use App\Models\Cafe;
use Illuminate\View\Component;

class CafeCard extends Component
{
    public Cafe $cafe;
    public string $size;

    public function __construct(Cafe $cafe, string $size = 'md')
    {
        $this->cafe = $cafe;
        $this->size = $size;
    }

    public function render()
    {
        return view('components.cafe-card');
    }
}