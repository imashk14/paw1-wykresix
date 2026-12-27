<?php

declare(strict_types=1);

namespace App\EventListener;

use App\Service\UserPreferences;
use Symfony\Component\EventDispatcher\Attribute\AsEventListener;
use Symfony\Component\HttpKernel\Event\RequestEvent;
use Symfony\Component\HttpKernel\KernelEvents;

#[AsEventListener(event: KernelEvents::REQUEST, priority: 17)]
final readonly class PreferenceLocaleListener
{
    public function __construct(
        private UserPreferences $preferences,
    ) {
    }

    public function __invoke(RequestEvent $event): void
    {
        if (!$event->isMainRequest()) {
            return;
        }

        $request = $event->getRequest();
        $request->setLocale($this->preferences->resolveLocale($request));
    }
}
