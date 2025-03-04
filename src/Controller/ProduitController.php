<?php

namespace App\Controller;

use App\Entity\Produit;
use App\Form\ProduitType;
use App\Repository\ProduitRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use App\Service\PdfService;
use Symfony\Component\Mailer\MailerInterface;
use App\Entity\User;
use App\Service\ExcelService;
use App\Service\SmsGenerator;  // N'oubliez pas d'ajouter ce use

#[Route('/produits')]  // Updated base route to /produits
final class ProduitController extends AbstractController
{
    private $excelService;
    private $smsGenerator;

    public function __construct(SmsGenerator $smsGenerator)
    {
        $this->smsGenerator = $smsGenerator; // No need to inject Twilio credentials anymore
    }
   
    #[Route(name: 'app_produit_index', methods: ['GET'])]
    public function index(ProduitRepository $produitRepository): Response
    {
        return $this->render('produit/index.html.twig', [
            'produits' => $produitRepository->findAll(),
        ]);
    }

    // Route for creating a new product
    #[Route('/new', name: 'app_produit_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager, MailerInterface $mailerInterface): Response
    {
        $produit = new Produit();
        $form = $this->createForm(ProduitType::class, $produit);
        $form->handleRequest($request);
    
        if ($form->isSubmitted() && $form->isValid()) {
            // Traitement de l'image
            $imageFile = $form->get('image')->getData();
            if ($imageFile) {
                $fileName = uniqid() . '.' . $imageFile->guessExtension();
                try {
                    $imageFile->move(
                        $this->getParameter('kernel.project_dir') . '/public/uploads',
                        $fileName
                    );
                } catch (FileException $e) {
                    $this->addFlash('error', 'Erreur lors de l\'upload de l\'image.');
                    return $this->redirectToRoute('app_produit_new');
                }
    
                $produit->setImage($fileName);
            }
    
            // Sauvegarder le produit
            $entityManager->persist($produit);
            $entityManager->flush();
    
            // Envoi de l'email à tous les utilisateurs
            $users = $entityManager->getRepository(User::class)->findAll();
            $logoUrl = 'https://i.ibb.co/cgZvtRR/logo.png'; // URL de votre logo ici
    
            foreach ($users as $user) {
                // Envoi de l'email
                $email = new Email();
                $email->from('benkhalifatasnim70@gmail.com')
                      ->subject('New Product Added: ' . $produit->getNom())
                      ->to($user->getEmail())
                      ->html(
                          '<div style="text-align: center;"><img src="' . $logoUrl . '" alt="Logo"></div><br>' 
                          . '<p>We are excited to inform you that a new product has been added to our store: ' . $produit->getNom() . '.</p>'
                          . '<p>Description: ' . $produit->getDescription() . '</p>'
                          . '<p>Price: ' . $produit->getPrix() . ' €</p>'
                          . '<p>Best regards,<br>Your Company</p>'
                      );
                $mailerInterface->send($email);
    
               // Envoi du SMS
                $smsMessage = "New product added: " . $produit->getNom() . " at " . $produit->getPrix() . " €!";
                $this->smsGenerator->sendSms($user->getNumTel(), $smsMessage);  // Using $this->smsGenerator
            }
    
            $this->addFlash('success', 'Produit ajouté avec succès !');
            return $this->redirectToRoute('app_produit_index');
        }
    
        return $this->render('produit/new.html.twig', [
            'produit' => $produit,
            'form' => $form,
        ]);
    }
    
    // Route for displaying a product's details
    #[Route('/front/{id}', name: 'app_produit_showfront', methods: ['GET'])]
    public function showFront(Produit $produit): Response
    {
        return $this->render('produit/showFront.html.twig', [
            'produit' => $produit,
        ]);
    }

    // Route for adding a product to the shopping cart
    #[Route('/panier/ajouter/{id}', name: 'app_panier_ajouter')]
    public function ajouterAuPanier(SessionInterface $session, Produit $produit): Response
    {
        $panier = $session->get('panier', []);

        if (isset($panier[$produit->getId()])) {
            $panier[$produit->getId()]['quantite']++;
        } else {
            $panier[$produit->getId()] = [
                'produit' => $produit,
                'quantite' => 1,
            ];
        }

        $session->set('panier', $panier);

        return $this->redirectToRoute('app_panier_afficher');
    }

