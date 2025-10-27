<!-- resources/views/student/certificates/template.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; }
        .certificate { border: 2px solid #000; padding: 2cm; text-align: center; }
        .title { font-size: 28px; margin-bottom: 20px; }
        .recipient { font-size: 24px; margin: 30px 0; }
        .course { font-size: 20px; margin-bottom: 20px; }
        .signature { margin-top: 50px; }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="title">Certificate of Completion</div>
        <div class="recipient">This is to certify that<br>
            <strong>{{ $user->full_name }}</strong>
        </div>
        <div class="course">
            Has successfully completed the course<br>
            <strong>{{ $course->title }}</strong>
        </div>
        <div class="details">
            <p>Completed on: {{ $certificate->issue_date->format('F j, Y') }}</p>
            <p>Certificate ID: {{ $certificate->certificate_number }}</p>
        </div>
        <div class="signature">
            <img src="{{ public_path('images/signature.png') }}" style="height: 50px;">
            <p>Director of Education<br>{{ config('app.name') }}</p>
        </div>
    </div>
</body>
</html>
