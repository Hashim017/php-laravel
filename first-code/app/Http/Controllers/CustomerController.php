<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;


class CustomerController extends Controller
{
    public function index()
    {
        $url = url("/customers");
        $button = "Register";
        $title = "Customer Registration";
        $data = compact("url", "title", "button");
        return view("/layouts/customerregistration", $data);
    }

    public function register(Request $request)
    {
        // formatted_print($request->all());
        // die;
        $request->validate([
            "name" => "required",
            "email" => "required|email",
            "phone" => "nullable|string",
            "address" => "nullable|string",
            "city" => "nullable|string",
            "state" => "nullable|string",
            "password" => "required",
            "gender" => "required|in:M,F,O",
            "birth_date" => "nullable|date",
        ]);

        $customer = new Customer();
        $customer->customer_name = $request['name'];
        $customer->email = $request['email'];
        $customer->phone = $request['phone'];
        $customer->address = $request['address'];
        $customer->city = $request['city'];
        $customer->state = $request['state'];
        $customer->password = md5($request['password']);
        $customer->gender = $request['gender'];
        $customer->birth_date = $request['birth_date'];
        $customer->save();

        return redirect("/customers/view");
    }

    public function view()
    {
        $customers = Customer::all();
        $data = compact("customers");
        return view("/layouts/viewcustomer", $data);
    }

    public function delete($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->delete();

        return redirect()->back();
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        $button = "Update";
        $title = "Update Customer";
        $url = url("/customers/update/{$id}");
        $data = compact("customer", "url", "title", "button");
        return view("/layouts/customerregistration", $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            "name" => "required",
            "email" => "required",
            "phone" => "nullable|string",
            "address" => "nullable|string",
            "city" => "nullable|string",
            "state" => "nullable|string",
            "password" => "required",   
        ]);

        $customer = Customer::findOrFail($id);
        $customer->customer_name = $request['name'];
        $customer->email = $request['email'];
        $customer->phone = $request['phone'];
        $customer->address = $request['address'];
        $customer->city = $request['city'];
        $customer->state = $request['state'];
        $customer->gender = $request['gender'];
        $customer->birth_date = $request['birth_date'];
        $customer->save();

        return redirect("/customers/view");
    }

    public function trash()
    {
        $customers = Customer::onlyTrashed()->get();
        $data = compact("customers");
        return view("/trashcustomer", $data);
    }

    public function restore($id)
    {
        $customer = Customer::onlyTrashed()->findOrFail($id);
        $customer->restore();

        return redirect()->back();
    }

    public function forceDelete($id)
    {
        $customer = Customer::onlyTrashed()->findOrFail($id);
        $customer->forceDelete();

        return redirect()->back();
    }
}