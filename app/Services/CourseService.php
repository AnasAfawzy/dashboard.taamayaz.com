<?php
namespace App\Services;

use App\Models\Course;

use App\Models\Payment;
use App\Traits\HttpResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Http\Resources\CourseResource;
use App\Http\Resources\CourseDailtsResource;
use App\Exceptions\InsuranceNotFoundException;



class CourseService
{
    use HttpResponse;
     protected $baseUrl;
    protected $secretKey;
    protected $publicKey;
    protected $cardId;
    protected $api_key;
    protected $walletId;
    protected $walletIdFrame;
    protected $cardIdFrame;

    public function __construct(public Course $course)
    {
        $this->baseUrl = env('PAYMOB_API_URL');
        $this->secretKey = env('PAYMOB_SECRET_KEY');
        $this->publicKey = env('PAYMOB_PUBLIC_KEY');
        $this->cardId = env('PAYMOB_INTEGRATION_ID');
        $this->walletId = env('PAYMOB_WALLET_INTEGRATION_ID');
        $this->api_key = env('PAYMOB_API_KEY');
        $this->cardIdFrame = env('PAYMOB_IFRAME_ID');
        $this->walletIdFrame= env('PAYMOB_WALLET_IFRAME_ID');
    }



public function paymentCourse($id)
{
    $payment = Course::find($id);
    $course = Course::where('id', $id)->first();

    $paymentCoursePaid = Payment::where('user_id', auth()->user()->id)
    ->where('payment_status', 'paid')
    ->where('course_id', $id)
    ->first();
    
    if($paymentCoursePaid)
    {
          $course = Course::findOrFail($id);
            return $this->okResponse(new CourseDailtsResource($course), __('Course Dailts Successfully', [], request()->header('Accept-language')));
    }
    
   
    if ($course->type == 'paid' ) {
        if (!$payment) {
            throw new InsuranceNotFoundException(
                __('الكورس غير موجود', [], request()->header('Accept-Language')),
                403
            );
        }

        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'المستخدم غير موجود'], 401);
        }

        $authResponse = Http::post("{$this->baseUrl}/api/auth/tokens", [
            'api_key' => $this->api_key,
        ]);

        if (!$authResponse->successful()) {
            throw new InsuranceNotFoundException(
                __('فشل في المصادقة مع Paymob', [], request()->header('Accept-Language')),
                403
            );
        }

        $authToken = $authResponse->json()['token'];

        $orderResponse = Http::withHeaders([
            'Authorization' => 'Bearer ' . $authToken,
            'Content-Type' => 'application/json',
            ])->post("{$this->baseUrl}/api/ecommerce/orders", [
                'auth_token' => $authToken,
                'delivery_needed' => false,
                'amount_cents' => (int)($course->price * 100),
                'currency' => 'EGP',
                'items' => [],
            ]);

            if (!$orderResponse->successful()) {
                throw new InsuranceNotFoundException(
                    __('فشل في إنشاء الطلب في Paymob', [], request()->header('Accept-Language')),
                    403
                );
            }

            $paymobOrderId = $orderResponse->json()['id'];

            $billing = [
                "apartment" => "123",
                "first_name" => $user->name,
                "last_name" => "غير محدد",
                "street" => 'لا يوجد عنوان',
                "building" => "456",
                "phone_number" => '011111111',
                "city" => 'غير محدد',
                "country" => "EG",
                "email" => $user->email,
                "floor" => "1",
                "state" => 'غير محدد',
                "postal_code" => "12345",
                "shipping_method" => "PKG"
            ];

            $integrationId = $this->cardId;

            $paymentKeyResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $authToken,
                'Content-Type' => 'application/json',
                ])->post("{$this->baseUrl}/api/acceptance/payment_keys", [
                    'auth_token' => $authToken,
                    'amount_cents' => (int)($course->price * 100), 
                    'expiration' => 3600,
                    'order_id' => $paymobOrderId,
                    'billing_data' => $billing,
                    'currency' => 'EGP',
                    'integration_id' => $integrationId,
                ]);

            $coursePayment = Payment::updateOrCreate(
    ['user_id' => auth()->user()->id, 'course_id' => $course->id], 
    [
        'price' => 0,
        'payment_id' => $paymobOrderId,
        'payment_status' => 'pending',
    ]
);

                if (!$paymentKeyResponse->successful()) {
                    Log::error('Paymob Payment Key Error:', $paymentKeyResponse->json());

                    throw new InsuranceNotFoundException(
                        __('فشل في إنشاء مفتاح الدفع', [], request()->header('Accept-Language')),
                        403
                    );
                }

                $paymentKey = $paymentKeyResponse->json()['token'];

                $iframeId = env('PAYMOB_IFRAME_ID');

                // dd($iframeId);
                return [
                    'payment_id' => $paymobOrderId,
                    'total_price_after_discount' => $course->price,
                    'redirect_url' => "https://accept.paymob.com/api/acceptance/iframes/{$iframeId}?payment_token={$paymentKey}&amount={$course->price}",
                ];
            } elseif($course->type == 'free' || ($paymentCoursePaid && $paymentCoursePaid->payment_status == 'paid')) {
                $course = Course::findOrFail($id);
            return $this->okResponse(new CourseDailtsResource($course), __('Course Dailts Successfully', [], request()->header('Accept-language')));

            }
        }




    public function remdonCourse()
    {
        return $this->course->where('status',1)->inRandomOrder()->paginate();
    }

    public function joint_course()
    {
        return $this->course->where('status',1)->where('type','free')->inRandomOrder()->paginate();
    }
    // public function index()
    // {
    //     $courses = $this->course->where('status',1)
    //     ->where(function ($query) {
    //         $query->where('grade_id', auth()->user()->grade_id)
    //               ->orWhereNull('grade_id');
    //     })
    //     ->where(function ($query) {
    //         $query->where('stage_id', auth()->user()->stage_id)
    //               ->orWhereNull('stage_id');
    //     })
    //     ->paginate();

    //         return $courses;
    // }
    
public function index()
{
    $user = auth()->user();

    $courses = $this->course->where('status', 1)
        ->where(function ($query) use ($user) {
            $query->where('grade_id', $user->grade_id)
                  ->orWhereNull('grade_id'); // يعني الكورس مش مربوط بـ grade محدد
        })
        ->where(function ($query) use ($user) {
            $query->where('stage_id', $user->stage_id)
                  ->orWhereNull('stage_id'); // يعني الكورس مش مربوط بـ stage محدد
        })
        ->paginate();

    return $courses;
}



}
