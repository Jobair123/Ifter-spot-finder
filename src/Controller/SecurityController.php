<?php
namespace App\Controller;

use KnpU\OAuth2ClientBundle\Client\ClientRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class SecurityController extends AbstractController
{
    #[Route('/connect/google', name: 'connect_google')]
    public function connectGoogle(ClientRegistry $clientRegistry): Response
    {
        // Redirect to Google for authentication
        return $clientRegistry->getClient('google')->redirect(['email'], []);
    }

    #[Route('/connect/google/check', name: 'connect_google_check')]
    public function connectGoogleCheck(): Response
    {
        // This route is handled by GoogleAuthenticator
        return $this->redirectToRoute('spot_list');
    }
    
    #[Route('/login', name: 'app_login')]
    public function login(): Response
    {
        // This route is handled by the security system
        return $this->render('security/login.html.twig');
    }
    #[Route('/logout', name: 'app_logout')]
    public function logout(): void
    {
        // Symfony handles logout automatically
    }
}