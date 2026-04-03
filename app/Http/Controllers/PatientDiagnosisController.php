<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PatientDiagnosis;

class PatientDiagnosisController extends Controller
{
    public function index($patient)
    {
        $patientId = (int) $patient;

        // Ensure patient exists & is active
        $isActive = DB::table('patients')->where('id', $patientId)->value('is_active');
        abort_unless($isActive, 404);

        $diagnoses = DB::table('patient_diagnoses as pd')
            ->join('patients as p', 'p.id', '=', 'pd.patient_id')
            ->join('icd10_codes as icd', 'icd.code', '=', 'pd.icd10_code')
            ->leftJoin('icd10_risk_scores as ics', 'ics.code', '=', 'pd.icd10_code')
            ->where('pd.patient_id', $patientId)
            ->where('p.is_active', 1)
            ->select(
                'pd.patient_id',
                'icd.code',
                DB::raw('COALESCE(icd.short_description_valid_icd_10_fy2025)'),
                'ics.risk_score'
            )
            ->orderBy('icd.code')
            ->get();

        $allCodes = DB::table('icd10_codes')
            ->select('code', 'short_description_valid_icd_10_fy2025')
            ->orderBy('code')
            ->limit(500)
            ->get();

        return view('patients.diagnoses.index', [
            'diagnoses' => $diagnoses,
            'allCodes'  => $allCodes,
            'patientId' => $patientId,
        ]);
    }

    public function store(Request $request, $patient)
    {
        $patientId = (int) $patient;

        // must be active
        $isActive = DB::table('patients')->where('id', $patientId)->value('is_active');
        abort_unless($isActive, 404);

        $data = $request->validate([
            'icd10_code' => ['required', 'string', 'max:20'],
            'risk_score' => ['required', 'numeric'],
        ]);

        DB::transaction(function () use ($data, $patientId) {
            // Avoid duplicate (patient, code)
            $exists = DB::table('patient_diagnoses')
                ->where('patient_id', $patientId)
                ->where('icd10_code', $data['icd10_code'])
                ->exists();

            if (! $exists) {
                DB::table('patient_diagnoses')->insert([
                    'patient_id' => $patientId,
                    'icd10_code' => $data['icd10_code'],
                ]);
            }

            DB::table('icd10_risk_scores')->upsert(
                [[
                    'code'       => $data['icd10_code'],
                    'risk_score' => $data['risk_score'],
                ]],
                ['code'],
                ['risk_score']
            );
        });

        return redirect()->route('diagnoses.index', $patientId)->with('ok', 'Diagnosis added.');
    }

    public function update(Request $request, $patient, $code)
    {
        $patientId = (int) $patient;

        // must be active
        $isActive = DB::table('patients')->where('id', $patientId)->value('is_active');
        abort_unless($isActive, 404);

        $data = $request->validate([
            'icd10_code' => ['required', 'string', 'max:20'],
            'risk_score' => ['required', 'numeric'],
        ]);

        DB::transaction(function () use ($data, $patientId, $code) {
            // Update the (patient, original code) row
            DB::table('patient_diagnoses')
                ->where('patient_id', $patientId)
                ->where('icd10_code', $code)
                ->update([
                    'icd10_code' => $data['icd10_code'],
                ]);

            DB::table('icd10_risk_scores')->upsert(
                [[
                    'code'       => $data['icd10_code'],
                    'risk_score' => $data['risk_score'],
                ]],
                ['code'],
                ['risk_score']
            );
        });

        return redirect()->route('diagnoses.index', $patientId)->with('ok', 'Diagnosis updated.');
    }

    public function destroy($patient, $code)
    {
        $patientId = (int) $patient;

        // must be active
        $isActive = DB::table('patients')->where('id', $patientId)->value('is_active');
        abort_unless($isActive, 404);

        DB::table('patient_diagnoses')
            ->where('patient_id', $patientId)
            ->where('icd10_code', $code)
            ->delete();

        return redirect()->route('diagnoses.index', $patientId)->with('ok', 'Diagnosis removed.');
    }

    public function dxToggle(Request $request)
    {
        $data = $request->validate([
            'id'     => 'required',
            'status' => 'required|in:active,resolved',
        ]);

        $dx = PatientDiagnosis::findOrFail($data['id']);
        $dx->status = $data['status'];  // 'active' or 'resolved'
        $dx->save();

        return response()->json([
            'ok'     => true,
            'id'     => $data['id'],
            'status' => $data['status'],
        ]);
    }
}
