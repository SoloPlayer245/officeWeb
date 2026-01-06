<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>404 - Page Not Found | EvolutionIT</title>
  <link rel="shortcut icon" href="{{ asset('frontend/logoh-removebg.png') }}" type="image/x-icon">

  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      color: #fff;
      text-align: center;
      overflow: hidden;
      background: linear-gradient(-45deg, #eeeeee, #222334);
      background-size: 400% 400%;
      animation: gradientShift 12s ease infinite;
      padding: 1rem;
    }

    .error-container {
      max-width: 600px;
      width: 100%;
      padding: 2rem;
      animation: fadeIn 1.5s ease-in-out;
      position: relative;
      z-index: 2;
    }

    .error-code {
      font-size: clamp(4rem, 15vw, 8rem);
      font-weight: 800;
      margin: 0;
      text-shadow: 4px 4px 12px rgba(0,0,0,0.3);
      animation: bounce 2s infinite;
    }

    .error-message {
      font-size: clamp(1.2rem, 5vw, 1.8rem);
      margin-bottom: 1rem;
      animation: slideDown 1.2s ease-in-out;
    }

    .error-desc {
      font-size: clamp(0.9rem, 3.5vw, 1rem);
      opacity: 0.9;
      margin-bottom: 2rem;
      line-height: 1.5;
      animation: fadeIn 2s ease-in-out;
    }

    .btn-back {
      display: inline-block;
      padding: 0.75rem 1.5rem;
      border-radius: 50px;
      background: #fff;
      color: #222334;
      font-weight: 600;
      text-decoration: none;
      box-shadow: 0 4px 10px rgba(0,0,0,0.2);
      transition: all 0.3s ease;
      animation: pulse 2s infinite;
      font-size: clamp(0.9rem, 3vw, 1rem);
    }
    .btn-back:hover {
      background: #f3f4f6;
      transform: scale(1.05);
    }

    /* ANIMATIONS */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes slideDown {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes bounce {
      0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
      40% { transform: translateY(-20px); }
      60% { transform: translateY(-10px); }
    }
    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }
  </style>
</head>
<body>
  <div class="error-container">
    <h1 class="error-code">404</h1>
    <h2 class="error-message">Oops! Page Not Found</h2>
    <p class="error-desc">
      The page you’re looking for doesn’t exist or has been moved.<br>
      Don’t worry, let’s get you back on track.
    </p>
    <a href="{{ route('index') }}" class="btn-back">⬅ Go Back</a>
  </div>
</body>
</html>
