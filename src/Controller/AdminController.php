<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Entity\Ticket;
use App\Entity\User;
use App\Repository\TicketRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/admin')]
class AdminController extends AbstractController
{
    #[Route('', name: 'app_admin_dashboard')]
    public function dashboard(TicketRepository $ticketRepository, UserRepository $userRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $totalTickets = count($ticketRepository->findAll());
        $openTickets = count($ticketRepository->findByStatus('open'));
        $closedTickets = count($ticketRepository->findByStatus('closed'));
        $totalUsers = count($userRepository->findAll());

        return $this->render('admin/dashboard.html.twig', [
            'total_tickets' => $totalTickets,
            'open_tickets' => $openTickets,
            'closed_tickets' => $closedTickets,
            'total_users' => $totalUsers,
        ]);
    }

    #[Route('/tickets', name: 'app_admin_tickets')]
    public function tickets(TicketRepository $ticketRepository, UserRepository $userRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $tickets = $ticketRepository->findAll();
        $technicians = array_values(array_filter(
            $userRepository->findAll(),
            static fn (User $user): bool => in_array('ROLE_TECHNICIAN', $user->getRoles(), true)
        ));

        return $this->render('admin/tickets.html.twig', [
            'tickets' => $tickets,
            'technicians' => $technicians,
        ]);
    }

    #[Route('/tickets/{id}/assign', name: 'app_admin_assign_ticket', methods: ['POST'])]
    public function assignTicket(Ticket $ticket, Request $request, UserRepository $userRepository, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $technicianId = $request->request->get('technician_id');
        $technician = $userRepository->find($technicianId);

        if (!$technician || !in_array('ROLE_TECHNICIAN', $technician->getRoles())) {
            $this->addFlash('warning', 'Technicien selectionne invalide');
            return $this->redirectToRoute('app_admin_tickets');
        }

        $ticket->setAssignedTo($technician);
        $ticket->setAssignedBy($this->getUser());
        $entityManager->flush();

        $this->addFlash('success', "Ticket assigne a {$technician->getName()}");
        return $this->redirectToRoute('app_admin_tickets');
    }

    #[Route('/users', name: 'app_admin_users')]
    public function users(UserRepository $userRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        $users = $userRepository->findAll();

        return $this->render('admin/users.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/users/create', name: 'app_admin_create_user', methods: ['GET', 'POST'])]
    public function createUser(Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $name = $request->request->get('name');
            $password = $request->request->get('password');
            $role = $request->request->get('role', 'ROLE_USER');

            // Validation
            if (empty($email) || empty($name) || empty($password)) {
                $this->addFlash('warning', 'Tous les champs sont obligatoires');
                return $this->redirectToRoute('app_admin_create_user');
            }

            if (!in_array($role, ['ROLE_USER', 'ROLE_TECHNICIAN', 'ROLE_ADMIN'])) {
                $this->addFlash('warning', 'Role invalide');
                return $this->redirectToRoute('app_admin_create_user');
            }

            // Check if email already exists
            $existingUser = $entityManager->getRepository(User::class)->findOneBy(['email' => $email]);
            if ($existingUser) {
                $this->addFlash('warning', 'Cet email existe deja');
                return $this->redirectToRoute('app_admin_create_user');
            }

            $user = new User();
            $user->setEmail($email);
            $user->setName($name);
            $user->setRoles([$role]);
            $user->setPassword($passwordHasher->hashPassword($user, $password));

            $entityManager->persist($user);
            $entityManager->flush();

            $this->addFlash('success', "Utilisateur {$name} cree avec succes");
            return $this->redirectToRoute('app_admin_users');
        }

