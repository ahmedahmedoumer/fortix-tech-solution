<?php

namespace App\Http\Controllers;

use App\Models\TrainingRegistration;
use App\Support\TrainingCatalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TrainingRegistrationController extends Controller
{
    public function store(Request $request)
    {
        $request->merge([
            'business_type_other' => trim((string) $request->input('business_type_other', '')),
        ]);

        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:160'],
            'business_type' => ['required', 'string', Rule::in(TrainingCatalog::businessTypes())],
            'business_type_other' => ['nullable', 'string', 'max:80', 'required_if:business_type,Other'],
            'sessions' => ['required', 'array', 'min:1'],
            'sessions.*' => ['string', 'distinct', Rule::in(TrainingCatalog::openSessionIds())],
            'claims_stock_gift' => ['nullable', 'boolean'],
            'source' => ['nullable', 'string', 'max:40'],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->to(route('home').'#register')
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();

        TrainingRegistration::query()->create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'business_type' => $data['business_type'] === 'Other'
                ? trim($data['business_type_other'])
                : $data['business_type'],
            'sessions' => array_values($data['sessions']),
            'claims_stock_gift' => $request->boolean('claims_stock_gift'),
            'source' => $data['source'] ?? 'form',
        ]);

        return redirect()
            ->to(route('home').'#register')
            ->with('training_registered', true);
    }

    public function ics(string $session)
    {
        $found = TrainingCatalog::find($session);
        abort_unless($found && $found['starts_at'], 404);

        return response(TrainingCatalog::ics($found), 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$found['id'].'.ics"',
        ]);
    }

    public function exportCsv(): StreamedResponse
    {
        abort_unless(auth()->check(), 403);

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'id', 'name', 'phone', 'email', 'business_type', 'pain', 'team_size', 'budget',
                'sessions', 'claims_stock_gift', 'source', 'created_at',
            ]);

            TrainingRegistration::query()->orderBy('id')->chunk(200, function ($rows) use ($handle) {
                foreach ($rows as $row) {
                    $titles = collect($row->sessions ?? [])
                        ->map(fn (string $id) => TrainingCatalog::titleFor($id))
                        ->implode('; ');

                    fputcsv($handle, [
                        $row->id,
                        $row->name,
                        $row->phone,
                        $row->email,
                        $row->business_type,
                        $row->pain,
                        $row->team_size,
                        $row->budget,
                        $titles,
                        $row->claims_stock_gift ? 'yes' : 'no',
                        $row->source,
                        $row->created_at,
                    ]);
                }
            });

            fclose($handle);
        }, 'training-registrations.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function exportTelegram()
    {
        abort_unless(auth()->check(), 403);

        $ids = session()->pull('telegram_export_ids');
        $query = TrainingRegistration::query()->orderBy('id');

        if (is_array($ids) && $ids !== []) {
            $query->whereIn('id', $ids);
        }

        $lines = [
            'Fortix training registrants',
            'Copy a block into Telegram.',
            '',
        ];

        foreach ($query->get() as $row) {
            $titles = collect($row->sessions ?? [])
                ->map(fn (string $id) => TrainingCatalog::titleFor($id))
                ->implode(', ');

            $lines[] = '---';
            $lines[] = 'Name: '.$row->name;
            $lines[] = 'Phone: '.$row->phone;
            $lines[] = 'Business: '.$row->business_type;
            $lines[] = 'Sessions: '.$titles;
            $lines[] = '';
        }

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="training-registrants-telegram.txt"',
        ]);
    }
}
