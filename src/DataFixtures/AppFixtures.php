<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Ticket;
use App\Entity\Comment;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        // Create admin user
        $admin = new User();
        $admin->setEmail("admin@example.com");
        $admin->setName("Admin User");
        $admin->setRoles(['ROLE_ADMIN']);
        $password = $this->passwordHasher->hashPassword($admin, 'password123');
        $admin->setPassword($password);
        $manager->persist($admin);

        // Create technician users
        $technicians = [];
        for ($i = 1; $i <= 2; $i++) {
            $tech = new User();
            $tech->setEmail("technician{$i}@example.com");
            $tech->setName("Technician {$i}");
            $tech->setRoles(['ROLE_TECHNICIAN']);
            $password = $this->passwordHasher->hashPassword($tech, 'password123');
            $tech->setPassword($password);
            $manager->persist($tech);
            $technicians[] = $tech;
        }

        // Create regular users (clients)
        $clients = [];
        for ($i = 1; $i <= 3; $i++) {
            $user = new User();
            $user->setEmail("user{$i}@example.com");
            $user->setName("Client User {$i}");
            $user->setRoles(['ROLE_USER']);
            $password = $this->passwordHasher->hashPassword($user, 'password123');
            $user->setPassword($password);
            $manager->persist($user);
            $clients[] = $user;
        }

        // Create test tickets with assignments
        $statuses = ['open', 'in_progress', 'closed'];
        $priorities = ['low', 'normal', 'high'];
        
        for ($i = 1; $i <= 8; $i++) {
            $ticket = new Ticket();
            $ticket->setTitle("Issue #{$i} - System Problem");
            $ticket->setDescription("This is a detailed description of issue number {$i}. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut wisi enim ad minim veniam, quis nostrud exercitation.");
            $ticket->setStatus($statuses[array_rand($statuses)]);
            $ticket->setPriority($priorities[array_rand($priorities)]);
            $ticket->setAuthor($clients[array_rand($clients)]);
            
            // Assign some tickets to technicians
            if ($i % 2 == 0) {
                $ticket->setAssignedTo($technicians[array_rand($technicians)]);
                $ticket->setAssignedBy($admin);
            }
            
            // Set resolved date for closed tickets
            if ($ticket->getStatus() === 'closed') {
                $ticket->setResolvedAt(new \DateTimeImmutable('-1 day'));
            }
            
            $manager->persist($ticket);

            // Add some comments
            for ($j = 1; $j <= rand(1, 3); $j++) {
                $comment = new Comment();
                $comment->setContent("This is comment #{$j} on ticket {$i}. Lorem ipsum dolor sit amet, consectetur adipiscing elit.");
                $comment->setTicket($ticket);
                
                // Comments can be from anyone
                $allUsers = array_merge($clients, $technicians, [$admin]);
                $comment->setAuthor($allUsers[array_rand($allUsers)]);
                
                $manager->persist($comment);
            }
        }

        $manager->flush();
    }
}
