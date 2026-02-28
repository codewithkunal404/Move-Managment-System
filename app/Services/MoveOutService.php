<?php

namespace App\Services;

use App\Models\{MoveOutRequest, TenancyAgreement, DamageItem, MoveOutActivity, Unit, Tenant};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MoveOutService
{
    /**
     * STEP 1 — Tenant submits move-out request
     */
    public function submitRequest(array $data): MoveOutRequest
    {
        return DB::transaction(function () use ($data) {
            $agreement = TenancyAgreement::findOrFail($data['agreement_id']);

            $moveOut = MoveOutRequest::create([
                'tenant_id'               => $agreement->tenant_id,
                'unit_id'                 => $agreement->unit_id,
                'agreement_id'            => $agreement->id,
                'requested_move_out_date' => $data['move_out_date'],
                'reason'                  => $data['reason'] ?? null,
                'status'                  => MoveOutRequest::STATUS_PENDING,
            ]);

            $this->log($moveOut, 'request_submitted', 'Tenant submitted move-out request');

            // Notify caretaker / manager (dispatch notification/event here)
            // event(new MoveOutRequestSubmitted($moveOut));

            return $moveOut;
        });
    }

    /**
     * STEP 2 — Caretaker schedules inspection
     */
    public function scheduleInspection(MoveOutRequest $moveOut): MoveOutRequest
    {
        $moveOut->update(['status' => MoveOutRequest::STATUS_INSPECTION_SCHEDULED]);
        $this->log($moveOut, 'inspection_scheduled', 'Inspection scheduled by caretaker');
        return $moveOut;
    }

    /**
     * STEP 3 — Caretaker submits inspection result
     */
    public function submitInspection(MoveOutRequest $moveOut, array $data): MoveOutRequest
    {
        return DB::transaction(function () use ($moveOut, $data) {
            $moveOut->update([
                'status'            => MoveOutRequest::STATUS_INSPECTION_DONE,
                'inspected_by'      => Auth::id(),
                'inspected_at'      => now(),
                'inspection_result' => $data['result'],       // 'ok' | 'damages_found'
                'inspection_notes'  => $data['notes'] ?? null,
            ]);

            // Save individual damage items
            if ($data['result'] === 'damages_found' && !empty($data['damages'])) {
                foreach ($data['damages'] as $item) {
                    DamageItem::create([
                        'move_out_request_id' => $moveOut->id,
                        'description'         => $item['description'],
                        'charge'              => $item['charge'],
                        'photo_path'          => $item['photo_path'] ?? null,
                    ]);
                }
            }

            $this->log($moveOut, 'inspection_completed',
                "Inspection result: {$data['result']}. " . ($data['notes'] ?? ''));

            return $moveOut;
        });
    }

    /**
     * STEP 4 — System calculates settlement
     */
    public function calculateSettlement(MoveOutRequest $moveOut): MoveOutRequest
    {
        return DB::transaction(function () use ($moveOut) {
            $agreement  = $moveOut->agreement;
            $moveOutDate = Carbon::parse($moveOut->requested_move_out_date);
            $monthlyRent = $agreement->monthly_rent;

            // Prorated rent: days used in current month / days in month
            $daysInMonth  = $moveOutDate->daysInMonth;
            $daysUsed     = $moveOutDate->day;
            $proratedRent = round(($monthlyRent / $daysInMonth) * $daysUsed, 2);

            // Late charges (example: 2% per day after due date — customize as needed)
            $lateCharges = $moveOut->late_charges ?? 0;

            // Damage charges — sum of all damage items
            $damageCharges = $moveOut->damageItems()->sum('charge');

            // Other charges
            $otherCharges = $moveOut->other_charges ?? 0;

            // Total deductions
            $totalDeductions = $proratedRent + $lateCharges + $damageCharges + $otherCharges;

            // Deposit refund
            $deposit     = $agreement->security_deposit;
            $netRefund   = max(0, $deposit - $totalDeductions);

            $moveOut->update([
                'status'           => MoveOutRequest::STATUS_SETTLEMENT_GENERATED,
                'prorated_rent'    => $proratedRent,
                'late_charges'     => $lateCharges,
                'damage_charges'   => $damageCharges,
                'other_charges'    => $otherCharges,
                'total_deductions' => $totalDeductions,
                'deposit_refund'   => $deposit,
                'net_refund'       => $netRefund,
            ]);

            $this->log($moveOut, 'settlement_calculated',
                "Settlement: Prorated ₹{$proratedRent} | Damages ₹{$damageCharges} | Net Refund ₹{$netRefund}");

            return $moveOut;
        });
    }

    /**
     * STEP 5 — Manager approves move-out
     */
    public function approve(MoveOutRequest $moveOut, ?string $notes = null): MoveOutRequest
    {
        return DB::transaction(function () use ($moveOut, $notes) {
            $moveOut->update([
                'status'        => MoveOutRequest::STATUS_APPROVED,
                'approved_by'   => Auth::id(),
                'approved_at'   => now(),
                'manager_notes' => $notes,
                'actual_move_out_date' => now()->toDateString(),
            ]);

            // Unit → Available
            Unit::where('id', $moveOut->unit_id)->update(['status' => 'available']);

            // Tenant → Closed
            Tenant::where('id', $moveOut->tenant_id)->update(['status' => 'closed']);

            // Agreement → Archived
            TenancyAgreement::where('id', $moveOut->agreement_id)
                ->update(['status' => 'archived', 'end_date' => now()->toDateString()]);

            $moveOut->update(['status' => MoveOutRequest::STATUS_COMPLETED]);

            $this->log($moveOut, 'move_out_approved',
                'Move-out approved. Unit set to available. Tenant closed. Agreement archived.');

            return $moveOut;
        });
    }

    /**
     * Log activity
     */
    private function log(MoveOutRequest $moveOut, string $action, string $desc): void
    {
        MoveOutActivity::create([
            'move_out_request_id' => $moveOut->id,
            'user_id'             => Auth::id(),
            'action'              => $action,
            'description'         => $desc,
        ]);
    }
}
