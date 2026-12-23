<?php

namespace App\Support;

class RobotsTxt
{
    public static function body(?string $origin = null): string
    {
        $origin = rtrim($origin ?: (string) config('app.url', 'https://naasdeveloperspk.com'), '/');
        if ($origin === '' || str_contains($origin, '127.0.0.1') || str_contains($origin, 'localhost')) {
            $origin = 'https://naasdeveloperspk.com';
        }

        $lines = [
            '# NAAS Developers (Pvt) Ltd',
            '# Crawl policy for '.$origin,
            '# Public marketing pages are open. Admin and private app paths stay closed.',
            '',
            'User-agent: *',
            'Allow: /',
            'Allow: /llms.txt',
            'Allow: /llms-full.txt',
            'Allow: /sitemap',
            'Allow: /sitemap.xml',
            'Disallow: /admin',
            'Disallow: /admin/',
            'Disallow: /up',
            'Disallow: /storage/',
            'Disallow: /vendor/',
            '',
            'User-agent: Googlebot',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin/',
            '',
            'User-agent: Googlebot-Image',
            'Allow: /',
            '',
            'User-agent: Bingbot',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin/',
            '',
            'User-agent: DuckDuckBot',
            'Allow: /',
            '',
            'User-agent: Applebot',
            'Allow: /',
            '',
            '# Answer engines and AI crawlers used for citation and discovery',
            'User-agent: GPTBot',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /admin/',
            '',
            'User-agent: ChatGPT-User',
            'Allow: /',
            '',
            'User-agent: OAI-SearchBot',
            'Allow: /',
            '',
            'User-agent: Google-Extended',
            'Allow: /',
            '',
            'User-agent: PerplexityBot',
            'Allow: /',
            '',
            'User-agent: ClaudeBot',
            'Allow: /',
            '',
            'User-agent: anthropic-ai',
            'Allow: /',
            '',
            'User-agent: Applebot-Extended',
            'Allow: /',
            '',
            'User-agent: Bytespider',
            'Disallow: /',
            '',
            'Sitemap: '.$origin.'/sitemap.xml',
            '',
            '# LLM / answer-engine orientation',
            '# '.$origin.'/llms.txt',
            '# '.$origin.'/llms-full.txt',
            '',
        ];

        return implode("\n", $lines);
    }
}