        return $this->render('admin/create_user.html.twig');
    }

    #[Route('/users/{id}/edit', name: 'app_admin_edit_user', methods: ['GET', 'POST'])]
    public function editUser(User $user, Request $request, EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if ($user === $this->getUser()) {
            $this->addFlash('warning', 'Vous ne pouvez pas modifier votre propre profil depuis cet ecran');
            return $this->redirectToRoute('app_admin_users');
        }

        if ($request->isMethod('POST')) {
            $email = $request->request->get('email');
            $name = $request->request->get('name');
            $password = $request->request->get('password');
            $role = $request->request->get('role');

            // Validation
            if (empty($email) || empty($name)) {
                $this->addFlash('warning', 'L\'email et le nom sont obligatoires');
                return $this->redirectToRoute('app_admin_edit_user', ['id' => $user->getId()]);
            }

            if (!in_array($role, ['ROLE_USER', 'ROLE_TECHNICIAN', 'ROLE_ADMIN'])) {
                $this->addFlash('warning', 'Role invalide');
                return $this->redirectToRoute('app_admin_edit_user', ['id' => $user->getId()]);
            }

            // Check if email is already used by another user
            $existingUser = $entityManager->getRepository(User::class)->findOneBy(['email' => $email]);
            if ($existingUser && $existingUser !== $user) {
                $this->addFlash('warning', 'Email deja utilise par un autre utilisateur');
                return $this->redirectToRoute('app_admin_edit_user', ['id' => $user->getId()]);
            }

            $user->setEmail($email);
            $user->setName($name);
            $user->setRoles([$role]);

            // Update password if provided
            if (!empty($password)) {
                $user->setPassword($passwordHasher->hashPassword($user, $password));
            }

            $entityManager->flush();

            $this->addFlash('success', "Utilisateur {$name} mis a jour avec succes");
            return $this->redirectToRoute('app_admin_users');
        }

        return $this->render('admin/edit_user.html.twig', [
            'user' => $user,
        ]);
    }

    #[Route('/users/{id}/delete', name: 'app_admin_delete_user', methods: ['POST'])]
    public function deleteUser(User $user, Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if ($user === $this->getUser()) {
            $this->addFlash('warning', 'Vous ne pouvez pas supprimer votre propre compte');
            return $this->redirectToRoute('app_admin_users');
        }

        $ticketRepository = $entityManager->getRepository(Ticket::class);
        $commentRepository = $entityManager->getRepository(Comment::class);

        $authoredTickets = $ticketRepository->count(['author' => $user]);
        $assignedTickets = $ticketRepository->count(['assignedTo' => $user]);
        $assignedByTickets = $ticketRepository->count(['assignedBy' => $user]);
        $authoredComments = $commentRepository->count(['author' => $user]);

        if ($authoredTickets > 0 || $assignedTickets > 0 || $assignedByTickets > 0 || $authoredComments > 0) {
            $this->addFlash('warning', 'Impossible de supprimer cet utilisateur car il est lie a des tickets/commentaires existants.');
            return $this->redirectToRoute('app_admin_users');
        }

        $userName = $user->getName();
        $entityManager->remove($user);
        $entityManager->flush();

        $this->addFlash('success', "Utilisateur {$userName} supprime avec succes");
        return $this->redirectToRoute('app_admin_users');
    }

    #[Route('/users/{id}/role', name: 'app_admin_change_role', methods: ['POST'])]
    public function changeUserRole(User $user, Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_ADMIN');

        if ($user === $this->getUser()) {
            $this->addFlash('warning', 'Vous ne pouvez pas modifier votre propre role');
            return $this->redirectToRoute('app_admin_users');
        }

        $role = $request->request->get('role');
        
        if (!in_array($role, ['ROLE_USER', 'ROLE_TECHNICIAN', 'ROLE_ADMIN'])) {
            $this->addFlash('warning', 'Role selectionne invalide');
            return $this->redirectToRoute('app_admin_users');
        }

        $user->setRoles([$role]);
        $entityManager->flush();

        $this->addFlash('success', "Role utilisateur mis a jour vers {$role}");
        return $this->redirectToRoute('app_admin_users');
    }
}
