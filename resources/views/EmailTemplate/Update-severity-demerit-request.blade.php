<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merit and Demerit Request</title>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Merit and Demerit Request Severity Level Update</h1>
        </div>
        <div class="content">
            <p>Good Day,</p> 
            <p>This email is intended to inform you that the severity level for (ID: <b>{{ $record->id }}</b>) merit/demerit request below has been updated to {{ $record->points }} point/s points by <b>{{ Auth::user()->name }}</b>.</p>
            <p>The request is associated with the Engineer name: <b>{{ $record->engineer }}</b></p>
            <p>You can view the request by clicking the link below:</p>
            <p><a href="{{ $editUrl }}" class="button">View Request Here</a></p>
        </div>
        <div class="footer">
            <p>Thank you for your attention.</p>
            <p>Automated Support Activity</p>
        </div>
        <div class="logo">
            <img src="{{ asset('assets/img/email_logo.png') }}" alt="Logo"  width="200" height="auto">
        </div>
    </div>
</body>
</html>
