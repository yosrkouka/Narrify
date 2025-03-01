<?php
// src/Service/NotificationService.php
namespace App\Service;

use Symfony\Component\Mercure\HubInterface;
use Symfony\Component\Mercure\Update;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Serializer\SerializerInterface;
use App\Entity\Notification;
use App\Entity\Pusher;

class NotificationService
{
    private $hub;
    private $entityManager;
    private $serializer;
    private $pusher;

    public function __construct(HubInterface $hub, EntityManagerInterface $entityManager, SerializerInterface $serializer)
    {
        $this->hub = $hub;
        $this->entityManager = $entityManager;
        $this->serializer = $serializer;
        $this->pusher = new Pusher(
            'your-app-id',
            'your-app-key',
            'your-app-secret',
            [
                'cluster' => 'mt1',
                'useTLS' => true
            ]
        );
    }

    public function sendNotification(string $message)
    {
        // Create a new Notification entity
        $notification = new Notification();
        $notification->setMessage($message);

        // Persist and flush to database
        $this->entityManager->persist($notification);
        $this->entityManager->flush();

        // Serialize notification to JSON
        $jsonNotification = $this->serializer->serialize($notification, 'json', ['groups' => 'notification:read']);

        // Publish notification via Mercure
        $update = new Update(
            'notification_channel',  // The topic (front office will subscribe to this)
            $jsonNotification
        );
        $this->hub->publish($update);
    }
    // src/Service/NotificationService.php


use Pusher\Pusher;


}
