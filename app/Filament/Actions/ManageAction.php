<?php

namespace App\Filament\Actions;

use Filament\Actions\Action;

class ManageAction extends Action
{
    public static function getDefaultName(): ?string
    {
        return 'manage';
    }
    protected function setUp(): void
    {
        parent::setUp();

        $this->label(__('components.actions.manage'));
        $this->color('primary');
        $this->icon('eos-cluster-management-o');
    }
}
