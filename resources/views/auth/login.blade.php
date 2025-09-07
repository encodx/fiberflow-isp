<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FiberFlow Connect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            /* Subtle blue-to-white gradient background */
            background-color: #F3F8FF;
            background-image: linear-gradient(180deg, #F9FCFF 0%, #F0F5FF 100%);
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .card {
            background-color: #ffffff;
            border-radius: 1.5rem; /* 24px */
            box-shadow: 0 25px 50px -12px rgba(45, 75, 125, 0.08);
            padding: 2.5rem;
        }
        .top-icon-container {
            background-color: #0D6EFD;
            border-radius: 1rem; /* 16px */
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 4rem;  /* 64px */
            height: 4rem; /* 64px */
        }
        .form-label {
            color: #374151; /* gray-700 */
            font-weight: 500;
            font-size: 0.875rem; /* 14px */
            margin-bottom: 0.5rem;
            display: block;
        }
        .form-input-wrapper {
            position: relative;
        }
        .form-input {
            width: 100%;
            border: 1px solid #E5E7EB; /* gray-200 */
            border-radius: 0.75rem; /* 12px */
            padding: 0.875rem 1rem;
            font-size: 1rem;
            color: #1F2937;
            background-color: #FFFFFF;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .form-input::placeholder {
            color: #9CA3AF; /* gray-400 */
        }
        .form-input:focus {
            outline: none;
            border-color: #0D6EFD;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
        }
        .btn-login {
            background: #0D6EFD;
            border-radius: 0.75rem; /* 12px */
            padding-top: 0.875rem;
            padding-bottom: 0.875rem;
            font-size: 1rem;
            font-weight: 600;
            color: white;
            transition: all 0.2s ease-in-out;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.2);
            border: none;
        }
        .btn-login:hover {
            background: #0062CC;
            box-shadow: 0 7px 20px rgba(13, 110, 253, 0.3);
            transform: translateY(-2px);
        }
        .bottom-icon-container {
             display: flex;
             flex-direction: column;
             align-items: center;
             text-align: center;
        }
        .bottom-icon-text {
            color: #4B5563;
            font-size: 0.8rem; /* 12.8px */
            font-weight: 500;
            margin-top: 0.625rem; /* 10px */
        }
        .bottom-icon {
            color: #6B7280; /* gray-500 */
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-4">
    <div class="w-full max-w-sm mx-auto">

        <div class="text-center mb-8">
            <div class="top-icon-container">
                <i class="fas fa-sitemap fa-2x text-white"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 mt-5 tracking-tight">FiberFlow Connect</h1>
            <p class="text-gray-500 text-base mt-1">Internet Service Provider Management System</p>
        </div>

        <div class="card">
            <p class="text-center text-gray-500 mb-8 text-sm">Log in to your account.</p>
            <form>
                <div class="mb-5">
                    <label class="form-label" for="userid">
                        User ID
                    </label>
                    <div class="form-input-wrapper">
                         <input class="form-input" id="userid" type="text" placeholder="Enter your user ID.">
                    </div>
                </div>
                <div class="mb-6">
                    <label class="form-label" for="password">
                        Password
                    </label>
                    <div class="form-input-wrapper">
                        <input class="form-input pr-10" id="password" type="password" placeholder="Enter your password.">
                        <span class="absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400">
                            <i class="far fa-eye cursor-pointer"></i>
                        </span>
                    </div>
                </div>
                <div class="mt-8 mb-6">
                     <button class="btn-login w-full flex items-center justify-center" type="button">
                        <i class="fas fa-sync-alt mr-2"></i>
                        Login
                    </button>
                </div>
                <div class="text-center mt-6">
                    <a class="font-medium text-sm text-blue-600 hover:text-blue-700 transition-colors" href="#">
                        New customer registration
                    </a>
                </div>
            </form>
        </div>

        <div class="text-center mt-12">
            <div class="grid grid-cols-3 gap-4 items-start">
                <div class="bottom-icon-container">
                    <i class="fas fa-cogs fa-lg bottom-icon"></i>
                    <p class="bottom-icon-text">Mikrotik API</p>
                </div>
                <div class="bottom-icon-container">
                    <i class="fas fa-sitemap fa-lg bottom-icon"></i>
                    <p class="bottom-icon-text">OLT Integration</p>
                </div>
                <div class="bottom-icon-container">
                    <i class="fas fa-fingerprint fa-lg bottom-icon"></i>
                    <p class="bottom-icon-text">Biometric</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>