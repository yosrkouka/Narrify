<?php
namespace App\Service;

use Twilio\Rest\Client;

class SmsGenerator
{
    private $twilioAccountSid = 'ACcb49f482b1fc23d25c3eff7879a978ff'; // Hardcoded SID
    private $twilioAuthToken = '1a8a5c02a350a8adc2a32a2b4725ae7b'; // Hardcoded Auth Token
    private $twilioPhoneNumber = '+19302054538'; // Hardcoded Phone Number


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
