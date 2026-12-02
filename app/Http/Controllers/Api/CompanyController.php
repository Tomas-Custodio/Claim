<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller {

    public function index()
    {
        $companies = Company::all();
        return response()->json(['companies' => $companies]);
    }

    public function show(int $id)
    {
        $company = Company::findOrFail($id);
        return response()->json(['company' => $company]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([

            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'logo' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'description' => 'nullable|string',
            'user_id' => 'required|exists:users,id',

        ]);

        $company = $request->user()->companies()->create($validatedData);
        
        return response()->json(['company' => $company], 201);
    }
    
    public function update(Request $request, $id)
    {
        $company = Company::findOrFail($id);

        $validatedData = $request->validate([

            'name' => 'sometimes|required|string|max:255',
            'address' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'logo' => 'nullable|string|max:255',
            'website' => 'nullable|url|max:255',
            'description' => 'nullable|string',
        ]);

        $company->update($validatedData);
        return response()->json(['company' => $company]);
    }

    public function destroy($id)
    {
        $company = Company::findOrFail($id);
        $company->delete();
        return response()->json(['message' => 'Company deleted successfully.']);
    }

    public function getCompaniesByUserId($userId)
    {
        $companies = Company::where('user_id', $userId)->get();
        return response()->json(['companies' => $companies]);
    }

   
}