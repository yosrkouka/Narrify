<?php
// src/Service/NotificationService.php
namespace App\Service;


use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Serializer\SerializerInterface;
use App\Entity\Notification;
use Pusher\Pusher;

class NotificationService
{
  
    private $entityManager;
    private $serializer;
    private $pusher;
    public function __construct( EntityManagerInterface $entityManager, SerializerInterface $serializer)
    {
        
        $this->entityManager = $entityManager;
        $this->serializer = $serializer;
        
    }

    
    // src/Service/NotificationService.php






}
