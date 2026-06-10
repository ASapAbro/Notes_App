<?php

namespace App\Controller;

use App\Entity\Note;
use App\Form\NoteFormType;
use App\Repository\NoteRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class NoteController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(NoteRepository $noteRepository): Response
    {
        $publicNotes = $noteRepository->findBy(['isPublic' => true], ['createdAt' => 'DESC']);

        return $this->render('note/index.html.twig', [
            'notes' => $publicNotes,
        ]);
    }

    #[Route('/note/new', name: 'app_note_new')]
    #[IsGranted('ROLE_USER')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $note = new Note();
        $form = $this->createForm(NoteFormType::class, $note, ['current_note' => null]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $note->setAuthor($this->getUser());
            $em->persist($note);
            $em->flush();

            $this->addFlash('success', 'Note créée avec succès !');
            return $this->redirectToRoute('app_note_show', ['id' => $note->getId()]);
        }

        return $this->render('note/form.html.twig', [
            'form' => $form,
            'title' => 'Créer une note',
        ]);
    }

    #[Route('/note/{id}', name: 'app_note_show', requirements: ['id' => '\d+'])]
    public function show(Note $note, Request $request, SessionInterface $session): Response
    {
        if (!$note->isPublic()) {
            $sessionKey = 'note_unlocked_' . $note->getId();

            if (!$session->get($sessionKey, false)) {
                $error = null;

                if ($request->isMethod('POST')) {
                    $submitted = $request->request->get('note_password', '');
                    if ($submitted === $note->getNotePassword()) {
                        $session->set($sessionKey, true);
                        return $this->redirectToRoute('app_note_show', ['id' => $note->getId()]);
                    }
                    $error = 'Mot de passe incorrect.';
                }

                return $this->render('note/unlock.html.twig', [
                    'note' => $note,
                    'error' => $error,
                ]);
            }
        }

        return $this->render('note/show.html.twig', [
            'note' => $note,
        ]);
    }

    #[Route('/note/{id}/edit', name: 'app_note_edit', requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_USER')]
    public function edit(Note $note, Request $request, EntityManagerInterface $em): Response
    {
        if ($note->getAuthor() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas modifier la note d\'un autre utilisateur.');
        }

        $form = $this->createForm(NoteFormType::class, $note, ['current_note' => $note]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Note modifiée avec succès !');
            return $this->redirectToRoute('app_note_show', ['id' => $note->getId()]);
        }

        return $this->render('note/form.html.twig', [
            'form' => $form,
            'note' => $note,
            'title' => 'Modifier la note',
        ]);
    }

    #[Route('/note/{id}/delete', name: 'app_note_delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    #[IsGranted('ROLE_USER')]
    public function delete(Note $note, Request $request, EntityManagerInterface $em): Response
    {
        if ($note->getAuthor() !== $this->getUser()) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas supprimer la note d\'un autre utilisateur.');
        }

        if ($this->isCsrfTokenValid('delete' . $note->getId(), $request->request->get('_token'))) {
            $em->remove($note);
            $em->flush();
            $this->addFlash('success', 'Note supprimée.');
        }

        return $this->redirectToRoute('app_home');
    }
}
