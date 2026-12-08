<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class TraceCustomerReviewSubmission
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->isMethod('POST') || ! preg_match('~\Areview/[A-Za-z0-9_-]{43}\z~', $request->path())) {
            return $next($request);
        }

        $id = (string) Str::uuid();
        $request->attributes->set('review_submission_id', $id);
        $context = ['submission_id' => $id];
        Log::info('Customer review POST received.', $context + ['expects_json' => $request->expectsJson()]);

        $response = $next($request);
        $status = $response->getStatusCode();
        Log::log($status >= 400 ? 'warning' : 'info', 'Customer review POST completed.', $context + ['status' => $status]);
        $response->headers->set('X-Review-Submission-Id', $id);
        $response->headers->set('Cache-Control', 'no-store, private');
        $response->headers->set('Referrer-Policy', 'no-referrer');

        return $response;
    }
}
