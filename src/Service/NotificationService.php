<?php

namespace App\Service;

use App\Entity\LeaveRequest;
use App\Entity\PermissionRequest;
use Symfony\Bridge\Twig\Mime\TemplatedEmail;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Address;

class NotificationService
{
    public function __construct(
        private readonly MailerInterface $mailer,
    ) {
    }

    public function notifyAdminLeaveRequest(LeaveRequest $leaveRequest): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address('rh@entreprise.com', 'Service RH - HRFlow'))
            ->to(new Address('admin@entreprise.com', 'Directeur'))
            ->subject('Nouvelle demande de congé - ' . $leaveRequest->getUser()->getName())
            ->htmlTemplate('emails/notification.html.twig')
            ->context([
                'employeeName' => $leaveRequest->getUser()->getName(),
                'requestType' => 'Congé',
                'requestSubType' => $leaveRequest->getTypeLabel(),
                'reason' => $leaveRequest->getReason(),
                'details' => sprintf(
                    'Du %s au %s',
                    $leaveRequest->getStartDate()->format('d/m/Y'),
                    $leaveRequest->getEndDate()->format('d/m/Y')
                ),
            ]);

        $this->mailer->send($email);
    }

    public function notifyAdminPermissionRequest(PermissionRequest $permissionRequest): void
    {
        $email = (new TemplatedEmail())
            ->from(new Address('rh@entreprise.com', 'Service RH - HRFlow'))
            ->to(new Address('admin@entreprise.com', 'Directeur'))
            ->subject('Nouvelle demande d\'autorisation - ' . $permissionRequest->getUser()->getName())
            ->htmlTemplate('emails/notification.html.twig')
            ->context([
                'employeeName' => $permissionRequest->getUser()->getName(),
                'requestType' => 'Autorisation',
                'requestSubType' => $permissionRequest->getTypeLabel(),
                'reason' => $permissionRequest->getReason(),
                'details' => sprintf(
                    'Le %s de %s à %s',
                    $permissionRequest->getDate()->format('d/m/Y'),
                    $permissionRequest->getStartTime()->format('H:i'),
                    $permissionRequest->getEndTime()->format('H:i')
                ),
            ]);

        $this->mailer->send($email);
    }
}
