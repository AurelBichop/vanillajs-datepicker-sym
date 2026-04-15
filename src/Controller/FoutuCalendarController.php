<?php

namespace App\Controller;

use App\Entity\FoutuCalendar;
use App\Form\FoutuCalendarType;
use App\Repository\FoutuCalendarRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/foutu/calendar')]
final class FoutuCalendarController extends AbstractController
{
    #[Route(name: 'app_foutu_calendar_index', methods: ['GET'])]
    public function index(FoutuCalendarRepository $foutuCalendarRepository): Response
    {
        return $this->render('foutu_calendar/index.html.twig', [
            'foutu_calendars' => $foutuCalendarRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_foutu_calendar_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $foutuCalendar = new FoutuCalendar();
        $form = $this->createForm(FoutuCalendarType::class, $foutuCalendar);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($foutuCalendar);
            $entityManager->flush();

            return $this->redirectToRoute('app_foutu_calendar_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('foutu_calendar/new.html.twig', [
            'foutu_calendar' => $foutuCalendar,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_foutu_calendar_show', methods: ['GET'])]
    public function show(FoutuCalendar $foutuCalendar): Response
    {
        return $this->render('foutu_calendar/show.html.twig', [
            'foutu_calendar' => $foutuCalendar,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_foutu_calendar_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, FoutuCalendar $foutuCalendar, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(FoutuCalendarType::class, $foutuCalendar);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_foutu_calendar_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('foutu_calendar/edit.html.twig', [
            'foutu_calendar' => $foutuCalendar,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_foutu_calendar_delete', methods: ['POST'])]
    public function delete(Request $request, FoutuCalendar $foutuCalendar, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$foutuCalendar->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($foutuCalendar);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_foutu_calendar_index', [], Response::HTTP_SEE_OTHER);
    }
}
