<?php

declare(strict_types=1);

namespace App\Service;

use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;

final class UserPreferences
{
    public const string COOKIE_LOCALE = 'wx_locale';
    public const string COOKIE_THEME = 'wx_theme';
    public const string COOKIE_CONSENT = 'wx_cookie_consent';

    public const string DEFAULT_LOCALE = 'pl';
    public const string DEFAULT_THEME = 'system';

    public const array SUPPORTED_LOCALES = ['pl', 'en'];
    public const array SUPPORTED_THEMES = ['light', 'dark', 'system'];
    public const array SUPPORTED_CONSENTS = ['accepted', 'rejected'];

    public function resolveLocale(Request $request): string
    {
        return $this->readCookie($request, self::COOKIE_LOCALE, self::SUPPORTED_LOCALES, self::DEFAULT_LOCALE)
            ?? self::DEFAULT_LOCALE;
    }

    public function resolveTheme(Request $request): string
    {
        return $this->readCookie($request, self::COOKIE_THEME, self::SUPPORTED_THEMES, self::DEFAULT_THEME)
            ?? self::DEFAULT_THEME;
    }

    public function resolveConsent(Request $request): ?string
    {
        return $this->readCookie($request, self::COOKIE_CONSENT, self::SUPPORTED_CONSENTS, null);
    }

    public function createCookie(string $name, string $value, Request $request): Cookie
    {
        return Cookie::create($name)
            ->withValue($value)
            ->withExpires('+1 year')
            ->withPath('/')
            ->withSecure($request->isSecure())
            ->withHttpOnly(false)
            ->withSameSite(Cookie::SAMESITE_LAX);
    }

    private function readCookie(Request $request, string $name, array $allowed, ?string $default): ?string
    {
        $value = $request->cookies->getString($name);

        return in_array($value, $allowed, true) ? $value : $default;
    }
}
