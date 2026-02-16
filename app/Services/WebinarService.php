<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\Webinar;
use App\Repositories\WebinarRepository;
use App\Services\GotoWebinarClientService;
class WebinarService
{
    private WebinarRepository $webinarRepo;
    private GotoWebinarClientService $gotoWebinarClientService;

    public function __construct(WebinarRepository $webinarRepo, GotoWebinarClientService $gotoWebinarClientService)
    {
        $this->webinarRepo = $webinarRepo;
        $this->gotoWebinarClientService = $gotoWebinarClientService;
    }

    // Save webinar in DB
    public function createWebinar(Webinar $webinar): Webinar
    {
        $webinar->created_at = $webinar->created_at ?? date('Y-m-d H:i:s');
        $webinar->updated_at = $webinar->updated_at ?? date('Y-m-d H:i:s');
        $webinar->id = $this->webinarRepo->create($webinar);
        $webinar = $this->webinarRepo->find($webinar->id);
        $key= $this->gotoWebinarClientService->createWebinar($webinar);
        $arr = $webinar->toArray();
        $arr['webinar_key'] = $key;
        $this->webinarRepo->update(new Webinar($arr));
        return $webinar;
    }

    public function updateWebinar(Webinar $webinar): Webinar
    {
       $this->webinarRepo->update($webinar);
        $updatedWebinar = $this->webinarRepo->find((int)$webinar->id);
       $this->gotoWebinarClientService->updateWebinar($updatedWebinar);
        return $updatedWebinar;
    }

    public function deleteWebinar($id)
    {
        $webinar = $this->webinarRepo->find((int)$id);
        $this->gotoWebinarClientService->deleteWebinar($webinar);
        $this->webinarRepo->delete((int)$id);
        return true;
    }

    public function all()
    {
        return $this->webinarRepo->all();
    }

    public function findById($id)
    {
        return $this->webinarRepo->find($id);
    }

}
