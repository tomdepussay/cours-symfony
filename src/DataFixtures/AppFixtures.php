<?php

declare(strict_types=1);

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Nelmio\Alice\Loader\NativeLoader;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $loader = new NativeLoader();

        $objectSet = $loader->loadFiles([
            __DIR__ . '/../../fixtures/cancellation_policies.yaml',
            __DIR__ . '/../../fixtures/users.yaml',
            __DIR__ . '/../../fixtures/properties.yaml',
        ]);

        foreach ($objectSet->getObjects() as $object) {
            $manager->persist($object);
        }

        $manager->flush();
    }
}
