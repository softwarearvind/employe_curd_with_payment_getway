<?php

namespace App\Http\Controllers;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Traits\CommonTrait;
class OrderController extends Controller
{
 use CommonTrait;
     protected $paymentService;

        public function __construct(paymentService $paymentService)
        {
            $this->paymentService = $paymentService;
        }

    public function index()
    {
        $payment = $this->paymentService->pay();
        
        foreach ($payment as $key => $value) 
        {
             echo $value->title . "<br>";
        }

     

    }

    public function welcome()
    {
       echo $this->message();
    }

    public function payment()
    {
        echo $this->paymentst();
    }

    public function post()
    {
        echo $this->viewpage();
    }
}
