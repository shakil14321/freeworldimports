<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Auth;
use Carbon\Carbon;
use Session;
use DB;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{

    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->input();
            if (Auth::attempt(['email' => $data['email'], 'password' => $data['password']])) {
                $group_id = Auth::user()->group_id;
                if ($group_id < 6)
                    return redirect('/dashboard');
                else
                    return redirect('/user-login');
            } else {
                return redirect('/admin-login')->with('error', 'Invalid User Or Password');
            }
        }
        return view('admin.login');
    }
    public function logout()
    {
        Session::flush();
        return redirect('/admin-login')->with('success', 'Logged Out Successfully');
    }
    public function dashboard()
    {
        $group_id = Auth::user()->group_id;
        $user_id = Auth::user()->id;

        if ($group_id == 6) return redirect('/user-login');

        $totalUser = User::count();
        $counter = DB::table('visitor_counter')->where('id', 1)->first() ?: (object) [
            'counter' => 0,
            'today_counter' => 0,
        ];
        $entrepreneur = DB::table('users')->where('group_id', 5)->count();
        $supplier = DB::table('users')->where('group_id', 4)->count();
        $unique_visitors = DB::table('visitors')->count();
        $today_visitors = DB::table('visitors')
            ->whereDate($this->visitorDateColumn(), Carbon::today())
            ->count();
        $todayVisitorsByCountry = $this->visitorsByCountry(Carbon::today());
        $totalVisitorsByCountry = $this->visitorsByCountry();

        return view('admin.dashboard', compact(
            'totalUser',
            'counter',
            'entrepreneur',
            'supplier',
            'unique_visitors',
            'today_visitors',
            'todayVisitorsByCountry',
            'totalVisitorsByCountry'
        ));
    }

    private function visitorDateColumn(): string
    {
        return Schema::hasColumn('visitors', 'visited_on') ? 'visited_on' : 'created_at';
    }

    private function visitorsByCountry(?Carbon $date = null)
    {
        $normalizedVisitors = DB::table('visitors')
            ->selectRaw("COALESCE(NULLIF(country, ''), 'Unknown') as normalized_country")
            ->selectRaw("LOWER(NULLIF(iso_code, '')) as normalized_iso_code")
            ->when($date, function ($query) use ($date) {
                $query->whereDate($this->visitorDateColumn(), $date);
            });

        return DB::query()
            ->fromSub($normalizedVisitors, 'visitor_countries')
            ->selectRaw('normalized_country as country')
            ->selectRaw('normalized_iso_code as iso_code')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('normalized_country', 'normalized_iso_code')
            ->orderBy('total', 'DESC')
            ->get();
    }
    public function ManageSales()
    {

        if (isset($_GET['verification']) && isset($_GET['_token'])) {
            $id = $request->id;
            $token = DB::table('orders')->where('id', $id)->select('order_verification')->first();
            if ($request->_token == $token->order_verification) {
                DB::table('orders')->where('id', $id)->update([
                    'status' => 2,
                    'order_verification' => Carbon::now(),
                ]);
                return 'Thank  you for your order';
            }
            return 'Your Order is Not Submited Please Login first';
        }

        if (isset($_GET['action'])) {
            if ($_GET['action'] == 'process') {
                $id = $request->id;
                $token_key = str_random(150);

                DB::table('orders')->where('id', $id)->update([
                    'status' => 3,
                    'order_verification' => $token_key,
                ]);


                $user = User::findOrFail($id);

                $data = array(
                    'name'      =>  $user->first_name . ' ' . $user->first_name,
                    'email'     => $user->email,
                    'message'    => 'Your Shipping is on Processing',
                    'token'     => $token_key,
                    'id'      => $user->id,
                );

                Mail::to('sumonahmed123@gmail.com')->send(new ShippingMail($data));

                return redirect('pages/verification-status')->with('message', "Thanks you operation completed!");
            } elseif ($_GET['action'] == 'deliver') {
                $id = $request->id;

                DB::table('orders')->where('id', $id)->update(['status' => 2]);

                return redirect('pages/shipping-delivered')->with('message', "Thanks you operation completed!");
            }
        }

        $orders = DB::table('orders')
            ->join('users', 'orders.user_id', '=', 'users.id')
            ->select('orders.*', 'users.first_name', 'users.last_name', 'users.cell_phone')
            ->orderBy('orders.id', 'DESC')->paginate(10);

        return view('admin.pages.order.viewOrder', compact('orders'));
    }
}
