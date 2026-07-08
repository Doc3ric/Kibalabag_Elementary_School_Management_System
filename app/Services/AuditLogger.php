<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditLogger
{
    public function log(
        string $action,
        string $description,
        ?string $modelType = null,
        ?int $modelId = null,
        array $meta = []
    ): AuditLog {
        return AuditLog::create([
            'user_id'     => Auth::id(),
            'action'      => $action,
            'model_type'  => $modelType,
            'model_id'    => $modelId,
            'description' => $description,
            'meta'        => empty($meta) ? null : $meta,
        ]);
    }

    // ── Guardian (Parent) wrappers ─────────────────────────────────────────────

    public function guardianCreated(int $id, string $name): void
    {
        $this->log('created', "Added parent/guardian: {$name}", 'Guardian', $id, ['name' => $name]);
    }

    public function guardianUpdated(int $id, string $name): void
    {
        $this->log('updated', "Updated parent/guardian: {$name}", 'Guardian', $id);
    }

    public function guardianDeleted(int $id, string $name): void
    {
        $this->log('deleted', "Removed parent/guardian: {$name}", 'Guardian', $id);
    }

    public function guardianRestored(int $id, string $name): void
    {
        $this->log('restored', "Restored parent/guardian: {$name}", 'Guardian', $id);
    }

    // ── Payment wrappers ───────────────────────────────────────────────────────

    public function paymentRecorded(int $paymentId, string $orNumber, string $parentName, float $sptaAmount, float $learnerFee = 0): void
    {
        $total = $sptaAmount + $learnerFee;
        $this->log(
            'payment_recorded',
            "Payment recorded — OR# {$orNumber} | Parent: {$parentName} | SPTA: ₱" . number_format($sptaAmount, 2) . " | Learner Fee: ₱" . number_format($learnerFee, 2) . " | Total: ₱" . number_format($total, 2),
            'Payment',
            $paymentId,
            ['or_number' => $orNumber, 'parent' => $parentName, 'spta_amount' => $sptaAmount, 'learner_fee' => $learnerFee]
        );
    }

    public function paymentVoided(int $paymentId, string $orNumber, string $parentName, string $voidedBy): void
    {
        $this->log(
            'payment_voided',
            "Payment VOIDED — OR# {$orNumber} | Parent: {$parentName} | Voided by: {$voidedBy}",
            'Payment',
            $paymentId,
            ['or_number' => $orNumber, 'parent' => $parentName, 'voided_by' => $voidedBy]
        );
    }

    // ── School Year wrappers ───────────────────────────────────────────────────

    public function schoolYearSwitched(string $yearName): void
    {
        $this->log('switched', "Switched active school year to: {$yearName}");
    }

    public function studentsPromoted(string $fromYear, string $toYear, int $count): void
    {
        $this->log('promoted', "Promoted {$count} students from {$fromYear} to {$toYear}");
    }
}
