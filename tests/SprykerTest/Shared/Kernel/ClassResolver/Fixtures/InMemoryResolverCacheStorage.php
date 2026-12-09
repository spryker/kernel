<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Shared\Kernel\ClassResolver\Fixtures;

use Spryker\Shared\Kernel\ClassResolver\Cache\StorageInterface;

class InMemoryResolverCacheStorage implements StorageInterface
{
    /**
     * @var array<string, bool>|null
     */
    public ?array $persistedData = null;

    /**
     * @param array<string, bool> $data
     */
    public function __construct(protected array $data)
    {
    }

    /**
     * @param array<string, bool> $data
     *
     * @return void
     */
    public function persist(array $data)
    {
        $this->persistedData = $data;
    }

    /**
     * @return array<string, bool>
     */
    public function getData()
    {
        return $this->data;
    }
}
