<?php

namespace App\View\Components;

use App\Models\Category;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class MenuCategory extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        //Récupération de liste des catégories à l'aide du modele Catégory
        $categories = Category::limit(10)->get();
        //dd($categories);

        return view('components.menu-category', compact ('categories'));
    }
}
