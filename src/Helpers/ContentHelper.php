<?php

declare(strict_types=1);

/**
 * ContentHelper.php
 *
 * PHP Version 8.2
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

namespace Blackcube\DemoSlim\Helpers;

use Blackcube\Dcore\Entities\Content;
use Blackcube\Dcore\Entities\Menu;
use Blackcube\Dcore\Entities\Tag;
use Blackcube\Dcore\Helpers\Element;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

final class ContentHelper
{
    private const LOCALE_COOKIE = 'bl_locale';
    private const DEFAULT_LOCALE = 'en';

    public static function getLocale(ServerRequestInterface $request): string
    {
        $cookies = $request->getCookieParams();
        if (isset($cookies[self::LOCALE_COOKIE]) && $cookies[self::LOCALE_COOKIE] !== '') {
            return $cookies[self::LOCALE_COOKIE];
        }
        $accept = $request->getHeaderLine('Accept-Language');
        return str_starts_with($accept, 'fr') ? 'fr' : self::DEFAULT_LOCALE;
    }

    public static function applyLocaleCookie(ResponseInterface $response, string $locale): ResponseInterface
    {
        $cookie = self::LOCALE_COOKIE.'='.$locale
            .'; Path=/; HttpOnly; SameSite=Lax; Max-Age='.(86400 * 365);
        return $response->withAddedHeader('Set-Cookie', $cookie);
    }

    public static function resolveUrl(Content|Tag|null $node): ?string
    {
        if ($node === null || $node->getSlugId() === null) {
            return null;
        }
        $slug = $node->getSlugQuery()->one();
        if ($slug === null) {
            return null;
        }
        $link = $slug->getLink();
        return $link->isTemplated()
            ? '/'.ltrim($slug->getPath(), '/')
            : $link->getHref();
    }

    public static function resolveRoute(string $route): ?string
    {
        if ($route === '') {
            return null;
        }
        $element = Element::createFromRoute($route);
        if ($element !== null) {
            $model = $element->getModel();
            if ($model !== null) {
                return self::resolveUrl($model);
            }
            return null;
        }
        return $route;
    }

    public static function getHomeUrl(string $locale): string
    {
        $root = Content::query()
            ->andWhere(['id' => 1])
            ->one();

        if ($root === null) {
            return '/';
        }

        $langRoot = $root->relativeQuery()
            ->children()
            ->andWhere(['languageId' => $locale])
            ->one();

        return self::resolveUrl($langRoot) ?? '/';
    }

    /**
     * @return array{name: string, url: string}[]
     */
    public static function getNavItems(string $locale): array
    {
        $root = Menu::query()
            ->roots()
            ->andWhere(['name' => 'Header', 'languageId' => $locale])
            ->one();

        if ($root === null) {
            return [];
        }

        $items = [];
        foreach ($root->relativeQuery()->children()->each() as $item) {
            $route = $item->getRoute();
            if ($route === null || $route === '') {
                continue;
            }

            $url = self::resolveRoute($route);
            if ($url === null) {
                continue;
            }

            $items[] = [
                'name' => $item->getName(),
                'url' => $url,
            ];
        }

        return $items;
    }

    /**
     * @return array{name: string, items: array{name: string, url: string}[]}[]
     */
    public static function getFooterGroups(string $locale): array
    {
        $root = Menu::query()
            ->roots()
            ->andWhere(['name' => 'Footer', 'languageId' => $locale])
            ->one();

        if ($root === null) {
            return [];
        }

        $rootLevel = $root->getLevel();
        $groups = [];
        $currentGroup = null;

        foreach ($root->relativeQuery()
            ->children()
            ->includeDescendants()
            ->andWhere(['<=', 'level', $rootLevel + 2])
            ->each() as $node) {
            if ($node->getLevel() === $rootLevel + 1) {
                if ($currentGroup !== null) {
                    $groups[] = $currentGroup;
                }
                $currentGroup = [
                    'name' => $node->getName(),
                    'items' => [],
                ];
            } elseif ($node->getLevel() === $rootLevel + 2 && $currentGroup !== null) {
                $route = $node->getRoute();
                if ($route === null || $route === '') {
                    continue;
                }
                $url = self::resolveRoute($route);
                if ($url === null) {
                    continue;
                }
                $currentGroup['items'][] = [
                    'name' => $node->getName(),
                    'url' => $url,
                ];
            }
        }
        if ($currentGroup !== null) {
            $groups[] = $currentGroup;
        }

        return $groups;
    }

    /**
     * @return array{name: string, url: string|null, items: array{name: string, url: string}[]}[]
     */
    public static function getSidebarGroups(string $locale): array
    {
        $root = Content::query()
            ->andWhere(['id' => 1])
            ->one();

        if ($root === null) {
            return [];
        }

        $langRoot = $root->relativeQuery()
            ->children()
            ->andWhere(['languageId' => $locale])
            ->one();

        if ($langRoot === null) {
            return [];
        }

        $langRootLevel = $langRoot->getLevel();
        $groups = [];
        $currentGroup = null;

        foreach ($langRoot->relativeQuery()
            ->children()
            ->includeDescendants()
            ->andWhere(['<=', 'level', $langRootLevel + 2])
            ->each() as $node) {
            if ($node->getLevel() === $langRootLevel + 1) {
                if ($currentGroup !== null) {
                    $groups[] = $currentGroup;
                }
                $currentGroup = [
                    'name' => $node->getName(),
                    'url' => self::resolveUrl($node),
                    'items' => [],
                ];
            } elseif ($node->getLevel() === $langRootLevel + 2 && $currentGroup !== null) {
                $url = self::resolveUrl($node);
                if ($url === null) {
                    continue;
                }
                $currentGroup['items'][] = [
                    'name' => $node->getName(),
                    'url' => $url,
                ];
            }
        }
        if ($currentGroup !== null) {
            $groups[] = $currentGroup;
        }

        return $groups;
    }

    /**
     * @return array{locale: string, url: string}[]
     */
    public static function getTranslations(Content|Tag $element): array
    {
        $translations = [];
        foreach ($element->getTranslationsQuery()->each() as $translation) {
            $url = self::resolveUrl($translation);
            if ($url === null) {
                continue;
            }
            $translations[] = [
                'locale' => $translation->getLanguageId(),
                'url' => $url,
            ];
        }
        return $translations;
    }

    /**
     * @return array{prev: array{name: string, url: string}|null, next: array{name: string, url: string}|null}
     */
    public static function getPrevNext(Content|Tag $element): array
    {
        $result = ['prev' => null, 'next' => null];

        if ($element->getLevel() < 3) {
            return $result;
        }

        $prev = $element->relativeQuery()->siblings()->previous()->one();
        $next = $element->relativeQuery()->siblings()->next()->one();

        $prevUrl = self::resolveUrl($prev);
        $nextUrl = self::resolveUrl($next);

        if ($prevUrl !== null) {
            $result['prev'] = ['name' => $prev->getName(), 'url' => $prevUrl];
        }
        if ($nextUrl !== null) {
            $result['next'] = ['name' => $next->getName(), 'url' => $nextUrl];
        }

        return $result;
    }
}
