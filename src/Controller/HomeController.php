<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\UserPreferences;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    public function __construct(
        private readonly UserPreferences $preferences,
    ) {
    }

    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(): Response
    {
        return $this->render('home/index.html.twig');
    }

    #[Route('/privacy', name: 'app_privacy', methods: ['GET'])]
    public function privacy(): Response
    {
        return $this->render('home/privacy.html.twig');
    }

    #[Route('/preferences/locale', name: 'app_set_locale', methods: ['POST'])]
    public function setLocale(Request $request): Response
    {
        $locale = $request->getPayload()->getString('locale', UserPreferences::DEFAULT_LOCALE);
        if (!\in_array($locale, UserPreferences::SUPPORTED_LOCALES, true)) {
            $locale = UserPreferences::DEFAULT_LOCALE;
        }

        return $this->createPreferenceResponse($request, UserPreferences::COOKIE_LOCALE, $locale);
    }

    #[Route('/preferences/theme', name: 'app_set_theme', methods: ['POST'])]
    public function setTheme(Request $request): Response
    {
        $theme = $request->getPayload()->getString('theme', UserPreferences::DEFAULT_THEME);
        if (!\in_array($theme, UserPreferences::SUPPORTED_THEMES, true)) {
            $theme = UserPreferences::DEFAULT_THEME;
        }

        return $this->createPreferenceResponse($request, UserPreferences::COOKIE_THEME, $theme, jsonKey: 'theme');
    }

    #[Route('/preferences/cookies', name: 'app_set_cookie_consent', methods: ['POST'])]
    public function setCookieConsent(Request $request): Response
    {
        $consent = $request->getPayload()->getString('consent');
        if (!\in_array($consent, UserPreferences::SUPPORTED_CONSENTS, true)) {
            return new JsonResponse(['error' => 'Invalid consent value.'], Response::HTTP_BAD_REQUEST);
        }

        return $this->createPreferenceResponse($request, UserPreferences::COOKIE_CONSENT, $consent, jsonKey: 'consent');
    }

    private function createPreferenceResponse(
        Request $request,
        string $cookieName,
        string $value,
        ?string $jsonKey = null,
    ): Response {
        $response = $jsonKey !== null && $request->getPreferredFormat() === 'json'
            ? new JsonResponse([$jsonKey => $value])
            : $this->createRedirectBack($request);

        $response->headers->setCookie($this->preferences->createCookie($cookieName, $value, $request));

        return $response;
    }

    private function createRedirectBack(Request $request): RedirectResponse
    {
        $referer = (string) $request->headers->get('referer', '');
        if ($referer !== '') {
            $parsed = \parse_url($referer);
            $sameHost = !isset($parsed['host']) || $parsed['host'] === $request->getHost();
            if ($sameHost && isset($parsed['path']) && \str_starts_with($parsed['path'], '/')) {
                $target = $parsed['path'].(isset($parsed['query']) ? '?'.$parsed['query'] : '');

                return $this->redirect($target);
            }
        }

        return $this->redirectToRoute('app_home');
    }
}
