@extends('layouts.app')
@section('style')

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        .evds-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            margin-top: 20px;
        }
        .evds-table th, .evds-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .evds-table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .evds-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
@endsection
@section('content')

    <div class="container">
        <h2>EVDS Döviz Oranları</h2>
         <strong>Son Güncelleme:</strong> {{ $lastUpdateFormatted }}
        <form action="{{ route('evds.index') }}" method="GET">
            <label for="series">Döviz Türü Seç:</label>
            <select name="series" id="series" onchange="this.form.submit()">
                @foreach ($allSeries as $series)
                    <option value="{{ $series }}" {{ $series == $selectedSeries ? 'selected' : '' }}>
                        {{ $series }}
                    </option>
                @endforeach
            </select>
        </form>
        <table class="evds-table">
            <thead>
                <tr>
                    <th>Tarih</th>
                    <th>{{ $selectedSeries }} Değeri</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dates as $index => $date)
                    <tr>
                        <td>{{ $date }}</td>
                        <td>{{ $values[$index] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <canvas id="evdsChart" width="600" height="300"></canvas>
    </div>

@endsection
@section('scripts')

    <script>
        const ctx = document.getElementById('evdsChart');

        const data = {
            labels: {!! json_encode($dates) !!},
            datasets: [{
                label: '{{ $selectedSeries }} Oranları',
                data: {!! json_encode($values) !!},
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            }]
        };

        new Chart(ctx, {
            type: 'line',
            data: data,
            options: {
                responsive: true,
                scales: {
                    x: { title: { display: true, text: 'Tarih' }},
                    y: { title: { display: true, text: 'Değer' }}
                }
            }
        });

document.addEventListener('DOMContentLoaded', () => {
    window.Echo.channel('evds-rates')
        .listen('.EvdsRatesUpdated', (event) => {
            console.log('Yeni veriler geldi:', event);
        });
});
    </script>
@endsection