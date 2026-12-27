<?php

declare(strict_types=1);

namespace App\Twig;

use App\Service\UserPreferences;
use Symfony\Component\HttpFoundation\RequestStack;
use Twig\Attribute\AsTwigFunction;

final readonly class PreferencesExtension
{
    public function __construct(
        private RequestStack    $requestStack,
        private UserPreferences $preferences,
    ) {
    }

    #[AsTwigFunction('current_theme')]
    public function currentTheme(): string
    {
        $request = $this->requestStack->getCurrentRequest();

        return $request !== null ? $this->preferences->resolveTheme($request) : UserPreferences::DEFAULT_THEME;
    }

    #[AsTwigFunction('cookie_consent')]
    public function cookieConsent(): ?string
    {
        $request = $this->requestStack->getCurrentRequest();

        return $request !== null ? $this->preferences->resolveConsent($request) : null;
    }
}
