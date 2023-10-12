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
