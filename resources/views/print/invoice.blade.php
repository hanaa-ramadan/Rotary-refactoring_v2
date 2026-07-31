<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <title>{{ __('print.invoice_title') }} - {{ $transaction->reference ?? '' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            body { background: white !important; color: black !important; }
            .print-hidden { display: none !important; }
            .print-p-0 { padding: 0 !important; }
            .print-text-black { color: black !important; }
            .print-bg-white { background: white !important; }
            .print-border { border: 1px solid black !important; }
        }
    </style>
</head>
<body class="bg-white text-black p-4 print-p-0">
    <div class="max-w-sm mx-auto print:max-w-none">
        <div class="text-center mb-4" style="page-break-inside: avoid;">
            <h1 class="text-lg font-bold">{{ __('print.invoice_title') }}</h1>
            <p class="text-sm">{{ config('app.name') }}</p>
            <p class="text-xs">{{ now()->format('Y-m-d H:i') }}</p>
        </div>

        <div class="border-b border-gray-300 pb-2 mb-2 print-border">
            <div class="flex justify-between text-xs">
                <span>{{ __('print.patient') }}:</span>
                <span>{{ $patient->full_name ?? $transaction->patient->full_name ?? '' }}</span>
            </div>
            <div class="flex justify-between text-xs">
                <span>{{ __('print.record_number') }}:</span>
                <span>{{ $patient->record_number ?? '' }}</span>
            </div>
        </div>

        <table class="w-full text-xs mb-4">
            <thead>
                <tr class="border-b print-border">
                    <th class="text-left" style="width: 40%;">{{ __('print.description') }}</th>
                    <th class="text-center" style="width: 20%;">{{ __('print.type') }}</th>
                    <th class="text-right" style="width: 40%;">{{ __('print.amount') }}</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b print-border">
                    <td>{{ $transaction->source_type ?? '' }}</td>
                    <td class="text-center">
                        @if($transaction->type === 'debit')
                            {{ __('print.debit') }}
                        @else
                            {{ __('print.credit') }}
                        @endif
                    </td>
                    <td class="text-right {{ $transaction->type === 'debit' ? 'text-red-600 print-text-black' : 'text-green-600 print-text-black' }}">
                        {{ $transaction->amount_minor ? \App\Support\Money::format($transaction->amount_minor) : '' }}
                    </td>
                </tr>
            </tbody>
        </table>

        @if($transaction->notes)
        <div class="border-t border-gray-300 pt-2 mb-2 print-border text-xs">
            <p class="font-semibold">{{ __('print.notes') }}:</p>
            <p>{{ $transaction->notes }}</p>
        </div>
        @endif

        <div class="border-t-2 border-black pt-2 mt-4 print-border">
            <div class="flex justify-between font-bold text-sm">
                <span>{{ __('print.total') }}:</span>
                <span>{{ $transaction->amount_minor ? \App\Support\Money::format($transaction->amount_minor) : '0' }}</span>
            </div>
        </div>

        <div class="text-center text-xs mt-6 print-hidden">
            <p>{{ __('print.clinic_address') }}</p>
            <p>{{ __('print.clinic_phone') }}</p>
        </div>
    </div>

    <script>
        window.addEventListener('load', function() {
            setTimeout(function() { window.print(); }, 500);
        });
    </script>
</body>
</html>