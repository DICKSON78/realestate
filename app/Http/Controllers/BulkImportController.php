<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Property;
use App\Services\NumberGeneratorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BulkImportController extends Controller
{
    public function importClients(Request $request)
    {
        $rows = $this->rows($request);

        $required = ['first_name', 'last_name', 'phone'];
        $created = 0;
        $errors = [];

        foreach ($rows as $line => $data) {
            $missing = array_diff($required, array_keys($data));
            if ($missing) {
                $errors[] = "Row " . ($line + 1) . ": missing " . implode(', ', $missing);
                continue;
            }
            try {
                Client::create([
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'] ?? null,
                    'phone' => $data['phone'],
                    'region' => $data['region'] ?? null,
                    'city' => $data['city'] ?? null,
                    'address' => $data['address'] ?? null,
                    'national_id' => $data['national_id'] ?? ($data['nida_number'] ?? null),
                    'nida_number' => $data['nida_number'] ?? ($data['national_id'] ?? null),
                    'passport_number' => $data['passport_number'] ?? null,
                    'notes' => $data['notes'] ?? null,
                    'status' => $data['status'] ?? 'active',
                ]);
                $created++;
            } catch (\Throwable $e) {
                $errors[] = "Row " . ($line + 1) . ": " . $e->getMessage();
            }
        }

        return $this->respond($created, $errors, 'clients');
    }

    public function importProperties(Request $request)
    {
        $rows = $this->rows($request);

        $required = ['name', 'price', 'region', 'district'];
        $created = 0;
        $errors = [];

        foreach ($rows as $line => $data) {
            $missing = array_diff($required, array_keys($data));
            if ($missing) {
                $errors[] = "Row " . ($line + 1) . ": missing " . implode(', ', $missing);
                continue;
            }
            try {
                $validator = Validator::make($data, [
                    'price' => 'numeric',
                    'size' => 'nullable|numeric',
                    'bedrooms' => 'nullable|integer',
                    'bathrooms' => 'nullable|integer',
                ]);
                if ($validator->fails()) {
                    $errors[] = "Row " . ($line + 1) . ": " . implode(', ', $validator->errors()->all());
                    continue;
                }

                $project = null;
                if (!empty($data['project_id'])) {
                    $project = Project::find($data['project_id']);
                } elseif (!empty($data['project_name'])) {
                    $project = Project::where('name', $data['project_name'])->first();
                }

                Property::create([
                    'name' => $data['name'],
                    'category' => $data['category'] ?? 'land',
                    'price' => $data['price'],
                    'price_per_sqm' => $data['price_per_sqm'] ?? null,
                    'project_id' => $project?->id,
                    'region' => $data['region'],
                    'district' => $data['district'],
                    'ward' => $data['ward'] ?? null,
                    'plot_number' => $data['plot_number'] ?? null,
                    'size' => $data['size'] ?? null,
                    'size_unit' => $data['size_unit'] ?? 'sq_m',
                    'bedrooms' => $data['bedrooms'] ?? null,
                    'bathrooms' => $data['bathrooms'] ?? null,
                    'description' => $data['description'] ?? null,
                    'status' => $data['status'] ?? 'available',
                    'ownership_status' => $data['ownership_status'] ?? 'freehold',
                    'is_featured' => isset($data['featured']) || isset($data['is_featured'])
                        ? filter_var($data['featured'] ?? $data['is_featured'], FILTER_VALIDATE_BOOLEAN)
                        : false,
                    'listed_by' => auth()->id(),
                    'property_id' => app(NumberGeneratorService::class)->propertyId(),
                ]);
                $created++;
            } catch (\Throwable $e) {
                $errors[] = "Row " . ($line + 1) . ": " . $e->getMessage();
            }
        }

        return $this->respond($created, $errors, 'properties');
    }

    public function importLeads(Request $request)
    {
        $rows = $this->rows($request);

        $required = ['first_name', 'last_name', 'phone'];
        $created = 0;
        $errors = [];

        foreach ($rows as $line => $data) {
            $missing = array_diff($required, array_keys($data));
            if ($missing) {
                $errors[] = "Row " . ($line + 1) . ": missing " . implode(', ', $missing);
                continue;
            }
            try {
                Lead::create([
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'email' => $data['email'] ?? null,
                    'phone' => $data['phone'],
                    'source' => $this->enumOr($data['source'] ?? null, ['website', 'social_media', 'referral', 'walk_in', 'call', 'other'], 'other'),
                    'stage' => $this->enumOr($data['stage'] ?? null, ['new', 'contacted', 'interested', 'site_visit_scheduled', 'negotiating', 'reserved', 'sold', 'lost'], 'new'),
                    'notes' => $data['notes'] ?? null,
                    'budget_min' => $data['budget_min'] ?? null,
                    'budget_max' => $data['budget_max'] ?? null,
                    'preferred_region' => $data['preferred_region'] ?? null,
                    'assigned_to' => $data['assigned_to'] ?? null,
                ]);
                $created++;
            } catch (\Throwable $e) {
                $errors[] = "Row " . ($line + 1) . ": " . $e->getMessage();
            }
        }

        return $this->respond($created, $errors, 'leads');
    }

    private function rows(Request $request): array
    {
        $request->validate(['file' => 'required|file|mimes:csv,txt']);

        $handle = fopen($request->file('file')->getRealPath(), 'r');
        $raw = [];
        while (($row = fgetcsv($handle)) !== false) {
            if (!array_filter($row)) {
                continue;
            }
            $raw[] = $row;
        }
        fclose($handle);

        if (count($raw) < 2) {
            return [];
        }

        $headers = array_map(fn ($h) => strtolower(trim(str_replace(' ', '_', $h))), array_shift($raw));

        $rows = [];
        foreach ($raw as $index => $line) {
            $data = [];
            foreach ($headers as $i => $header) {
                $data[$header] = $line[$i] ?? null;
            }
            $data = array_filter($data, fn ($v) => $v !== null && $v !== '');
            $rows[$index] = $data;
        }

        return $rows;
    }

    private function enumOr(?string $value, array $allowed, string $fallback): string
    {
        if ($value !== null && in_array(strtolower($value), $allowed, true)) {
            return strtolower($value);
        }

        return $fallback;
    }

    private function respond(int $created, array $errors, string $label)
    {
        $message = "Imported {$created} {$label} successfully.";

        if (count($errors)) {
            return redirect()->back()
                ->with('flash.success', $message)
                ->with('flash.error', 'Import issues: ' . implode(' | ', array_slice($errors, 0, 8)));
        }

        return redirect()->back()->with('flash.success', $message);
    }
}
