<?php

declare(strict_types = 1);

namespace Raketa\BackendTestTask\Infrastructure;

use Redis;
use RedisException;

class ConnectorFacade
{
    public Connector $connector;

    public function __construct(
        public string $host,
        public int $port = 6379,
        public ?string $password = null,
        public ?int $dbIndex = null,
    )
    {
    }

    protected function build(): void
    {
        $redis = new Redis();

        if (!$redis->isConnected() && !$redis->connect($this->host, $this->port)) {
            throw new RedisException('Could not connect to redis server');
        }

        if (!empty($this->password) && !$redis->auth($this->password)) {
            throw new RedisException('Redis authentication failed');
        }

        if (!empty($this->dbIndex) && !$redis->select($this->dbIndex)) {
            throw new RedisException("Failed to select Redis database index {$this->dbIndex}");
        }

        if (true !== $redis->ping()) {
            throw new RedisException('Redis connection failed');
        }

        $this->connector = new Connector($redis);
    }
}
