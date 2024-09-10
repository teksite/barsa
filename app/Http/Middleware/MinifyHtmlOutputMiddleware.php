<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MinifyHtmlOutputMiddleware
{

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($response instanceof \Illuminate\Http\Response
            && $response->headers->get('Content-Type') == 'text/html; charset=UTF-8'
            && !request()->routeIs('admin.*')
            && !request()->routeIs('fm.*')
        ) {
            $output = $response->getContent();

            $minifiedOutput = $this->minifyHtml($output);

            $response->setContent($minifiedOutput);
        }

        return $response;
    }

    protected function minifyHtml($html): array|string|null
    {
        $html = preg_replace_callback(
            '/(?>\s*)(?=<script|<pre)(.*?)<\/script>|<\/pre>|[^\S ]+/is',
            function ($matches) {
                if (count($matches) === 1) {
                    return ' ';
                }
                return $matches[0];
            },
            $html
        );

        return preg_replace(
            [
                '/\>[^\S ]+/s',    // Remove whitespaces after tags, except space
                '/[^\S ]+\</s',    // Remove whitespaces before tags, except space
                '/(\s)+/s'         // Shorten multiple whitespace sequences
            ],
            [
                '>',
                '<',
                '\\1'
            ],
            $html
        );
    }
}
