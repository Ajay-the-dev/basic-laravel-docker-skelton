<?php

namespace App\Http\Controllers\Api\v1;
use App\Models\taxRate;
use Illuminate\Http\Request;
use App\Http\services\v1\TaxRateService;
use App\Http\Controllers\Controller;

class TaxRateController extends Controller
{
    
    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request, TaxRateService $taxRateService)
    {
        try {
            $taxRate = $taxRateService->createTaxRate($request->all());
            return response()->json($taxRate, 201);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 404);
        }
    }

    

    /**
     * Display the specified resource.
     */
    public function show(Request $request, TaxRateService $taxRateService)
    {
        try {
            $taxRate = $taxRateService->getTaxRateByLabel($request->tax_label);
            if (!$taxRate) {
                return response()->json(['message' => 'Tax rate not found'], 404);
            }
            return response()->json($taxRate, 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, TaxRateService $taxRateService)
    {
        try {
            $taxRate = $taxRateService->updateTaxRate($request->all());
            return response()->json($taxRate, 200);
        } catch (\Throwable $th) {
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, TaxRateService $taxRateService)
    {
        try {
            $taxRateService->deleteTaxRate($request->all());
            return response()->json(['message' => 'Tax rate deleted successfully'], 200);
        } catch (\Throwable $th) {  
            return response()->json(['message' => $th->getMessage()], 500);
        }
    }
}
