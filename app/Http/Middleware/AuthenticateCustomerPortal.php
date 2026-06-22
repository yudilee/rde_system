<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Customer;

class AuthenticateCustomerPortal
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('portal_customer_code')) {
            return redirect()->route('portal.login');
        }

        $customer = Customer::where('customer_code', $request->session()->get('portal_customer_code'))->first();
        if (!$customer) {
            $request->session()->forget('portal_customer_code');
            return redirect()->route('portal.login');
        }

        $request->attributes->set('customer', $customer);
        view()->share('portalCustomer', $customer);

        return $next($request);
    }
}
