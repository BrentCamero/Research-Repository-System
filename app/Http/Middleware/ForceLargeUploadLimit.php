<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceLargeUploadLimit
{
    public function handle(Request $request, Closure $next): Response
    {
        // Force large upload limits for ALL web requests
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', '300');
        ini_set('max_input_time', '300');
        ini_set('post_max_size', '100M');
        ini_set('upload_max_filesize', '100M');
        ini_set('max_input_vars', '10000');

        return $next($request);
    }
}