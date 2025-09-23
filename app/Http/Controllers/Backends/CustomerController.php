<?php

namespace App\Http\Controllers\Backends;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
// use DB;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function customer(Request $request)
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

        $customer_types = DB::table('customer_types')->get();

        $customer = null;
        if ($request->has('id')) {
            $customer = DB::table('customers')->find($request->get('id'));
        }

        return view('backends.customers.index', [
            'customers' => $customers,
            'customer_types' => $customer_types,
            'customer' => $customer
        ]);
    }


    // edit user 
    // public function update(Request $request)
    // {
    //     // dd($request->all());
    //     $update = DB::table('customers')->where('id', $request->id)->update([
    //         'customer_type_id' => $request->customer_type_id,
    //         'full_name' => $request->full_name,
    //         'phone' => $request->phone,
    //         'email' => $request->email,
    //         'address' => $request->address,
    //     ]);

    //     return redirect()->route('customer.index')->with('success', 'Customer updated successfully.');
    // }


    // insert customer
    public function create(Request $request)
    {
        // dd($request->except('_token'));

        try {
            $i = DB::table('customers')->insert($request->except('_token'));
            if ($i) {
                return redirect()->route('customer.index')->with('success', 'Customer created successfully.');
            }
            return redirect()->route('customer.index')->with('error', 'Create failed');
        } catch (\Throwable $th) {
            return redirect()->route('customer.index')->with('error', 'Create failed' . $th->getMessage());
        }
    }


    public function update(Request $request, $id)
    {
        // dd($request->except('_token'));

        try {
            $u = DB::table('customers')->where('id', $id)->update($request->except('_token'));
            if ($u) {
                return redirect()->route('customer.index')->with('success', 'Customer created successfully.');
            }
            return redirect()->route('customer.index')->with('error', 'Create failed');
        } catch (\Throwable $th) {
            return redirect()->route('customer.index')->with('error', 'Create failed' . $th->getMessage());
        }
    }

    // delete customer
    public function delete(Request $request, $id)
    {
        $d = DB::table('customers')->where('id', $id)->delete();

        return redirect()->route('customer.index')->with('success', 'Customer deleted successfully.');
    }
}
