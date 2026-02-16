<?php
declare(strict_types=1);

namespace App\Services;

use App\Repositories\RegistrantRepository;
use App\Models\Webinar;
use App\Models\Registrant;
use App\Repositories\WebinarRepository;

class RegistrantService
{
    private RegistrantRepository $registrantRepo;
    private GotoWebinarClientService $gotoWebinarClientService;
    private WebinarRepository $webinarRepository;

    public function __construct(
        RegistrantRepository $registrantRepo,
        GotoWebinarClientService $gotoWebinarClientService,
        WebinarRepository $webinarRepository
    )
    {
        $this->gotoWebinarClientService = $gotoWebinarClientService;
        $this->registrantRepo = $registrantRepo;
        $this->webinarRepository = $webinarRepository;
    }

    public function create(Registrant $registrant): Registrant
    {


//        $response = $this->gotoWebinarClientService->createRegistrant($webinar->webinar_key, [
//            'firstName' => $registrant->first_name,
//            'lastName' => $registrant->last_name,
//            'email' => $registrant->email,
//        ]);
        $webinar = $this->webinarRepository->find((int)$registrant->webinar_id);
        $response = $this->gotoWebinarClientService->createRegistrant($webinar->webinar_key,$registrant);
        $arr = $registrant->toArray();
        $arr['registrant_key'] = (string)$response['registrantKey'] ?? null;
        $arr['join_url'] = $response['joinUrl'] ?? null;
        $id = $this->registrantRepo->create(new Registrant($arr));
        return $registrant;
    }

    public function delete($id)
    {
        $registrant = $this->registrantRepo->find((int)$id);
        $webinar = $this->webinarRepository->find((int)$registrant->webinar_id);
        $this->gotoWebinarClientService->deleteRegistrant($webinar->webinar_key,$registrant);

        $this->registrantRepo->delete((int)$id);
        return true;
    }

    public function all()
    {
        return $this->registrantRepo->all();
    }
}
