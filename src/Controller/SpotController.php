<?php
namespace App\Controller;

use App\Entity\Spot;
use App\Form\SpotType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SpotController extends AbstractController
{
    #[Route('/', name: 'spot_list')]
    public function list(EntityManagerInterface $em): Response
    {
        $spots = $em->getRepository(Spot::class)->findBy([], ['updatedAt' => 'DESC']);

        return $this->render('spot/list.html.twig', [
            'spots' => $spots,
        ]);
    }

    #[Route('/spot/add', name: 'spot_add', methods: ['GET','POST'])]
    public function add(Request $request, EntityManagerInterface $em): Response
    {
        $spot = new Spot();
        $spot->setUser($this->getUser()); 
        $form = $this->createForm(SpotType::class, $spot);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $spot->setUpdatedAt(new \DateTimeImmutable());
            $em->persist($spot);
            $em->flush();

            return $this->redirectToRoute('spot_list');
        }

        return $this->render('spot/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
    #[Route('/search', name: 'spot_search', methods: ['GET'])]
    public function search(Request $request, EntityManagerInterface $em): Response
    {        
        $query = $request->query->get('q', '');
        $spots = [];
        if ($query) {
            $spots = $em->getRepository(Spot::class)->createQueryBuilder('s')
                ->where('s.name LIKE :query')
                ->setParameter('query', '%' . $query . '%')
                ->orderBy('s.updatedAt', 'DESC')
                ->getQuery()
                ->getResult();
        }
        return $this->render('spot/search.html.twig', [
            'spots' => $spots,
            'query' => $query
        ]);
    }
    }