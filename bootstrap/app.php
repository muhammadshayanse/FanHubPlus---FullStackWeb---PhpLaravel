<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustHosts(
            at: static function (): array {
                $trustedHost = parse_url((string) config('app.url'), PHP_URL_HOST);

                return $trustedHost ? ['^'.preg_quote($trustedHost, '/').'$'] : [];
            },
            subdomains: false,
        );
        $middleware->trustProxies(
            at: '*',
            headers: \Illuminate\Http\Request::HEADER_X_FORWARDED_FOR
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_HOST
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_PORT
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_PROTO
                | \Illuminate\Http\Request::HEADER_X_FORWARDED_PREFIX,
        );

        $middleware->alias([
            'admin'      => \App\Http\Middleware\EnsureIsAdmin::class,
            'notbanned'  => \App\Http\Middleware\EnsureNotBanned::class,
            'organizer'  => \App\Http\Middleware\IsOrganizer::class,
            'role'       => \App\Http\Middleware\EnsureRole::class,
        ]);
        $middleware->appendToGroup('web', \App\Http\Middleware\EnsureNotBanned::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\TrackPageView::class);
        $middleware->appendToGroup('web', \App\Http\Middleware\SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Keep comment throttling protective, but return visitors to the thread
        // with a clear message instead of leaving the browser on a POST URL.
        $exceptions->render(function (\Illuminate\Http\Exceptions\ThrottleRequestsException $exception, \Illuminate\Http\Request $request) {
            if (! $request->routeIs('comments.store', 'comments.replies.store', 'comments.update', 'comments.destroy')) {
                return null;
            }

            $comment = $request->route('comment');
            $content = $request->route('content');
            $contentId = $content instanceof \App\Models\Content
                ? $content->getKey()
                : ($comment instanceof \App\Models\ContentComment
                    ? $comment->content_id
                    : (is_numeric($content) ? (int) $content : null));

            if (! $contentId && is_numeric($comment)) {
                $contentId = \App\Models\ContentComment::query()->whereKey($comment)->value('content_id');
            }

            if (! $contentId) {
                return null;
            }

            $commentId = $comment instanceof \App\Models\ContentComment
                ? $comment->getKey()
                : (is_numeric($comment) ? (int) $comment : null);
            $target = route('contents.show', $contentId).($commentId ? '#comments-'.$commentId : '#comments');

            return redirect()->to($target)->with('comment_rate_limited', 'Please wait a moment before trying that comment action again.');
        });

        // A stale page can submit an old CSRF token. Still complete logout
        // safely instead of leaving the browser on Laravel's 419 page.
        $exceptions->render(function (\Throwable $exception, \Illuminate\Http\Request $request) {
            $isCsrfExpiry = $exception instanceof \Illuminate\Session\TokenMismatchException
                || ($exception instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface
                    && $exception->getStatusCode() === 419);

            if (! $isCsrfExpiry || ! $request->isMethod('post') || ! $request->is('logout')) {
                return null;
            }

            \Illuminate\Support\Facades\Auth::guard('web')->logout();

            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return redirect()->to(route('home', absolute: false))
                ->with('status', 'Your session expired. You have been signed out.');
        });
    })->create();
