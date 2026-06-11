<?php
// You can handle 404 headers directly in PHP if this file is routed dynamically
header("HTTP/1.1 404 Not Found");
?>
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html, body {
            height: 100%;
            font-family: "Lato", sans-serif;
        }

        .error-container {
            display: grid;
            min-height: 100%;
            place-items: center;
            background-color: #ffffff;
            padding: 6rem 1.5rem;
        }

        .text-center {
            text-align: center;
        }

        .error-code {
            font-size: 1rem;
            font-weight: 600;
            color: #4f46e5;
        }

        .error-title {
            margin-top: 1rem;
            font-size: 3rem;
            font-weight: 600;
            letter-spacing: -0.025em;
            color: #111827;
            text-wrap: balance;
        }

        .error-message {
            margin-top: 1.5rem;
            font-size: 1.125rem;
            font-weight: 500;
            color: #6b7280;
            max-width: 32rem;
            margin-left: auto;
            margin-right: auto;
            text-wrap: pretty;
        }

        .button-group {
            margin-top: 2.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1.5rem;
        }

        .btn-primary {
            display: inline-block;
            border-radius: 0.375rem;
            background-color: #4f46e5;
            padding: 0.625rem 0.875rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: #ffffff;
            text-decoration: none;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            transition: background-color 0.2s;
        }

        .btn-primary:hover {
            background-color: #4338ca;
        }

        .btn-secondary {
            font-size: 0.875rem;
            font-weight: 600;
            color: #111827;
            text-decoration: none;
        }

        .btn-secondary:hover {
            color: #374151;
        }

        @media (min-width: 640px) {
            .error-container {
                padding-top: 8rem;
                padding-bottom: 8rem;
            }
            .error-title {
                font-size: 4.5rem;
            }
        }

        @media (min-width: 1024px) {
            .error-container {
                padding-left: 2rem;
                padding-right: 2rem;
            }
        }
    </style>
</head>
<body class="h-full">

<main class="error-container">
    <div class="text-center">
        <p class="error-code">404</p>
        <h1 class="error-title">Page not found</h1>
        <p class="error-message">
            Sorry, we couldn’t find the page you’re looking for.
        </p>
        <div class="button-group">
            <a href="/" class="btn-primary">
                Go back home
            </a>
            <a href="/support" class="btn-secondary">
                Contact support <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</main>

</body>
</html>