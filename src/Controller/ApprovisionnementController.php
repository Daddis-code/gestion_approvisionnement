<?php
// src/Controller/ApprovisionnementController.php
#[Route('/approvisionnements')]
class ApprovisionnementController extends AbstractController
{
    #[Route('/', name: 'approvisionnement_index')]
    public function index(ApprovisionnementRepository $repo): Response
    {
        return $this->render('approvisionnement/index.html.twig', [
            'approvisionnements' => $repo->findBy([], ['date' => 'DESC'])
        ]);
    }
}
