<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Services\WebinarService;
use InvalidArgumentException;
use App\Models\Registrant;
use App\Services\RegistrantService;
class RegistrantController extends Controller
{
    private RegistrantService $registrantService;
    private WebinarService $webinarService;

    public function __construct(RegistrantService $registrantService,WebinarService $webinarService)
    {
        parent::__construct();
        $this->registrantService = $registrantService;
        $this->webinarService = $webinarService;

    }

    public function index(){
        $registrants = $this->registrantService->all();
        return view('registrant/index','Registrants',true,true,['registrants'=>$registrants]);
    }

    public function createView()
    {
        $webinars = $this->webinarService->all();
        return view('registrant/create','Registrants',true,true,['webinars'=>$webinars]);
    }

    public function create()
    {
        $data = $this->request();

        $validation = [
            'webinar_id' => 'required',
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required',
        ];

        if (!empty($errors = validate($data, $validation))) {
            echo json_encode(['success' => false, 'errors' => $errors]);
            return;
        }

        $registrant = $this->registrantService->create(new Registrant($data));

        echo json_encode([
            'success' => true,
            'registrant' => $registrant ?? null
        ]);
    }

    public function delete($id){
        $this->registrantService->delete($id);
        echo json_encode([
            'success' => true,
//            'webinar' => $webinar ?? null
        ]);
    }
}
