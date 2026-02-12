<?php

namespace App\Http\Middleware\Provider;

use App\Filament\Provider\Pages\Auth\ProviderInformationRegister;
use App\Models\User;
use Closure;
use Filament\Facades\Filament;
use Illuminate\Http\Request;

class VerifyProviderInformation
{
    public function handle(Request $request, Closure $next)
    {
        $guard = Filament::auth();


        /** @var User $user */
        $user = $guard->user();

        if ($user->isProvider() && !$user->provider){
            if($request->fullUrl() !== $this->redirectTo($request)){
                return redirect($this->redirectTo($request));
            }
        }
        return $next($request);
    }

    protected function redirectTo($request): string
    {
        $panel = Filament::getCurrentPanel();
        return ProviderInformationRegister::getUrl(panel: $panel->getId());
    }
}