    // Route for displaying the shopping cart
    #[Route('/panier', name: 'app_panier_afficher')]
    public function afficherPanier(SessionInterface $session, Request $request): Response
    {
        $panier = $session->get('panier', []);
        $tri = $request->query->get('tri', 'prix_asc'); // Default sort order
    
        // Sort the cart based on the selected criteria
        usort($panier, function ($a, $b) use ($tri) {
            switch ($tri) {
                case 'prix_desc':
                    return $b['produit']->getPrix() <=> $a['produit']->getPrix();
                case 'quantite_asc':
                    return $a['quantite'] <=> $b['quantite'];
                case 'quantite_desc':
                    return $b['quantite'] <=> $a['quantite'];
                case 'prix_asc': // Default sort
                default:
                    return $a['produit']->getPrix() <=> $b['produit']->getPrix();
            }
        });
    
        return $this->render('panier.html.twig', [
            'panier' => $panier
        ]);
    }

    // Route for deleting a product from the shopping cart
    #[Route('/panier/supprimer/{id}', name: 'app_panier_supprimer')]
    public function supprimerDuPanier(SessionInterface $session, int $id): Response
    {
        $panier = $session->get('panier', []);

        if (isset($panier[$id])) {
            unset($panier[$id]);
        }

        $session->set('panier', $panier);

        return $this->redirectToRoute('app_panier_afficher');
    }

    // Route for displaying a single product's details
    #[Route('/produit/{id}', name: 'app_produit_show')]
    public function show($id, ProduitRepository $produitRepository): Response
    {
        $produit = $produitRepository->find($id);

        if (!$produit) {
            throw $this->createNotFoundException('Produit non trouvé.');
        }

        return $this->render('produit/show.html.twig', [
            'produit' => $produit
        ]);
    }

    // Route for editing a product
    #[Route('/{id}/edit', name: 'app_produit_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Produit $produit, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(ProduitType::class, $produit);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();
            $this->addFlash('success', 'Produit mis à jour avec succès !');
            return $this->redirectToRoute('app_produit_index');
        }

        return $this->render('produit/edit.html.twig', [
            'produit' => $produit,
            'form' => $form,
        ]);
    }

    // Route for deleting a product
    #[Route('/{id}', name: 'app_produit_delete', methods: ['POST'])]
    public function delete(Request $request, Produit $produit, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $produit->getId(), $request->get('_token'))) {
            $entityManager->remove($produit);
            $entityManager->flush();
            $this->addFlash('success', 'Produit supprimé avec succès.');
        }

        return $this->redirectToRoute('app_produit_index');
    }

    // Route for generating a PDF file for all products
    #[Route('/produits/pdf', name: 'app_produit_pdf', methods: ['GET'])]
    public function generatePdfForAllProducts(ProduitRepository $produitRepository, PdfService $pdfService): Response
    {
        $produits = $produitRepository->findAll();
        $html = $this->renderView('produit/pdf_template_all.html.twig', [
            'produits' => $produits,
        ]);

        return $pdfService->generateResponsePDF($html, 'liste_produits.pdf');
    }

    // Route for providing product data for charts
    #[Route('/chart-data', name: 'app_produit_chart_data', methods: ['GET'])]
    public function chartData(ProduitRepository $produitRepository): Response
    {
        $produits = $produitRepository->findAll();
    
        $data = [];
        foreach ($produits as $produit) {
            $data[] = [
                'name' => $produit->getNom(),
                'quantity' => $produit->getQuantite(),
            ];
        }
    
        return $this->json($data);
    }

    // Route for displaying products in the front-end
    #[Route('/front', name: 'app_produit_indexfront', methods: ['GET'])]
    public function indexFront(ProduitRepository $produitRepository, Request $request): Response
    {
        $limit = 6; // Number of products per page
        $page = max(1, $request->query->getInt('page', 1)); // Get the current page, defaulting to 1
    
        // Get the total number of products
        $totalProducts = $produitRepository->count([]);
    
        // Calculate total pages
        $totalPages = ceil($totalProducts / $limit);
    
        // Fetch the products for the current page
        $produits = $produitRepository->findBy([], null, $limit, ($page - 1) * $limit);
    
        return $this->render('produit/indexFront.html.twig', [
            'produits' => $produits,
            'page' => $page,
            'limit' => $limit,
            'totalPages' => $totalPages, // Pass the total pages to the template
        ]);
    }
    

   
    
    
}    
