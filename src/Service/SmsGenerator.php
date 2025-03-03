<?php
namespace App\Service;

use Twilio\Rest\Client;

class SmsGenerator
{
    private $twilioAccountSid = 'ACe9d576f2879890efc753beeb35754017'; // Hardcoded SID
    private $twilioAuthToken = '16500cb8745128f064c82f2b99a28f78'; // Hardcoded Auth Token
    private $twilioPhoneNumber = '+15072003704'; // Hardcoded Phone Number

    public function sendSms(string $toPhoneNumber, string $message): void
    {
        $twilioClient = new Client($this->twilioAccountSid, $this->twilioAuthToken);
        $twilioClient->messages->create(
            $toPhoneNumber,
            [
                'from' => $this->twilioPhoneNumber,
                'body' => $message
            ]
        );
    }
}
