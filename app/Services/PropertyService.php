<?php

namespace App\Services;

use App\Contracts\NotificationInterface;
use App\Models\Agent;
use App\Models\Property;
use App\Repositories\PropertyRepository;
use App\Services\Notifications\LogNotificationService;
use Illuminate\Validation\ValidationException;

class PropertyService
{
    /**
     * Create a new class instance.
     */
    public function __construct(private NotificationInterface $notification, private PropertyRepository $propertyRepository )
    {
        //

     
    }
    public function createProperty(array $data ): Property
    {
        return $this->propertyRepository->create($data);
    }

    public function assignAgent(Property $property, Agent $agent): void
    {
        if($property->status !== 'available')
            {
                throw ValidationException::withMessages([
                     'property' => 'Only available properties can be assigned.'
                ]);
            }
        if($agent->status !== 'active')
            {
                throw ValidationException::withMessages([
                     'agent' => 'Only active agents can receive properties.'
                ]);
            }
       $changes =  $property->agents()->syncWithoutDetaching([
            $agent->id
        ]);

        if(!empty($changes['attached']))
            {
                $this->notification->send(
                    $agent->email,
                    "You have been assigned property: {$property->title}");

            }
    }
}
