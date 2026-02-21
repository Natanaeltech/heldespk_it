<?php

namespace App\Repository;

use App\Entity\Ticket;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Ticket>
 */
class TicketRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Ticket::class);
    }

    public function save(Ticket $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function remove(Ticket $entity, bool $flush = false): void
    {
        $this->getEntityManager()->remove($entity);

        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    /**
     * @return Ticket[]
     */
    public function findAll(): array
    {
        return $this->createQueryBuilder('ticket')
            ->innerJoin('ticket.author', 'author')
            ->addSelect('author')
            ->leftJoin('ticket.assignedTo', 'assignedTo')
            ->addSelect('assignedTo')
            ->leftJoin('ticket.assignedBy', 'assignedBy')
            ->addSelect('assignedBy')
            ->orderBy('ticket.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    /**
     * @return Ticket[]
     */
    public function findByStatus(string $status): array
    {
        return $this->findBy(['status' => $status], ['createdAt' => 'DESC']);
    }

    /**
     * @return Ticket[]
     */
    public function findAssignedToUser(User $user, ?string $status = null): array
    {
        $qb = $this->createQueryBuilder('ticket')
            ->innerJoin('ticket.author', 'author')
            ->addSelect('author')
            ->where('ticket.assignedTo = :user')
            ->setParameter('user', $user)
            ->orderBy('ticket.createdAt', 'DESC');

        if ($status !== null) {
            $qb
                ->andWhere('ticket.status = :status')
                ->setParameter('status', $status);
        }

        return $qb->getQuery()->getResult();
    }
}
