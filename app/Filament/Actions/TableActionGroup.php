<?php

namespace App\Filament\Actions;

use Filament\Actions\ActionGroup;

class TableActionGroup extends ActionGroup
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->label(false)
            ->icon('eos-menu');
    }
}
