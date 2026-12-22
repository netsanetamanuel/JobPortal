
<!DOCTYPE html>
<html>
<head>
    <title>Application Update</title>
</head>
<body>

    <h2>Application Status Update</h2>

    <p>
        <p>Dear {{$application->user_name}}</p>
        Your application has been
        <strong>{{ $application->status }}</strong>
        for the
        <strong>{{ $application->job?->role_name ?? 'Job' }}</strong>
        position.
    </p>

    <p>Thank you for applying to JobFinder.</p>

    <p>
        Regards,<br>
        Jhonathan<br>
        CEO, JobFinder
    </p>
    @if(session('success'))
    <div class="success-message">
        {{ session('success') }}
    </div>
@endif

</body>
</html>
