<?php

declare(strict_types=1);

/**
 * BlackcubeExtension.php
 *
 * PHP Version 8.2
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\DemoSlim\Twig;

use Blackcube\DemoSlim\Helpers\ContentHelper;
use Blackcube\FileProvider\CacheFile;
use Blackcube\Ssr\Helpers\Quill;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

final class BlackcubeExtension extends AbstractExtension
{
    public function getFunctions(): array
    {
        return [
            new TwigFunction('cache_file_scale', function (?string $path, int $width): string {
                if ($path === null || $path === '') {
                    return '';
                }
                return (string) CacheFile::from($path)->scale($width);
            }),
            new TwigFunction('cache_file_svg', function (?string $path, array $attrs = []): string {
                if ($path === null || $path === '') {
                    return '';
                }
                return CacheFile::from($path)->svg($attrs);
            }, ['is_safe' => ['html']]),
            new TwigFunction('resolve_route', function (?string $route): ?string {
                if ($route === null || $route === '') {
                    return null;
                }
                return ContentHelper::resolveRoute($route);
            }),
        ];
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('quill_clean', function (?string $html): string {
                return Quill::cleanHtml($html) ?? '';
            }, ['is_safe' => ['html']]),
        ];
    }
}
