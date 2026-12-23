<?php

namespace App\Http\Controllers;

use App\Support\LlmsDocument;
use Illuminate\Http\Response;

class LlmsTxtController extends Controller
{
    public function __invoke(): Response
    {
        return $this->plain(LlmsDocument::summary());
    }

    public function full(): Response
    {
        return $this->plain(LlmsDocument::full());
    }

    private function plain(string $body): Response
    {
        return response($body, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
            'X-Robots-Tag' => 'noindex',
        ]);
    }
}
