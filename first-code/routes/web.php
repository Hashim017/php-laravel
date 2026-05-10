<?php

use Illuminate\Support\Facades\Route;
use illuminate\Http\Request;
use App\Http\Controllers\DemoController;
use App\Http\Controllers\SingleActionController;
use App\Http\Controllers\ResourcesController;
use App\Http\Controllers\UserRegisterController;
use App\Http\Controllers\CustomerController;
use App\Models\Customer;

route::get('/', [DemoController::class, 'index']);
route::get('/courses', SingleActionController::class);
route::get('/about', [DemoController::class, 'about']);
route::resource('/resource', ResourcesController::class);

route::get('/customers', [CustomerController::class, 'index']);
route::post('/customers', [CustomerController::class, 'register'])->name('customer.register');
route::get('/customers/view', [CustomerController::class, 'view'])->name('customer.view');
route::get('/customers/delete/{id}', [CustomerController::class, 'delete'])->name('customer.delete');
route::get('/customers/edit/{id}', [CustomerController::class, 'edit'])->name('customer.edit');
route::post('/customers/update/{id}', [CustomerController::class, 'update'])->name('customer.update');
route::get('/customers/trash', [CustomerController::class, 'trash'])->name('customer.trash');
route::get('/customers/restore/{id}', [CustomerController::class, 'restore'])->name('customer.restore');
route::get('/customers/force-delete/{id}', [CustomerController::class, 'forceDelete'])->name('customer.force-delete');


route::get('/all-sessions', function() {
    $sessions = session()->all();
    formatted_print($sessions);
    die;
});

route::get('/set-session', function(Request $request) {
    $request->session()->put('customer_id', '123');
    $request->session()->put('customer_name', 'Hashim');
    return redirect("/all-sessions");
});

route::get('/destroy-session', function(Request $request) {
    session()->forget(['customer_id', 'customer_name']);
    return redirect("/all-sessions");
});