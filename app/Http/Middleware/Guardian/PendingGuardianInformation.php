<?php

namespace App\Http\Middleware\Guardian;

use App\Filament\Guardian\Pages\Auth\GuardianInformationRegister;
use App\Filament\Provider\Pages\Auth\ProviderInformationRegister;
use App\Http\Middleware\OnBoardings;
use Closure;
use Illuminate\Http\Request;

class PendingGuardianInformation extends OnBoardings
{
    public function handleOnBoarding(Request $request, Closure $next): mixed
    {
        if ($this->user->isGuardian() && !$this->user->guardian) {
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
        return GuardianInformationRegister::getUrl(panel: $this->currentPanel->getId());
    }
}
