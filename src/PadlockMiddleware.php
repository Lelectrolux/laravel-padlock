<?php

declare(strict_types=1);

namespace Lelectrolux\Padlock;

use Closure;
use Illuminate\Container\Attributes\Config;
use Illuminate\Contracts\Hashing\Hasher;
use Illuminate\Contracts\View\Factory;
use Illuminate\Cookie\CookieJar;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Routing\ResponseFactory;
use SensitiveParameter;

readonly class PadlockMiddleware
{
    public function __construct(
        private CookieJar $cookieJar,
        private Hasher $hasher,
        private Redirector $redirector,
        private ResponseFactory $responseFactory,
        private Factory $viewFactory,
        #[Config('padlock.enabled')]
        private bool $enabled,
        #[SensitiveParameter]
        #[Config('padlock.password')]
        private string $password,
        #[SensitiveParameter]
        #[Config('padlock.whitelist')]
        private array $whitelist,
        #[Config('padlock.cookieName')]
        private string $cookieName,
        #[Config('padlock.cookieDomain')]
        private ?string $cookieDomain,
    ) {}

    public function handle(Request $request, Closure $next): mixed
    {
        if ($this->shouldSkip()) {
            return $next($request);
        }

        if ($this->isIPWhiteListed($request)
            || $this->checkBearerToken($request)
            || $this->checkCookie($request)
        ) {
            return $next($request);
        }

        if ($this->checkPassword($request)) {
            return $this->redirector
                ->intended()
                ->withCookie($this->cookieJar->forever($this->cookieName, $this->hasher->make($this->password), domain: $this->cookieDomain));
        }

        return $this->padlockResponse($request);
    }

    protected function shouldSkip(): bool
    {
        return ! $this->enabled;
    }

    protected function isIPWhiteListed(Request $request): bool
    {
        return in_array($request->ip(), $this->whitelist, true);
    }

    protected function checkBearerToken(Request $request): bool
    {
        return $this->checkHash($request->bearerToken());
    }

    protected function checkCookie(Request $request): bool
    {
        return $this->checkHash($request->cookie($this->cookieName));
    }

    protected function checkHash(?string $hash): bool
    {
        return $this->hasher->check($this->password, $hash ?? '');
    }

    protected function checkPassword(Request $request): bool
    {
        return $request->post('padlock') === $this->password;
    }

    protected function padlockResponse(Request $request): Response
    {
        $this->redirector->setIntendedUrl($request->url());

        $view = $this->viewFactory->make('padlock::padlock', ['cookie' => $request->cookie($this->cookieName)]);

        return $this->responseFactory->make($view, 401);
    }
}
