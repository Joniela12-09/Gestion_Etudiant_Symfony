<?php

namespace App\Repository;

use App\Entity\Student;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Student>
 */
class StudentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Student::class);
    }

    /**
     * Recherche des étudiants par nom, prénom, email ou classe.
     *
     * @return Student[]
     */
    public function search(?string $query): array
    {
        $qb = $this->createQueryBuilder('s')
            ->orderBy('s.lastName', 'ASC')
            ->addOrderBy('s.firstName', 'ASC');

        if ($query) {
            $qb->andWhere('s.firstName LIKE :q OR s.lastName LIKE :q OR s.email LIKE :q OR s.className LIKE :q')
                ->setParameter('q', '%'.$query.'%');
        }

        return $qb->getQuery()->getResult();
    }
}
