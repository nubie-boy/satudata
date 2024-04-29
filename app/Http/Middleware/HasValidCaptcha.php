<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class HasValidCaptcha
{
    public function handle(Request $request, Closure $next): Response
    {
        // Attempt to resolve the Turnstile code from the request. If it doesn't
        // exist then return an HTTP 400 response.
        $turnstileCode = $request->input('cf-turnstile-response');

        if (!$turnstileCode) {
            toastr()->error('Captcha belum tercentang !');
            return redirect()->back();
        } else {
            return $next($request);
        }
    }
}
