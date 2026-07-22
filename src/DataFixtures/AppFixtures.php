<?php

namespace App\DataFixtures;

use App\Entity\Student;
use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // Compte administrateur par défaut
        $admin = new User();
        $admin->setEmail('admin@ecole.mg');
        $admin->setFullName('Administrateur');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        // Quelques étudiants de démonstration
        $demoStudents = [
            ['Rina', 'Andriamalala', 'rina.andriamalala@ecole.mg', 'Terminale S'],
            ['Tiana', 'Rakotomalala', 'tiana.rakotomalala@ecole.mg', 'Première L'],
            ['Fitia', 'Razafindrakoto', 'fitia.razafindrakoto@ecole.mg', 'Seconde A'],
        ];

        foreach ($demoStudents as [$firstName, $lastName, $email, $className]) {
            $student = new Student();
            $student->setFirstName($firstName);
            $student->setLastName($lastName);
            $student->setEmail($email);
            $student->setClassName($className);
            $manager->persist($student);
        }

        $manager->flush();
    }
}
