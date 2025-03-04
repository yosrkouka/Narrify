<?php
// src/Service/NotificationService.php
namespace App\Service;


use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Serializer\SerializerInterface;
use App\Entity\Notification;
use Pusher\Pusher;
use App\Entity\Story;

class NotificationService
{
  
    private $pusher;

    public function __construct()
    {
        $this->pusher = new Pusher(
            '6bcd79768a16edbeabe7', // Your Pusher key
            '2f5e6b9461a9aa1eb784', // Your Pusher secret
            '1950706',             // Your Pusher app ID
            [
                'cluster' => 'mt1',
                'useTLS' => true
            ]
        );
    }
    public function sendNotification($story)
    {
        $data = [
            'title' => $story->getTitle(),
            'message' => 'Une nouvelle histoire vient de naître! 🎉'
        ];
        $this->pusher->trigger('story-channel', 'new-story', $data);
    }

}
