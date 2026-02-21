<?php

namespace App\Controller;

use App\Entity\Ticket;
use App\Entity\Comment;
use App\Repository\TicketRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/technician')]
class TechnicianController extends AbstractController
{
    #[Route('', name: 'app_technician_dashboard')]
    public function dashboard(TicketRepository $ticketRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_TECHNICIAN');

        $user = $this->getUser();
        $assignedTickets = $ticketRepository->findBy(['assigned_to' => $user]);
        $openAssignedTickets = $ticketRepository->findBy(['assigned_to' => $user, 'status' => 'open']);

        return $this->render('technician/dashboard.html.twig', [
            'assigned_tickets' => $assignedTickets,
            'open_assigned_tickets' => $openAssignedTickets,
        ]);
    }

    #[Route('/tickets', name: 'app_technician_tickets')]
    public function tickets(TicketRepository $ticketRepository): Response
    {
        $this->denyAccessUnlessGranted('ROLE_TECHNICIAN');

        $user = $this->getUser();
        $tickets = $ticketRepository->findBy(['assigned_to' => $user], ['createdAt' => 'DESC']);

        return $this->render('technician/tickets.html.twig', [
            'tickets' => $tickets,
        ]);
    }

    #[Route('/tickets/{id}', name: 'app_technician_show_ticket')]
    public function showTicket(Ticket $ticket): Response
    {
        $this->denyAccessUnlessGranted('ROLE_TECHNICIAN');

        if ($ticket->getAssignedTo() !== $this->getUser()) {
            throw $this->createAccessDeniedException('This ticket is not assigned to you');
        }

        return $this->render('technician/show.html.twig', [
            'ticket' => $ticket,
        ]);
    }

    #[Route('/tickets/{id}/status', name: 'app_technician_update_status', methods: ['POST'])]
    public function updateStatus(Ticket $ticket, Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_TECHNICIAN');

        if ($ticket->getAssignedTo() !== $this->getUser()) {
            throw $this->createAccessDeniedException('This ticket is not assigned to you');
        }

        $status = $request->request->get('status');
        $validStatuses = ['open', 'in_progress', 'closed'];

        if (!in_array($status, $validStatuses)) {
            $this->addFlash('warning', 'Invalid status');
            return $this->redirectToRoute('app_technician_show_ticket', ['id' => $ticket->getId()]);
        }

        $ticket->setStatus($status);
        $ticket->setUpdatedAt(new \DateTimeImmutable());

        if ($status === 'closed') {
            $ticket->setResolvedAt(new \DateTimeImmutable());
        }

        $entityManager->flush();

        $this->addFlash('success', 'Ticket status updated');
        return $this->redirectToRoute('app_technician_show_ticket', ['id' => $ticket->getId()]);
    }

    #[Route('/tickets/{id}/comment', name: 'app_technician_add_comment', methods: ['POST'])]
    public function addComment(Ticket $ticket, Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('ROLE_TECHNICIAN');

        if ($ticket->getAssignedTo() !== $this->getUser()) {
            throw $this->createAccessDeniedException('This ticket is not assigned to you');
        }

        $content = $request->request->get('content');

        if (empty($content)) {
            $this->addFlash('warning', 'Comment cannot be empty');
            return $this->redirectToRoute('app_technician_show_ticket', ['id' => $ticket->getId()]);
        }

        $comment = new Comment();
        $comment->setContent($content);
        $comment->setTicket($ticket);
        $comment->setAuthor($this->getUser());

        $entityManager->persist($comment);
        $entityManager->flush();

        $this->addFlash('success', 'Comment added');
        return $this->redirectToRoute('app_technician_show_ticket', ['id' => $ticket->getId()]);
    }
}
