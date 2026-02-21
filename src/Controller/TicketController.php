<?php

namespace App\Controller;

use App\Entity\Ticket;
use App\Entity\Comment;
use App\Repository\TicketRepository;
use App\Repository\CommentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/tickets')]
class TicketController extends AbstractController
{
    #[Route('', name: 'app_ticket_index', methods: ['GET'])]
    public function index(TicketRepository $ticketRepository): Response
    {
        $tickets = $ticketRepository->findAll();

        return $this->render('ticket/index.html.twig', [
            'tickets' => $tickets,
        ]);
    }

    #[Route('/create', name: 'app_ticket_create', methods: ['GET', 'POST'])]
    public function create(Request $request, EntityManagerInterface $entityManager): Response
    {
        if ($request->isMethod('POST')) {
            $title = $request->request->get('title');
            $description = $request->request->get('description');
            $priority = $request->request->get('priority', 'normal');

            if (empty($title) || empty($description)) {
                $this->addFlash('warning', 'Le titre et la description sont obligatoires');
                return $this->redirectToRoute('app_ticket_create');
            }

            $ticket = new Ticket();
            $ticket->setTitle($title);
            $ticket->setDescription($description);
            $ticket->setPriority($priority);
            $ticket->setStatus('open');
            $ticket->setAuthor($this->getUser());

            $entityManager->persist($ticket);
            $entityManager->flush();

            $this->addFlash('success', 'Ticket cree avec succes');
            return $this->redirectToRoute('app_ticket_show', ['id' => $ticket->getId()]);
        }

        return $this->render('ticket/create.html.twig');
    }

    #[Route('/{id}', name: 'app_ticket_show', methods: ['GET'])]
    public function show(Ticket $ticket): Response
    {
        return $this->render('ticket/show.html.twig', [
            'ticket' => $ticket,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_ticket_edit', methods: ['GET', 'POST'])]
    public function edit(Ticket $ticket, Request $request, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('edit', $ticket);

        if ($request->isMethod('POST')) {
            $title = $request->request->get('title');
            $description = $request->request->get('description');
            $priority = $request->request->get('priority');
            $status = $request->request->get('status');

            $ticket->setTitle($title);
            $ticket->setDescription($description);
            $ticket->setPriority($priority);
            $ticket->setStatus($status);
            $ticket->setUpdatedAt(new \DateTimeImmutable());

            $entityManager->flush();

            $this->addFlash('success', 'Ticket mis a jour avec succes');
            return $this->redirectToRoute('app_ticket_show', ['id' => $ticket->getId()]);
        }

        return $this->render('ticket/edit.html.twig', [
            'ticket' => $ticket,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_ticket_delete', methods: ['POST'])]
    public function delete(Ticket $ticket, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('delete', $ticket);

        $entityManager->remove($ticket);
        $entityManager->flush();

        $this->addFlash('success', 'Ticket supprime avec succes');
        return $this->redirectToRoute('app_ticket_index');
    }

    #[Route('/{id}/comment', name: 'app_ticket_add_comment', methods: ['POST'])]
    public function addComment(Ticket $ticket, Request $request, EntityManagerInterface $entityManager): Response
    {
        $content = $request->request->get('content');

        if (empty($content)) {
            $this->addFlash('warning', 'Le commentaire ne peut pas etre vide');
            return $this->redirectToRoute('app_ticket_show', ['id' => $ticket->getId()]);
        }

        $comment = new Comment();
        $comment->setContent($content);
        $comment->setTicket($ticket);
        $comment->setAuthor($this->getUser());

        $entityManager->persist($comment);
        $entityManager->flush();

        $this->addFlash('success', 'Commentaire ajoute avec succes');
        return $this->redirectToRoute('app_ticket_show', ['id' => $ticket->getId()]);
    }
}
