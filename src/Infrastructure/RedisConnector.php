<?php

declare(strict_types=1);

namespace Raketa\BackendTestTask\Infrastructure;

use Raketa\BackendTestTask\Domain\Cart;
use Redis;
use RedisException;

class RedisConnector
{
    private const CART_TTL = 86400; // 24 * 60 * 60

    public function __construct(
        private readonly string  $host,
        private readonly int     $port = 6379,
        private readonly ?string $password = null,
        private readonly ?int    $dbIndex = null,
        private readonly Redis   $redis,
    )
    {
    }

    /**
     * Устанавливает соединение с Redis
     *
     * @throws RedisException
     */
    private function connect(): void
    {
        if (!$this->redis->isConnected() && !$this->redis->connect($this->host, $this->port)) {
            throw new RedisException('Could not connect to redis server');
        }

        if (!empty($this->password) && !$this->redis->auth($this->password)) {
            throw new RedisException('Redis authentication failed');
        }

        if (!empty($this->dbIndex) && !$this->redis->select($this->dbIndex)) {
            throw new RedisException("Failed to select Redis database index $this->dbIndex");
        }

        if (true !== $this->redis->ping()) {
            throw new RedisException('Redis connection failed');
        }
    }

    public function ensureConnection(): void
    {
        if (!$this->redis->isConnected() || $this->redis->ping() !== true) {
            $this->connect();
        }
    }

    /**
     * @throws ConnectorException
     */
    public function get(string $key): mixed
    {
        try {
            return unserialize($this->redis->get($key));
        } catch (RedisException $e) {
            throw new ConnectorException('Connector error', $e->getCode(), $e);
        }
    }

    /**
     * @throws ConnectorException
     */
    public function setCart(string $key, Cart $value): void
    {
        try {
            if (!$this->redis->setex($key, self::CART_TTL, serialize($value))) {
                throw new ConnectorException('Connection error', 0, null);
            }
        } catch (RedisException $e) {
            throw new ConnectorException('Connector error', $e->getCode(), $e);
        }
    }

    public function has(string $key): bool
    {
        return (bool)$this->redis->exists($key);
    }

    public function __destruct()
    {
        $this->close();
    }

    public function close(): void
    {
        if ($this->redis->isConnected() && !$this->redis->close()) {
            error_log('Failed to close Redis connection.');
        }
    }
}
