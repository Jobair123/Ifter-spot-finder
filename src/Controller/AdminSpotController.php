<?php
namespace App\Controller;

use App\Entity\Spot;
use App\Entity\User;
use App\Form\SpotType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class AdminSpotController extends AbstractController
{
    #[Route('/spots', name: 'admin_spot_list')]
    public function listSpots(EntityManagerInterface $em): Response
    {
        $spots = $em->getRepository(Spot::class)->findBy([], ['updatedAt' => 'DESC']);

        return $this->render('admin/spot_list.html.twig', [
            'spots' => $spots,
        ]);
    }

    #[Route('/spot/{id}/edit', name: 'admin_spot_edit')]
    public function editSpot(Spot $spot, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(SpotType::class, $spot);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $spot->setUpdatedAt(new \DateTimeImmutable());
            $em->flush();

            $this->addFlash('success', 'Spot updated.');
            return $this->redirectToRoute('admin_spot_list');
        }

        return $this->render('admin/spot_edit.html.twig', [
            'spot' => $spot,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/spot/{id}/delete', name: 'admin_spot_delete', methods: ['POST'])]
    public function deleteSpot(Spot $spot, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$spot->getId(), $request->request->get('_token'))) {
            $em->remove($spot);
            $em->flush();
            $this->addFlash('success', 'Spot deleted.');
        } else {
            $this->addFlash('error', 'Invalid CSRF token.');
        }

        return $this->redirectToRoute('admin_spot_list');
    }

    #[Route('/spot/{id}/verify', name: 'admin_spot_verify', methods: ['POST'])]
    public function toggleVerify(Spot $spot, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('verify'.$spot->getId(), $request->request->get('_token'))) {
            $spot->setIsVerified(!$spot->isIsVerified());
            $em->flush();
            $this->addFlash('success', 'Verification status changed.');
        } else {
            $this->addFlash('error', 'Invalid CSRF token.');
        }

        return $this->redirectToRoute('admin_spot_list');
    }

    #[Route('/users', name: 'admin_user_list')]
    public function listUsers(EntityManagerInterface $em): Response
    {
        $users = $em->getRepository(User::class)->findAll();

        return $this->render('admin/user_list.html.twig', [
            'users' => $users,
        ]);
    }

    #[Route('/user/{id}/toggle-block', name: 'admin_user_toggle_block', methods: ['POST'])]
    public function toggleBlock(User $user, Request $request, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('block'.$user->getId(), $request->request->get('_token'))) {
            $user->setBlocked(!$user->isBlocked());
            $em->flush();
            $this->addFlash('success', 'User block status updated.');
        } else {
            $this->addFlash('error', 'Invalid CSRF token.');
        }

        return $this->redirectToRoute('admin_user_list');
    }
}