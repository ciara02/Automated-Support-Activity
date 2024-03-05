<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>

    <link href="{{ asset('assets/tab-layout/stylebase.css') }}" rel="stylesheet">

    {{-- Bootstrap icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>

    <h1 class="text-center">ASA (Automated Support Activity)- Activity Completion Acceptance Report</h1>

    <button class="print-btn custom-flex" style="margin-top: 1rem" onclick="window.print()">
        <i class="bi bi-printer-fill"></i>
        <span>Print</span>
    </button>

    <table class="table-for-print">
        <thead>
            <tr>
                <th>Date</th>
                <th>Engineer</th>
                <th>Activity Reference #</th>
                <th>Activity Details</th>
                <th>Reseller</th>
                <th>End User</th>
                <th>Category</th>
                <th>Activity Type</th>
                <th>Product Line</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @if (isset($reports))
                @foreach ($reports as $report)
                    <tr>
                        <td>{{ $report->ar_activityDate }}</td>
                        <td>{{ optional($report->ActCompletionEngr)->engr_name }}</td>
                        <td>{{ $report->ar_refNo }}</td>
                        <td>{{ $report->ar_activity }}</td>
                        <td>{{ $report->ar_resellers }}</td>
                        <td>{{ $report->ar_endUser }}</td>
                        <td>{{ optional($report->ActCompletioncategory)->report_name }}</td>
                        <td>{{ optional($report->ActCompletionActivityType)->type_name }}</td>
                        <td>{{ optional($report->ActCompletionproductLines)->ProductLine }}</td>
                        <td>{{ optional($report->ActCompletionStatus)->aa_status }}</td>
                    </tr>
                @endforeach
            @endif
        </tbody>
    </table>
</body>

</html>
