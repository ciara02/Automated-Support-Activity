<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merit and Demerit Request Updated</title>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Merit and Demerit Request Updated For Approval</h1>
        </div>
        <div class="content">
            <p>Good Day, this is to inform you that a new merit and demerit request has been created by {{ Auth::user()->name }}</p>
            <a href="{{ $editUrl }}" class="button">View/Edit Request Here</a>
        </div>
        <div class="footer">
            <p>Thank you for your attention,</p>
            <p>Automated Support Activity</p>
        </div>
        <div class="logo">
            <img src="{{ asset('assets/img/email_logo.png') }}" alt="Logo"  width="200" height="auto">
        </div>
    </div>
</body>
</html>
