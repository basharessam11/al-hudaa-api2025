<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\BlogComment;
use App\Models\Booking;
use App\Models\Card;
use App\Models\Cart;
use App\Models\Courses;
use App\Models\Courses_Item;
use App\Models\Courses_Review;
use App\Models\Courses_Time;
use App\Models\Faq;
use App\Models\Order;
use App\Models\Product;
use App\Models\Rateing;
use App\Models\Review;
use App\Models\Service;
use App\Models\Slider;
use App\Models\Story;
use App\Models\SuccessStory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Torann\GeoIP\Facades\GeoIP;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */

    public function home()
    {
/////////////////////////////////USD/////////////////////////////////////
// إجمالي حجز الشهر الحالي
$month_booking = Booking::whereMonth('created_at', now()->month)->sum('total');
// إجمالي طلبات الشهر الحالي
$month_order = Order::whereMonth('created_at', now()->month)->sum('total');
// الإجمالي الكلي للشهر الحالي
$total = $month_booking + $month_order;
/////////////////////////////////USD/////////////////////////////////////


/////////////////////////////////Egp/////////////////////////////////////
// إجمالي حجز الشهر الحالي
$month_bookingEGP = Booking::whereMonth('created_at', now()->month)->sum('total');
// إجمالي طلبات الشهر الحالي
$month_orderEGP = Order::whereMonth('created_at', now()->month)->sum('total');
// الإجمالي الكلي للشهر الحالي
$totalEGP = $month_bookingEGP + $month_orderEGP;
/////////////////////////////////Egp/////////////////////////////////////










// إجمالي حجز الشهر السابق
$month_booking_last = Booking::whereMonth('created_at', now()->startOfMonth()->subMonth()->month)->sum('total');
// إجمالي طلبات الشهر السابق
$month_order_last = Order::whereMonth('created_at', now()->startOfMonth()->subMonth()->month)->sum('total');
// الإجمالي الكلي للشهر السابق
$last_total = $month_booking_last + $month_order_last;


// حساب التغير في الطلبات بين الشهر الحالي والشهر السابق
$avg_order = ($month_order_last > 0) ? (($month_order - $month_order_last) / $month_order_last) * 100 : 0;
// حساب التغير في الحجوزات بين الشهر الحالي والشهر السابق
$avg_booking = ($month_booking_last > 0) ? (($month_booking - $month_booking_last) / $month_booking_last) * 100 : 0;

// حساب التغير الكلي بين الشهر الحالي والشهر السابق
$avg = ($last_total > 0) ? (($total - $last_total) / $last_total) * 100 : 0;


// عدد الطلبات في الشهر الحالي
$count_order = count(Order::whereMonth('created_at', now()->month)->get());
// عدد الحجوزات في الشهر الحالي
$count_booking = count(Booking::whereMonth('created_at', now()->month)->get());


// عدد الطلبات في الشهر السابق
$count_order_last = Order::whereMonth('created_at', now()->startOfMonth()->subMonth()->month)->count();
// عدد الحجوزات في الشهر السابق
$count_booking_last = Booking::whereMonth('created_at', now()->startOfMonth()->subMonth()->month)->count();

// حساب التغير في عدد الطلبات بين الشهر الحالي والشهر السابق
$avg_count_order = ($count_order_last > 0) ? (($count_order - $count_order_last) / $count_order_last) * 100 : 0;
// حساب التغير في عدد الحجوزات بين الشهر الحالي والشهر السابق
$avg_count_booking = ($month_booking_last > 0) ? (($month_booking - $month_booking_last) / $month_booking_last) * 100 : 0;


// إجمالي المبيعات لكل شهر في السنة الحالية
$totals = [];
for ($month = 1; $month <= 12; $month++) {
    // جمع إجمالي الطلبات والحجوزات لكل شهر
    $total1 = Order::whereMonth('created_at', $month)->whereYear('created_at', now()->year)->sum('total')
           + Booking::whereMonth('created_at', $month)->whereYear('created_at', now()->year)->sum('total');
    $totals[] = $total1;
}


// إجمالي المبيعات لكل شهر في السنة الماضية
$totals3 = [];
for ($month = 1; $month <= 12; $month++) {
    // جمع إجمالي الطلبات والحجوزات لكل شهر في السنة الماضية
    $total3 = Order::whereMonth('created_at', $month)

                   ->whereYear('created_at', now()->year) // السنة السابقة
                   ->count(); //;
    $totals3[] = $total3;
}



// إجمالي المبيعات لكل شهر في السنة الماضية
$totals2 = [];
for ($month = 1; $month <= 12; $month++) {
    // جمع إجمالي الطلبات والحجوزات لكل شهر في السنة الماضية
    $total2 = Order::whereMonth('created_at', $month)

                   ->whereYear('created_at', now()->subYear()->year) // السنة السابقة
                   ->count(); //;
    $totals2[] = $total2;
}

// إجمالي الطلبات للسنة الحالية
$total_order_year = Order::whereYear('created_at', now()->year)->sum('total');
// إجمالي الطلبات للسنة الماضية
$total_order_last_year = Order::whereYear('created_at', now()->subYear()->year)->sum('total');

// إجمالي الحجوزات للسنة الحالية
$total_booking_year = Booking::whereYear('created_at', now()->year)->sum('total');
// إجمالي الحجوزات للسنة الماضية
$total_booking_last_year = Booking::whereYear('created_at', now()->subYear()->year)->sum('total');

// حساب التغير في الحجوزات بين السنة الحالية والسنة الماضية
$avg_booking_year = ($total_booking_last_year > 0) ? (($total_booking_year - $total_booking_last_year) / $total_booking_last_year) * 100 : 0;

// جلب آخر 6 طلبات
$orders = Order::orderBy('id', 'desc')->take(6)->whereYear('created_at', now()->year)->get();
// جلب آخر 6 حجوزات
$bookings = Booking::orderBy('id', 'desc')->take(3)->whereYear('created_at', now()->year)->get();


// إجمالي الحجوزات للسنة الحالية حسب العدد
$total_booking_year_count = Booking::whereYear('created_at', now()->year)->count();
// إجمالي الحجوزات للسنة الماضية حسب العدد
$total_booking_last_year_count = Booking::whereYear('created_at', now()->subYear()->year)->count();

// حساب التغير في عدد الحجوزات بين السنة الحالية والسنة الماضية
$avg_count_booking_year = ($total_booking_last_year_count > 0) ? (($total_booking_year_count - $total_booking_last_year_count) / $total_booking_last_year_count) * 100 : 0;


// جلب الشهر الذي يحتوي على أكبر إجمالي حجوزات للسنة الحالية
$max_month_booking = Booking::selectRaw('SUM(total) as total_sum, MONTH(created_at) as month')
    ->whereYear('created_at', now()->year)

    ->groupBy('month')
    ->orderByDesc('total_sum')
    ->limit(1)
    ->pluck('total_sum')
    ->first();

// جلب الشهر الذي يحتوي على أكبر إجمالي طلبات للسنة الحالية
$max_month_order = Order::selectRaw('SUM(total) as total_sum, MONTH(created_at) as month')
    ->whereYear('created_at', now()->year)

    ->groupBy('month')
    ->orderByDesc('total_sum')
    ->limit(1)
    ->pluck('total_sum')
    ->first();

// جمع أكبر إجمالي حجوزات وطلبات للشهر الحالي
$max_total = $max_month_booking + $max_month_order;


$max_month_order_count = Order::selectRaw('COUNT(*) as order_count, MONTH(created_at) as month')

    ->whereYear('created_at', now()->year)  // تحديد السنة الحالية
    ->groupBy('month')  // تجميع الطلبات حسب الشهر
    ->orderByDesc('order_count')  // ترتيبهم حسب العدد من الأكبر إلى الأصغر
    ->limit(1)  // جلب الشهر الأول الذي يحتوي على أكبر عدد من الطلبات
    ->pluck('order_count')  // إرجاع أكبر عدد من الطلبات
    ->first();


// إجمالي السنة الحالية (مجموع الطلبات والحجوزات لكل شهر)
$totalsCurrentYear = [];
for ($month = 1; $month <= 12; $month++) {
    $totalCurrentMonth =   Booking::whereMonth('created_at', $month)

                ->whereYear('created_at', now()->year)
                ->sum('total');
    $totalsCurrentYear[] = $totalCurrentMonth;
}

// إجمالي السنة الماضية (مجموع الطلبات والحجوزات لكل شهر)
$totalsLastYear = [];
for ($month = 1; $month <= 12; $month++) {
    $totalLastMonth =  Booking::whereMonth('created_at', $month)

                ->whereYear('created_at', now()->subYear()->year)
                ->sum('total');
    $totalsLastYear[] = $totalLastMonth;
}



// إرجاع جميع القيم إلى الـ view
return view('admin.index', get_defined_vars());


    }








}
