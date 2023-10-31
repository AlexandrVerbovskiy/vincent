<?php

namespace App\Models;

use App\Http\Requests\SaleOrder\UpdateRequest;
use App\Models\Parties\Party;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Requests\SaleOrder\StoreRequest;

class BillOfLadingInstruction extends Model
{
    use HasFactory;

    protected $table = 'bl_instructions';

    protected $fillable = [
        'hs_code',
        'description',
        'shipper_id',
        'consignee_id',
        'notify_party_id',
    ];

    public static function firstOrCreate(StoreRequest|UpdateRequest $request): BillOfLadingInstruction | null
    {
        $data = $request->validated('bl_instructions');

        if ($request->validated('bl_instructions')){
            $model = [
                'hs_code' => $request->validated('bl_instructions.hs_code'),
                'description' => $request->validated('bl_instructions.description'),
                'shipper_id' => $request->validated('bl_instructions.shipper.id'),
                'consignee_id' => $request->validated('bl_instructions.consignee.id'),
                'notify_party_id' => $request->validated('bl_instructions.notify_party.id'),
            ];

            if (array_key_exists('id',$data)){
                $billOfLadingInstruction = BillOfLadingInstruction::find($data['id']);
                $billOfLadingInstruction->update($model);
                $billOfLadingInstruction->contractTerms()->detach();
            }else{
                $billOfLadingInstruction = BillOfLadingInstruction::create($model);
            }

            if ($request->filled('contract_terms')){
                foreach ($request->validated('contract_terms') as $contractTerm) {
                    $billOfLadingInstruction->contractTerms()->attach($contractTerm['id']);
                }
            }

            $billOfLadingInstruction->save();

            return $billOfLadingInstruction;
        }

        return null;
    }

    public function contractTerms()
    {
        return $this->belongsToMany(ContractTerm::class, 'bl_instruction_contract_term', 'bl_instruction_id', 'contract_term_id');
    }

    public function shipper()
    {
        return $this->belongsTo(Party::class);
    }

    public function notifyParty()
    {
        return $this->belongsTo(Party::class);
    }

    public function consignee()
    {
        return $this->belongsTo(Party::class);
    }
}
