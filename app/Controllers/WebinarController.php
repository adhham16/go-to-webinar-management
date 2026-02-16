<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Webinar;
use App\Services\WebinarService;

class WebinarController extends Controller
{
    private WebinarService $webinarService;

    public function __construct(WebinarService $webinarService)
    {
        parent::__construct();
        $this->webinarService = $webinarService;
    }

    public function index()
    {
        $webinars = $this->webinarService->all();
        return view('webinar/index','Webinars',true,true,['webinars' => $webinars]);

    }

    public function createView()
    {
        return view('webinar/create');
    }
    public function create()
    {
        $data = $this->request();

        $validation = [
            'name' => 'required',
            'description' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
        ];
        ;
        if (!empty($errors = validate($data, $validation))) {
            echo json_encode(['success' => false, 'errors' => $errors]);
            return;
        }

        $webinar = $this->webinarService->createWebinar(new Webinar($data));
        echo json_encode([
            'success' => true,
            'webinar' => $webinar ?? null
        ]);
    }

    public function updateView($id){
        $webinar = $this->webinarService->findById((int)$id);
        return view('webinar/update','Webinars',true,true,['webinar' => $webinar->toArray()]);
    }

    public function update($id)
    {
        $data = $this->request();

        $validation = [
            'name' => 'required',
            'description' => 'required',
            'start_time' => 'required',
            'end_time' => 'required',
        ];
        ;
        if (!empty($errors = validate($data, $validation))) {
            echo json_encode(['success' => false, 'errors' => $errors]);
            return;
        }
        $data['id'] = (int)$id;
        $webinar = $this->webinarService->findById((int)$id);
        $data['webinar_key'] = $webinar->webinar_key;

        $webinar = $this->webinarService->updateWebinar(new Webinar($data));
        echo json_encode([
            'success' => true,
            'webinar' => $webinar ?? null
        ]);
    }

    public function delete($id){
        $this->webinarService->deleteWebinar($id);echo
        json_encode([
            'success' => true,
//            'webinar' => $webinar ?? null
        ]);
    }
}
