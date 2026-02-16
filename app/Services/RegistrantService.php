<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\RegistrantRepository;
use App\Models\Webinar;
use App\Models\Registrant;
class RegistrantService
{
    private RegistrantRepository $registrantRepo;
    private GotoWebinarClientService $gotoWebinarClientService;

    public function __construct(
        RegistrantRepository $registrantRepo,
        GotoWebinarClientService $gotoWebinarClientService
    )
    {
        $this->gotoWebinarClientService = $gotoWebinarClientService;
        $this->registrantRepo = $registrantRepo;
    }

    public function create(Registrant $registrant): Registrant
    {

        $registrant->id = $this->registrantRepo->create($registrant);

//        $response = $this->gotoWebinarClientService->createRegistrant($webinar->webinar_key, [
//            'firstName' => $registrant->first_name,
//            'lastName' => $registrant->last_name,
//            'email' => $registrant->email,
//        ]);

        $registrant->registrant_key = $response['registrantKey'] ?? null;
        $registrant->join_url = $response['joinUrl'] ?? null;
        $this->registrantRepo->create($registrant);

        return $registrant;
    }

    public function delete($id)
    {
        $this->registrantRepo->delete((int)$id);
        return true;
    }

    public function all()
    {
        return $this->registrantRepo->all();
    }
}
