<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiJsonTransformer
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $response instanceof JsonResponse || ! $request->is('api/*')) {
            return $response;
        }

        $data = $response->getData(true);

        if (is_array($data)) {
            $data = $this->keysToCamelCase($data);
            $response->setData($data);
        }

        if ($request->isMethod('GET')) {
            $etag = '"'.hash('sha256', (string) $response->getContent()).'"';
            if ($request->headers->get('If-None-Match') === $etag) {
                return response()->noContent(304)->withHeaders([
                    'ETag' => $etag,
                    'Cache-Control' => 'private, max-age=0, must-revalidate',
                ]);
            }

            $response->headers->set('ETag', $etag);
            $response->headers->set('Cache-Control', 'private, max-age=0, must-revalidate');
        }

        return $response;
    }

    private function keysToCamelCase(mixed $data): mixed
    {
        if (! is_array($data)) {
            return $data;
        }

        $converted = [];

        foreach ($data as $key => $value) {
            if (! is_string($key)) {
                $converted[$key] = is_array($value) ? $this->keysToCamelCase($value) : $value;

                continue;
            }

            $camel = lcfirst(str_replace('_', '', ucwords($key, '_')));
            $converted[$camel] = is_array($value) ? $this->keysToCamelCase($value) : $value;
        }

        return $converted;
    }
}
