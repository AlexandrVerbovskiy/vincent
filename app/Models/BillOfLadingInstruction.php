<?php

namespace App\Models;

use App\Models\Parties\Party;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    public static function firstOrCreate(array|null $data, array|null $contractTerms): BillOfLadingInstruction | null
    {
        if ($data){
            $model = [
                'hs_code' => $data['hs_code'] ?: null,
                'description' => $data['description'] ?: null,
                'shipper_id' => $data['shipper'] ? $data['shipper']['id'] : null,
                'consignee_id' => $data['consignee'] ? $data['consignee']['id'] : null,
                'notify_party_id' => $data['notify_party'] ? $data['notify_party']['id'] : null,
            ];

            if (array_key_exists('id',$data)){
                $billOfLadingInstruction = BillOfLadingInstruction::find($data['id']);
                $billOfLadingInstruction->update($model);
                $billOfLadingInstruction->contractTerms()->detach();
            }else{
                $billOfLadingInstruction = BillOfLadingInstruction::create($model);
            }

            if ($contractTerms){
                foreach ($contractTerms as $contractTerm) {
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
