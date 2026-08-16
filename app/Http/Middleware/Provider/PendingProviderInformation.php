<?php

namespace App\Http\Middleware\Provider;

use App\Filament\Provider\Pages\Auth\ProviderInformationRegister;
use App\Http\Middleware\OnBoardings;
use App\Models\User;
use Closure;
use Filament\Facades\Filament;
use Filament\Pages\Dashboard;
use Illuminate\Http\Request;

class PendingProviderInformation extends OnBoardings
{
    public function handleOnBoarding(Request $request, Closure $next): mixed
    {
        if ($this->user->isProvider() && !$this->user->provider) {
            if ($request->fullUrl() !== $this->redirectTo()) {
                return redirect($this->redirectTo());
            }
        } elseif ($request->fullUrl() === $this->redirectTo()) {
            return redirect($this->redirectToAfter());
        }

        return $next($request);
    }

    public function redirectTo(): string
    {
        return ProviderInformationRegister::getUrl(panel: $this->currentPanel->getId());
    }
}
