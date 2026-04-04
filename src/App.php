<?php

declare(strict_types=1);

namespace Blackcube\DemoSlim;

use Dotenv\Dotenv;

final class App
{
    private static ?self $instance = null;

    private function __construct() {}

    public static function env(): self
    {
        if (self::$instance === null) {
            Dotenv::createImmutable(dirname(__DIR__))->safeLoad();
            self::$instance = new self();
        }
        return self::$instance;
    }

    // --- App ---

    public function isDebug(): bool
    {
        return $this->getBool('APP_DEBUG');
    }

    // --- Database ---

    public function isDbEnabled(): bool
    {
        return $this->getDbUser() !== null
            && $this->getDbPassword() !== null
            && $this->getDbDatabase() !== null;
    }

    public function getDbDsn(): string
    {
        return sprintf('%s:host=%s;dbname=%s;port=%d',
            $this->getDbDriver(),
            $this->getDbHost(),
            $this->getDbDatabase(),
            $this->getDbPort()
        );
    }

    public function getDbDriver(): string
    {
        return $this->getString('DB_DRIVER', 'mysql');
    }

    public function getDbHost(): string
    {
        return $this->getString('DB_HOST', 'localhost');
    }

    public function getDbPort(): int
    {
        return $this->getInt('DB_PORT', 3306);
    }

    public function getDbDatabase(): ?string
    {
        return $this->getString('DB_DATABASE');
    }

    public function getDbUser(): ?string
    {
        return $this->getString('DB_USER');
    }

    public function getDbPassword(): ?string
    {
        return $this->getString('DB_PASSWORD');
    }

    // --- SSR ---

    public function getHandlersPath(): string
    {
        return $this->getString('HANDLERS_PATH', dirname(__DIR__) . '/src/Handlers');
    }

    // --- Primitives typees ---

    private function getString(string $key, ?string $default = null): ?string
    {
        return $_ENV[$key] ?? $default;
    }

    private function getBool(string $key, bool $default = false): bool
    {
        if (!isset($_ENV[$key])) {
            return $default;
        }
        return in_array(strtolower($_ENV[$key]), ['true', '1', 'yes'], true);
    }

    private function getInt(string $key, int $default = 0): int
    {
        if (!isset($_ENV[$key])) {
            return $default;
        }
        return (int)$_ENV[$key];
    }
}
