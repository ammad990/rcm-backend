<?php

namespace App\Http\Middleware;

use Closure;

class Cors
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $hostExceptions = [
            config('websockets.apps')[0]['host']
        ];
        $pathExceptions = [
            config('websockets.path'),
            config('telescope.path')
        ];
        if(!config('app.debug') &&
            (config('app.client_url') != $request->headers->get('origin')) &&
            (!$this->inExceptions($request->getHost(), $hostExceptions) &&
            (!$this->inExceptions($request->path(), $pathExceptions)))
        ){
            abort(401, __('validation.do_not_have_permissions'));
        }

        return $next($request);
    }

    private function inExceptions($url, $exceptions)
    {
        foreach ($exceptions as $exception)
        {
            $exceptionLength = strlen($exception);
            $urlStarts = substr($url, 0, $exceptionLength);
            if ($urlStarts === $exception) {
                return true;
            }
        }
        return false;
    }
}
