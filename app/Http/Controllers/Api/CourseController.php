<?php

namespace App\Http\Controllers\Api;

use App\Models\Course;
use App\Traits\HttpResponse;
use Illuminate\Http\Request;
use App\Services\CourseService;
use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Http\Requests\Api\Course\PaymentCourseRequest;
use App\Models\Payment;
use App\Models\CourseUser;


class CourseController extends Controller
{
    use HttpResponse;
    public function __construct(public CourseService $courseService){}

    public function randomCourse()
    {
       $course = $this->courseService->remdonCourse();
    //   return $course;
        return $this->paginatedResponse($course , CourseResource::class);
    }

    public function joint_course()
    {
       $course = $this->courseService->joint_course();
        return $this->paginatedResponse($course , CourseResource::class);
    }
    public function index()
    {
       $course = $this->courseService->index();
        return $this->paginatedResponse($course , CourseResource::class);
    }

    public function paymentCourse($id)
    {

       return $this->courseService->paymentCourse($id);

    }

 public function callback(Request $request)
    {
        $data = $request->all();
        if($data){
            $course = Payment::where('payment_id','=',$data['order'])->first();
            if($data['success']==true||$data['success']=="true"){

                $price = $data['amount_cents']  / 100;
                $course->update(['payment_status'=>'paid','price'=>$price]);
                // Course::where('id', $course->course_id)->update(['purshed' => true]);
               CourseUser::firstOrCreate([
                    'user_id' => $course->user_id,
                    'course_id' => $course->course_id,
                ], [
                    'purshed' => true
                ]);

                // $url = 'https://tamayaz.elredamarket.com/api/callback/?id=' . $data['id'] . '&success=' . $data['success'];
                $url = 'https://taamayaz.com/';


                
                return view('payment', compact('course', 'url'));
                
            }
            else{
                $course->update(['payment_status'=>'faild']);
                $url = 'https://tamayaz.elredamarket.com/api/callback/?id=' . $data['id'] . '&success=' . $data['success'];
                
            }
        }
    }

}
