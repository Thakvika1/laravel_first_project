<?php

namespace App\Http\Controllers\Backends;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
// use DB;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function customer()
    {
        // select all
        // $customers = DB::table('customers')->get();

        $customers = DB::table('customers')
            ->leftJoin('customer_types', 'customers.customer_type_id', '=', 'customer_types.id')
            ->select('customers.*', 'customer_types.name as customer_type_name')
            ->paginate(10);

        // dd($customers);

        // insert
        // for ($i = 1; $i < 50; $i++) {
        //     DB::table('customers')->insert([
        //         'name' => 'customer ' . $i,
        //         'phone' => rand(100000000, 999999999),
        //         'address' => 'address' . $i,
        //     ]);
        // }


        // update
        // DB::table('customers')->where('id', 1)->update([
        //     'name' => 'customer 1',
        //     'phone' => '0987782783',
        //     'address' => 'address 1'
        // ]);

        // delete 
        // DB::table('customers')->where('id', 4)->delete();
        // DB::table('customers')->truncate();


        return view('backends.customers.index', [
            'customers' => $customers
        ]);
    }
}
