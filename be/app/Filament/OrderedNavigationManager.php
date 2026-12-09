<?php

namespace App\Filament;

use App\Support\MenuAdmin;
use Filament\Navigation\NavigationManager;

/** Applica alle voci del menù l'ordine scelto dall'admin; le voci non ordinate seguono, nell'ordine di default. */
class OrderedNavigationManager extends NavigationManager
{
    public function get(): array
    {
        if (! $this->panel->hasNavigationBuilder()) {
            if (! $this->isNavigationMounted) {
                $this->mountNavigation();
            }

            $posizioni = array_flip(MenuAdmin::ordine());

            foreach ($this->navigationItems as $voce) {
                $voce->sort($posizioni[$voce->getKey()] ?? 1000 + max($voce->getSort(), 0));
            }
        }

        return parent::get();
    }
}
