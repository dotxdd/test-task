<?php

namespace Modules\Patient\App\Console;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\Patient\Models\Patient;
use Modules\Patient\Models\Order;
use Modules\Patient\Models\Result;
use Throwable;

class ImportPatientResults extends Command
{
    protected $signature = 'import:results {file=results.csv}';
    protected $description = 'Import patient results from a CSV file.';

    public function handle()
    {
        $filePath = $this->argument('file');
        $fullPath = Storage::disk('local')->path($filePath);

        if (!file_exists($fullPath)) {
            $this->error("File not found at: {$fullPath}");
            Log::error("Import failed: File not found at {$fullPath}");
            return 1;
        }

        $handle = fopen($fullPath, 'r');
        $header = true;

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($handle, 1000, ";")) !== false) {
                if ($header) {
                    $header = false;
                    continue;
                }

                $patientId        = $row[0] ?? null;
                $patientName      = $row[1] ?? null;
                $patientSurname   = $row[2] ?? null;
                $patientSex       = $row[3] ?? null;
                $patientBirthDate = $row[4] ?? null;
                $orderId          = $row[5] ?? null;
                $testName         = $row[6] ?? null;
                $testValue        = $row[7] ?? null;
                $testReference    = $row[8] ?? null;

                if (empty($patientName) || empty($patientSurname) || empty($patientBirthDate)) {
                    Log::warning('Skipping row with missing personal data:', $row);
                    continue;
                }

                $patient = Patient::updateOrCreate(
                    ['login' => $patientName . $patientSurname],
                    [
                        'name' => $patientName,
                        'surname' => $patientSurname,
                        'sex' => $patientSex,
                        'birth_date' => $patientBirthDate,
                        'password' => Hash::make($patientBirthDate),
                    ]
                );

                $order = Order::firstOrCreate(
                    ['patient_id' => $patient->id, 'external_order_id' => $orderId]
                );

                Result::create([
                    'order_id'       => $order->id,
                    'test_name'      => $testName,
                    'test_value'     => $testValue,
                    'test_reference' => $testReference,
                ]);

                Log::info("Successfully imported result for patient: {$patient->login}, order: {$orderId}");
            }
            DB::commit();
            $this->info('Data imported successfully.');

        } catch (Throwable $e) {
            DB::rollBack();
            $this->error('An error occurred. Rolling back changes.');
            Log::error('Import failed:', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return 1;
        } finally {
            fclose($handle);
        }

        return 0;
    }
}