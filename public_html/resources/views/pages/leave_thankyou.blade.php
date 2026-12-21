<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
  <title>Leave Approved | HS Consultants</title>

  <style>
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: "Poppins", Arial, sans-serif;
      background: linear-gradient(135deg, #051132, #001030, #e4d03c);
      background-size: 200% 200%;
      animation: gradientShift 8s ease infinite;
      color: #fff;
    }

    @keyframes gradientShift {
      0% { background-position: 0% 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0% 50%; }
    }

    .card {
      background: #ffffff;
      color: #111827;
      border-radius: 16px;
      padding: 2.5rem;
      text-align: center;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
      max-width: 420px;
      width: 90%;
      animation: fadeIn 1s ease;
    }
    /* @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    } */
    .icon {
      width: 90px;
      height: 90px;
      color: #22c55e;
      margin: 0 auto 1.5rem;
    }

    h2 {
      font-size: 1.5rem;
      font-weight: 600;
      color: #16a34a;
      margin-bottom: 1rem;
    }

    p {
      color: #374151;
      font-size: 0.95rem;
      line-height: 1.6;
      margin-bottom: 1.5rem;
    }

    .btn {
      display: inline-block;
      background-color: #16a34a;
      color: white;
      text-decoration: none;
      padding: 0.7rem 1.5rem;
      border-radius: 8px;
      font-weight: 500;
      transition: background-color 0.3s ease;
    }

    .btn:hover {
      background-color: #15803d;
    }
  </style>
</head>

<body>
  <div class="card">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
         stroke="currentColor" stroke-width="2" class="icon">
      <path stroke-linecap="round" stroke-linejoin="round"
            d="M9 12l2 2l4 -4m6 2a9 9 0 1 1 -18 0a9 9 0 0 1 18 0z" />
    </svg>

    <h2>Leave Approved Successfully!</h2>
    <p>
      The leave request has been approved and the employee has been notified.  
      
    </p>
    <p>

    <a href="https://www.hsconsultants.net/admin/attendance/leaves" class="btn">Back to Dashboard</a>
  </div>
</body>
</html>