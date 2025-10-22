<?php

namespace App\Http\Controllers;

use App\Models\Account;
use Illuminate\Http\Request;
use App\Http\Requests\StoreAccountRequest;
use App\Http\Requests\UpdateAccountRequest;
use App\Traits\ApiResponseTrait;
use App\Http\Resources\AccountResource;

class AccountController extends Controller
{
    use ApiResponseTrait;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Account::query();

        // Filtering
        if ($request->has('filter_field') && $request->has('filter_value')) {
            $query->where($request->filter_field, 'like', '%' . $request->filter_value . '%');
        }

        // Sorting
        if ($request->has('sort_by')) {
            $query->orderBy($request->sort_by, $request->get('sort_order', 'asc'));
        }

        // Pagination
        $perPage = $request->get('per_page', 10);
        $accounts = $query->paginate($perPage);

        return $this->successResponse(AccountResource::collection($accounts), operation: 'index');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAccountRequest $request)
    {
        $validatedData = $request->validated();

        $clientData = $validatedData['client'] ?? [];
        unset($validatedData['client']);

        $accountData = array_merge($validatedData, [
            'numero_compte' => 'ACC' . \Illuminate\Support\Str::random(7), // Generate a unique account number
            'titulaire' => $clientData['titulaire'] ?? null,
            'email' => $clientData['email'] ?? null,
            'telephone' => $clientData['telephone'] ?? null,
            'adresse' => $clientData['adresse'] ?? null,
            'client_id' => $clientData['id'] ?? null,
            'date_creation' => now(),
            'statut' => 'actif', // Default status
            'derniere_modification' => now(),
            'version' => 1,
        ]);

        $accountData = array_merge($accountData, $validatedData);

        $account = Account::create($accountData);
        return $this->successResponse(new AccountResource($account), operation: 'store', code: 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Account $account)
    {
        return $this->successResponse(new AccountResource($account), operation: 'show');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateAccountRequest $request, Account $account)
    {
        $validatedData = $request->validated();

        $clientData = $validatedData['client'] ?? [];
        unset($validatedData['client']);

        $updateData = array_merge($validatedData, [
            'derniere_modification' => now(),
            'version' => $account->version + 1,
        ]);

        if (isset($clientData['titulaire'])) {
            $updateData['titulaire'] = $clientData['titulaire'];
        }
        if (isset($clientData['email'])) {
            $updateData['email'] = $clientData['email'];
        }
        if (isset($clientData['telephone'])) {
            $updateData['telephone'] = $clientData['telephone'];
        }
        if (isset($clientData['adresse'])) {
            $updateData['adresse'] = $clientData['adresse'];
        }
        if (isset($clientData['id'])) {
            $updateData['client_id'] = $clientData['id'];
        }

        $account->update($updateData);
        return $this->successResponse(new AccountResource($account), operation: 'update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Account $account)
    {
        $account->delete();
        return $this->successResponse(null, operation: 'destroy', code: 204);
    }
}
