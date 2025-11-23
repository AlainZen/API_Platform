<?php

namespace App\DataFixtures;

use App\Entity\Media;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private readonly UserPasswordHasherInterface $passwordHasher
    ) {
    }

    public function load(ObjectManager $manager): void
    {
        // ADMIN
        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setFirstName('Admin');
        $admin->setLastName('Root');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword(
            $this->passwordHasher->hashPassword($admin, 'adminpass')
        );
        $manager->persist($admin);

        // USER normal (étudiant par ex)
        $user = new User();
        $user->setEmail('user@example.com');
        $user->setFirstName('John');
        $user->setLastName('Doe');
        $user->setRoles(['ROLE_USER']);
        $user->setPassword(
            $this->passwordHasher->hashPassword($user, 'userpass')
        );
        $manager->persist($user);

        // Quelques médias (pour illustrer des ressources / images)
        $media1 = (new Media())
            ->setUrl('/uploads/media/backend.png')
            ->setAlt('Back-end');
        $manager->persist($media1);

        $media2 = (new Media())
            ->setUrl('/uploads/media/frontend.png')
            ->setAlt('Front-end');
        $manager->persist($media2);

        $media3 = (new Media())
            ->setUrl('/uploads/media/devops.png')
            ->setAlt('DevOps');
        $manager->persist($media3);

        $manager->flush();
    }
}
