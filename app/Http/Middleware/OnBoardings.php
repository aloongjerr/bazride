<?php

namespace App\Http\Middleware;

use App\Filament\Provider\Pages\Auth\ProviderInformationRegister;
use App\Models\User;
use Closure;
use Filament\Facades\Filament;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Illuminate\Auth\SessionGuard;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Http\Request;

class OnBoardings
{
    public SessionGuard $authGuard;
    public User|Authenticatable $user;
    public Panel $currentPanel;

    public function handle(Request $request, Closure $next)
    {
        $this->authGuard = Filament::auth();
        $this->user = $this->authGuard->user();
        $this->currentPanel = Filament::getCurrentPanel();

        if(!request()->is(['logout','email-verification/*'])){
            return $this->handleOnBoarding($request, $next);
        }
        return $next($request);
    }

    public function handleOnBoarding(Request $request, Closure $next): mixed
    {
        return $next($request);
    }

    public function redirectToAfter(): string
    {
        return Dashboard::getUrl(panel: $this->currentPanel->getId());
    }
}
