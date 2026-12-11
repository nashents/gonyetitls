<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var string[]
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var string[]
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // Safety net for links to pages that no longer exist (missing
        // controller method, view, route name or Livewire component). On a
        // normal page load the user goes back where they came from with a
        // message, or gets a 404, instead of a crash. The error is still
        // logged (reporting runs before rendering). Saves, Livewire actions
        // and API calls are never touched, so a failed save is never hidden.
        $this->renderable(function (Throwable $e, $request) {
            try {
                if (!$request || !in_array($request->method(), ['GET', 'HEAD'], true)
                    || $request->expectsJson() || $request->ajax()
                    || $request->is('livewire/*') || $request->hasHeader('X-Livewire')
                    || !$this->isMissingPage($e)) {
                    return null;
                }

                $message = \App\Support\Localization::msg('This page is not available. It may have been moved or removed.');
                $previous = url()->previous();
                $root = rtrim(url('/'), '/');
                $sameSite = is_string($previous) && ($previous === $root || str_starts_with($previous, $root . '/'));

                if ($sameSite && $previous !== $request->fullUrl()) {
                    // Build the response directly: redirect() can return Livewire's
                    // redirector (not a response) once a component has rendered.
                    if ($request->hasSession()) {
                        $request->session()->flash('error', $message);
                    }

                    return new \Illuminate\Http\RedirectResponse($previous);
                }

                return $this->renderHttpException(new NotFoundHttpException($message, $e));
            } catch (Throwable $ignored) {
                return null; // fall back to normal error handling
            }
        });
    }

    /** True when the error only means "this page does not exist (any more)". */
    private function isMissingPage(Throwable $e): bool
    {
        for ($i = 0; $e && $i < 6; $i++, $e = $e->getPrevious()) {
            $msg = (string) $e->getMessage();

            if ($e instanceof \BadMethodCallException
                && preg_match('/^Method [\w\\\\]+Controller::\w+ does not exist\.?$/', $msg)) {
                return true;
            }
            if ($e instanceof \InvalidArgumentException
                && preg_match('/^View \[[^\]]+\] not found\.?$/', $msg)) {
                return true;
            }
            if ($e instanceof \Symfony\Component\Routing\Exception\RouteNotFoundException
                || ($e instanceof \InvalidArgumentException && preg_match('/^Route \[[^\]]+\] not defined\.?$/', $msg))) {
                return true;
            }
            if ($e instanceof \Livewire\Exceptions\ComponentNotFoundException) {
                return true;
            }
        }

        return false;
    }
}
