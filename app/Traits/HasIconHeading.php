<?php

namespace App\Traits;

use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

/**
 * @method string | Htmlable getTitle()
 */
trait HasIconHeading
{
    protected ?string $headingIcon = null;

    public function getHeading(): string | Htmlable | null
    {
        if (is_null($this->getHeadingIcon())) {
            return parent::getHeading();
        }

        $icon = Blade::render(svg($this->getHeadingIcon(), 'heading-icon')->toHtml());

        return new HtmlString("
        <div class='flex items-center gap-x-3'>
            {$icon}
            <span>{$this->getTitle()}</span>
        </div>
    ");
    }

    public function setHeadingIcon(string $icon): void
    {
        $this->headingIcon = $icon;
    }

    public function getHeadingIcon(): ?string
    {
//        dd($this->getResource()::getNavigationIcon());
        return $this->headingIcon ?? $this->getResource()::getNavigationIcon();
    }
}
