<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Confirmed</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* A touch of glassmorphism to match your portal's style */
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
        }
    </style>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen">

    <div class="glass-card p-10 max-w-md w-full text-center">
        <div class="mb-6 inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-full">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-slate-800 mb-2">Thank You!</h1>
        <p class="text-slate-600 mb-8">
            Your attendance for the interview preparation session has been successfully confirmed.
        </p>

        <p class="text-slate-500 text-sm italic">
            A confirmation record has been sent to your email address.
        </p>

        <div class="mt-8">
            <a href="https://www.hsconsultants.net/" class="text-blue-600 hover:text-blue-800 font-medium transition-colors">
                Return to Website &rarr;
            </a>
        </div>
    </div>

</body>
</html>