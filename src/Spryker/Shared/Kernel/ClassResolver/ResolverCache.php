<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Shared\Kernel\ClassResolver;

use Spryker\Shared\Kernel\ClassResolver\Cache\StorageInterface;

/**
 * @deprecated Use {@link \Spryker\Shared\Kernel\KernelConstants::RESOLVABLE_CLASS_NAMES_CACHE_ENABLED} instead.
 */
class ResolverCache implements ResolverCacheInterface
{
    /**
     * @var array<string, bool>|null
     */
    protected static $unresolvableCollection;

    /**
     * @var bool
     */
    protected static $modified = false;

    /**
     * @var \Spryker\Shared\Kernel\ClassResolver\Cache\StorageInterface
     */
    protected $storage;

    public function __construct(StorageInterface $storage)
    {
        $this->storage = $storage;
    }

    /**
     * @return array<string, bool>
     */
    protected function getUnresolvableCollection()
    {
        if (static::$unresolvableCollection === null) {
            static::$unresolvableCollection = $this->getData();
        }

        return static::$unresolvableCollection;
    }

    /**
     * @param string $className
     *
     * @return bool
     */
    public function classExists($className)
    {
        if (array_key_exists($className, $this->getUnresolvableCollection())) {
            return false;
        }

        $exists = class_exists($className);

        if (!$exists) {
            $this->markAsUnresolvable($className);
        }

        return $exists;
    }

    /**
     * @param string $className
     *
     * @return void
     */
    protected function markAsUnresolvable($className)
    {
        $this->getUnresolvableCollection();
        static::$unresolvableCollection[$className] = true;

        $this->markAsModified();
    }

    /**
     * @return void
     */
    public function persist()
    {
        if (!$this->isModified()) {
            return;
        }

        $this->storage->persist(
            $this->getUnresolvableCollection(),
        );
    }

    /**
     * @return array
     */
    public function getData()
    {
        return $this->storage->getData();
    }

    /**
     * @return bool
     */
    protected function isModified()
    {
        return static::$modified;
    }

    /**
     * @return void
     */
    protected function markAsModified()
    {
        static::$modified = true;
    }
}
