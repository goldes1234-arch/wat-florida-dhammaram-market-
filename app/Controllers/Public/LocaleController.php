<?php

namespace App\Controllers\Public;

use App\Core\Request;
use App\Core\Session;

class LocaleController
{
    public function switch(Request $request, string $locale): void
    {
        Session::put('locale', in_array($locale, ['th', 'en'], true) ? $locale : 'th');

        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $home = full_url('');
        $refererParts = $referer !== '' ? parse_url($referer) : false;
        $homeParts = parse_url($home);
        $sameOrigin = is_array($refererParts) && is_array($homeParts)
            && ($refererParts['scheme'] ?? '') === ($homeParts['scheme'] ?? '')
            && ($refererParts['host'] ?? '') === ($homeParts['host'] ?? '')
            && (int) ($refererParts['port'] ?? 0) === (int) ($homeParts['port'] ?? 0);
        $basePath = rtrim(Request::basePath(), '/');
        if ($sameOrigin && str_starts_with($refererParts['path'] ?? '', $basePath . '/')) {
            header('Location: ' . $referer);
            exit;
        }

        redirect('');
    }
}
