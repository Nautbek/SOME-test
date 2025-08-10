<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Infrastructure;

use Raketa\BackendTestTask\Domain\Cart;
use Redis;
use RedisException;

/**
 * Считаем, что фасад резолвится синглтоном силами фреймворка, поэтому не производим проверку, что соединение уже установлено.
 */
class ConnectorFacade implements ConnectorFacadeInterface
{
    public Connector $connector;
    private Redis $redis;

    public function __construct(
        private readonly string  $host,
        private readonly int     $port = 6379,
        private readonly ?string $password = null,
        private readonly ?int    $dbIndex = null,
    )
    {
        $this->redis = new Redis();
        $this->connect();
        $this->connector = new Connector($this->redis);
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
            throw new RedisException("Failed to select Redis database index {$this->dbIndex}");
        }

        if (true !== $this->redis->ping()) {
            throw new RedisException('Redis connection failed');
        }
    }

    public function close(): void
    {
        if ($this->redis->isConnected() && !$this->redis->close()) {
            error_log('Failed to close Redis connection.');
        }
    }

    public function ensureConnection(): void
    {
        if (!$this->redis->isConnected() || $this->redis->ping() !== true) {
            $this->connect();
        }
    }

    public function get(string $key)
    {
        $this->ensureConnection();
        return $this->connector->get($key);
    }

    public function set(string $key, Cart $value): void
    {
        $this->ensureConnection();
        $this->connector->set($key, $value);
    }

    public function has($key): bool
    {
        $this->ensureConnection();
        return $this->connector->has($key);
    }

    public function __destruct()
    {
        $this->close();
    }
}
