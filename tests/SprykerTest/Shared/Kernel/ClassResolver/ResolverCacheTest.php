<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Shared\Kernel\ClassResolver;

use Codeception\Test\Unit;
use Spryker\Shared\Kernel\ClassResolver\Cache\StorageInterface;
use Spryker\Shared\Kernel\ClassResolver\ResolverCache;
use SprykerTest\Shared\Kernel\ClassResolver\Fixtures\InMemoryResolverCacheStorage;
use SprykerTest\Shared\Kernel\KernelSharedTester;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Shared
 * @group Kernel
 * @group ClassResolver
 * @group ResolverCacheTest
 * Add your own group annotations below this line
 */
class ResolverCacheTest extends Unit
{
    protected const string MISSING_CLASS_NAME = 'SprykerTest\Shared\Kernel\ClassResolver\Fixtures\MissingClass';

    protected KernelSharedTester $tester;

    public function testClassExistsReturnsFalseForClassNameStoredAsUnresolvable(): void
    {
        // Arrange
        $resolverCache = $this->createResolverCache(new InMemoryResolverCacheStorage([ResolverCache::class => true]));

        // Act
        $classExists = $resolverCache->classExists(ResolverCache::class);

        // Assert
        $this->assertFalse($classExists);
    }

    public function testPersistWritesStoredAndNewlyUnresolvableClassNames(): void
    {
        // Arrange
        $storage = new InMemoryResolverCacheStorage(['Stored\UnresolvableClass' => true]);
        $resolverCache = $this->createResolverCache($storage);
        $resolverCache->classExists(static::MISSING_CLASS_NAME);

        // Act
        $resolverCache->persist();

        // Assert
        $this->assertSame(['Stored\UnresolvableClass' => true, static::MISSING_CLASS_NAME => true], $storage->persistedData);
    }

    public function testPersistDoesNotWriteWhenNoClassWasMarkedUnresolvable(): void
    {
        // Arrange
        $storage = new InMemoryResolverCacheStorage([]);
        $resolverCache = $this->createResolverCache($storage);
        $resolverCache->classExists(ResolverCache::class);

        // Act
        $resolverCache->persist();

        // Assert
        $this->assertNull($storage->persistedData);
    }

    /**
     * ResolverCache keeps its state in static properties for the whole process. The subclass redeclares them, so the
     * real cache stays untouched, and resets them, so every test starts empty.
     */
    protected function createResolverCache(StorageInterface $storage): ResolverCache
    {
        return new class ($storage) extends ResolverCache {
            /**
             * @var array<string, bool>|null
             */
            protected static $unresolvableCollection;

            /**
             * @var bool
             */
            protected static $modified = false;

            public function __construct(StorageInterface $storage)
            {
                static::$unresolvableCollection = null;
                static::$modified = false;

                parent::__construct($storage);
            }
        };
    }
}
