<?php
// src/Security/AuthenticationEntryPoint.php

namespace App\Security;

use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Http\EntryPoint\AuthenticationEntryPointInterface;

class AuthenticationEntryPoint implements AuthenticationEntryPointInterface
{
    public function __construct(
        private UrlGeneratorInterface $urlGenerator
    ) {}

    public function start(Request $request, AuthenticationException $authException = null): RedirectResponse
    {
        // Optional: store the current URL to redirect back after login
        $request->getSession()->set('_security.main.target_path', $request->getUri());

        return new RedirectResponse($this->urlGenerator->generate('app_login'));
    }
}