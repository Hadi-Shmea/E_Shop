<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Http\Traits\GeneralTrait;
use Termwind\Components\Dd;

class UserController extends Controller
{
    use GeneralTrait;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }
    public function index_customers()
    {
        $primaryAddressIds = DB::table('addresses')
            ->select('user_id', DB::raw('MAX(id) as address_id'))
            ->where('is_default', true)
            ->whereNull('deleted_at')
            ->groupBy('user_id');

        $customers = DB::table('users')
            ->join('orders', function ($join) {
                $join->on('users.id', '=', 'orders.user_id')
                    ->whereNull('orders.deleted_at');
            })
            ->leftJoinSub($primaryAddressIds, 'primary_address_ids', function ($join) {
                $join->on('users.id', '=', 'primary_address_ids.user_id');
            })
            ->leftJoin('addresses as primary_address', function ($join) {
                $join->on('primary_address.id', '=', 'primary_address_ids.address_id')
                    ->whereNull('primary_address.deleted_at');
            })
            ->select(
                'users.id',
                'users.name',
                'users.email',
                'users.phone',
                DB::raw("CONCAT_WS(', ', NULLIF(primary_address.address_line_1, ''), NULLIF(primary_address.address_line_2, ''), NULLIF(primary_address.city, ''), NULLIF(primary_address.state, ''), NULLIF(primary_address.postal_code, ''), NULLIF(primary_address.country, '')) as address"),
                DB::raw('COALESCE(SUM(orders.total), 0) as purchases'),
                DB::raw('COUNT(orders.id) as orderQnt')
            )
            ->where('users.role', 'customer')
            ->whereNull('users.deleted_at')
            ->groupBy(
                'users.id',
                'users.name',
                'users.email',
                'users.phone',
                'primary_address.address_line_1',
                'primary_address.address_line_2',
                'primary_address.city',
                'primary_address.state',
                'primary_address.postal_code',
                'primary_address.country'
            )
            ->orderBy('Purchases')
            ->paginate(10)
            ->withQueryString();

        return $customers;
    }
    public function show_customers(Request $request)
    {
        $searching_type = $request->input('search');

        try {
            $user = User::where('id', $searching_type)
                ->orWhere('name', $searching_type)
                ->first();

            if ($user && $user->role === 'customer') {
                $customer = DB::table('users')
                    ->rightJoin('orders', 'users.id', '=', 'orders.user_id')
                    ->where('users.id', $user->id)
                    ->orWhere('users.name', $user->name)
                    ->select(
                        'users.id',
                        'users.name',
                        'users.email',
                        'users.address',
                        'users.phone',
                        DB::raw('COALESCE(SUM(orders.total), 0) as purchases'),
                        DB::raw('COUNT(orders.id) as orderQnt')
                    )
                    ->groupBy('users.id')
                    ->get();
                return $customer;
            } else {
                return $this->notFoundResponse('User not found');
            }
        } catch (\Exception $e) {
            return $this->apiResponse(null, false, $e->getMessage(), 400);
        }
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
