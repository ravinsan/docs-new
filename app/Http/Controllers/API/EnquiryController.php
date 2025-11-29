<?php


namespace App\Http\Controllers\API;

use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Http\Controllers\Controller;
use App\Traits\ApiResponser;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Enquiry;
use Validator;
use Auth;

class EnquiryController extends Controller
{
    use AuthenticatesUsers, ApiResponser;

    protected $message;
  	protected $messages;
  	protected $data;
  	protected $status;
  	protected $code;

    public function __construct($message =  '', $messages = array(), $data = array(), $code = 200, $status = 1)
    {
        $this->message = $message;
        $this->messages = $messages;
        $this->data = $data;
        $this->status = $status;
        $this->code = $code;
    }

    public function enquiryStore(Request $request)
    {
        $input = $request->all();

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required',
            'mobile_number' => 'required',
            'status' => 'required',
        ]);

        if($validator->fails()) {
            return $this->validationErrorResponse($validator->messages(), $this->validation()); 
        }
       
         $obj = new Enquiry();
         $obj->category_id        = $request->status;
         $obj->name               = $request->name;
         $obj->mobile             = $request->mobile_number;
         $obj->email              = $request->email;
         $obj->save();

         $this->message = 'You Enquiry has been successfully saved.';
         $this->messages = [
             'auth' => 'You Enquiry has been successfully saved.',
         ];

         return $this->apiResponse(
             $this->message,
             $this->messages,
             $this->data,
             $this->code,
             $this->status
         );
    }

    
}
