<?php

namespace App\Controller;


use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\Routing\Attribute\Route;

class MailController extends AbstractController
{
    #[Route('/send-test', name: 'app_send_test')]
    public function sendEmail(MailerInterface $mailer): Response
    {
        $email = (new Email())
            // Doit être l'adresse authentifiée chez Infomaniak
            ->from('adresse@votredomaine.com')
            ->to('destinataire@exemple.com')
            // Optionnel : utile pour un formulaire de contact
            ->replyTo('visiteur@exemple.com')
            ->subject('Test d\'envoi via Infomaniak')
            ->text('Ceci est un test en texte brut.')
            ->html('<p>Ceci est un <strong>test en HTML</strong>.</p>');

        $mailer->send($email);

        return new Response('E-mail envoyé avec succès !');
    }
}
