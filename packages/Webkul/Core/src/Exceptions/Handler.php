<?php

namespace Webkul\Core\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as BaseHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends BaseHandler
{
    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        if (config('app.debug')) {
            return;
        }

        $this->handleAuthenticationException();

        $this->handleHttpException();

        $this->handleValidationException();

        $this->handleServerException();
    }

    /**
     * Handle the authentication exception.
     */
    protected function handleAuthenticationException(): void
    {
        $this->renderable(function (AuthenticationException $exception, Request $request) {
            $namespace = $request->is(config('app.admin_url').'/*') ? 'admin' : 'shop';

            if ($request->wantsJson()) {
                return response()->json(['error' => trans("{$namespace}::app.errors.401.description")], 401);
            }

            if ($namespace !== 'admin') {
                return redirect()->guest(route('shop.customer.session.index'));
            }

            return redirect()->guest(route('admin.session.create'));
        });
    }

    /**
     * Handle the http exceptions.
     */
    protected function handleHttpException(): void
    {
        $this->renderable(function (HttpException $exception, Request $request) {
            $namespace = $request->is(config('app.admin_url').'/*') ? 'admin' : 'shop';

            $rawStatus = $exception->getStatusCode();

            $errorCode = in_array($rawStatus, [401, 403, 404, 503])
                ? $rawStatus
                : 500;

            if ($request->wantsJson()) {
                $jsonStatus = in_array($rawStatus, [401, 403, 404, 405, 419, 422, 429, 503])
                    ? $rawStatus
                    : 500;
                $titleKey = "{$namespace}::app.errors.{$jsonStatus}.title";
                $descKey = "{$namespace}::app.errors.{$jsonStatus}.description";
                $statusText = Response::$statusTexts[$jsonStatus] ?? 'Error';

                return response()->json([
                    'error' => Lang::has($titleKey) ? trans($titleKey) : "{$jsonStatus} {$statusText}",
                    'description' => Lang::has($descKey) ? trans($descKey) : ($exception->getMessage() ?: $statusText),
                ], $jsonStatus);
            }

            if ($rawStatus === 419) {
                session()->flash('warning', 'Your session expired. Please try again.');

                $fallback = $namespace === 'admin'
                    ? route('admin.session.create')
                    : route('shop.home.index');

                return redirect()
                    ->back(302, [], $fallback)
                    ->withInput($request->except(['password', 'password_confirmation', '_token']));
            }

            $viewPath = "{$namespace}::errors.{$errorCode}";

            if (! view()->exists($viewPath)) {
                $viewPath = "{$namespace}::errors.index";
            }

            return response()->view($viewPath, compact('errorCode'), $errorCode);
        });
    }

    /**
     * Handle validation exceptions.
     */
    protected function handleValidationException(): void
    {
        $this->renderable(function (ValidationException $exception, Request $request) {
            return parent::convertValidationExceptionToResponse($exception, $request);
        });
    }

    /**
     * Handle the server exceptions.
     */
    protected function handleServerException(): void
    {
        $this->renderable(function (Throwable $throwable, Request $request) {
            $namespace = $request->is(config('app.admin_url').'/*') ? 'admin' : 'shop';

            $errorCode = 500;

            if ($request->wantsJson()) {
                return response()->json([
                    'error' => trans("{$namespace}::app.errors.{$errorCode}.title"),
                    'description' => trans("{$namespace}::app.errors.{$errorCode}.description"),
                ], $errorCode);
            }

            if ($rawStatus === 419) {
                session()->flash('warning', 'Your session expired. Please try again.');

                $fallback = $namespace === 'admin'
                    ? route('admin.session.create')
                    : route('shop.home.index');

                return redirect()
                    ->back(302, [], $fallback)
                    ->withInput($request->except(['password', 'password_confirmation', '_token']));
            }

            $viewPath = "{$namespace}::errors.{$errorCode}";

            if (! view()->exists($viewPath)) {
                $viewPath = "{$namespace}::errors.index";
            }

            return response()->view($viewPath, compact('errorCode'), $errorCode);
        });
    }
}
