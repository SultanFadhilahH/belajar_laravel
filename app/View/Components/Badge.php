<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Badge extends Component
{
    /**
     * Badge color: primary, secondary, success, danger, warning, info, light, dark
     */
    public $color;

    /**
     * Badge text
     */
    public $text;

    /**
     * Create a new component instance.
     */
    public function __construct($color = 'primary', $text = '')
    {
        $this->color = $color;
        $this->text = $text;
    }

    /**
     * Get the badge CSS class based on color
     */
    public function badgeClass()
    {
        return 'bg-' . $this->color;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.badge');
    }
}
