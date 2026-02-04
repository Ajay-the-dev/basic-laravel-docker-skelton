<?php

namespace App\Http\services\v1;

use App\Models\foodCategory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use App\Exceptions\TaxServiceException;
use App\Models\taxRate;

class TaxRateService
{
    public function createTaxRate(array $data)
    {
        try {
                $validator = Validator::make($data,[
                    'tax_label' => 'required|string|max:255',
                    'tax_rate' => 'required|numeric|min:0'
                ]);

                if($validator->fails())
                {
                    throw new TaxServiceException("Validation failed.", 422);
                }
                else {
                    $taxRate = TaxRate::create([
                        'tax_label' => $data['tax_label'],
                        'tax_rate' => $data['tax_rate']
                    ]);
                    return $taxRate;
                }
        } catch (\Throwable $th) {
            throw new TaxServiceException("Error while saving new tax rate.", 500);
        }
    }

    public function getTaxRateByLabel(string $taxLabel)
    {
        return taxRate::where('tax_label', $taxLabel)->first();
    }

    public function updateTaxRate(array $data)
    {
        try {

                $taxRate = $this->getTaxRateByLabel($data['tax_label']);
                if (!$taxRate) {
                    throw new TaxServiceException("Tax rate not found.", 404);
                }


                $validator = Validator::make($data,[
                        'tax_label' => 'required|string|max:255',
                        'tax_rate' => 'required|numeric|min:0'
                    ]);

                if($validator->fails())
                {
                    throw new TaxServiceException("Validation failed.", 422);
                }
                else {
                    $taxRate->update([
                        'tax_label' => $data['tax_label'],
                        'tax_rate' => $data['tax_rate']
                    ]);
                    return $taxRate;
                }
        } catch (\Throwable $th) {
            throw new TaxServiceException("Error while updating tax rate.", 500);
        }
    }

    public function deleteTaxRate(array $data)
    {
        try {
            $taxRate = $this->getTaxRateByLabel($data['tax_label']);
            if (!$taxRate) {
                throw new TaxServiceException("Tax rate not found.", 404);
            }
            $taxRate->delete();
            return true;
        } catch (\Throwable $th) {
            throw new TaxServiceException("Error while deleting tax rate: " . $th->getMessage(), 500);
        }
    }
}