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
            <h1>Merit and Demerit Request Created For Approval</h1>
        </div>
        <div class="content">
            <p>Good Day,</p> 
            <p>This is to inform you that a new merit and demerit request (ID: <b>{{ $record->id }}</b>) has been created by <b>{{ Auth::user()->name }}</b>.</p>
            <p>The request is associated with the Engineer name: <b>{{ $record->engineer }}</b>.</p>
            <p>You can view or edit the request by clicking the link below:</p>
            <p><a href="{{ $editUrl }}" class="button">View/Edit Request Here</a></p>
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

