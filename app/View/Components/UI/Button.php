<?php

namespace App\View\Components\UI;

use Illuminate\View\Component;

/**
 * Componente de exemplo do catálogo de UI do Design System STII.
 * Namespace App\View\Components\UI espelha resources/views/components/ui/.
 */
class Button extends Component
{
    public function __construct(
        public string $variant = 'primary',
        public string $type = 'button',
    ) {
    }

    public function render()
    {
        return view('components.ui.button');
    }
}
