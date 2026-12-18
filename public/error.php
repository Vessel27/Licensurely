<?php

$errorPages = [
    403 => [
        'title' => 'This page is off limits.',
        'message' => 'You do not have permission to view this page.',
    ],
    404 => [
        'title' => 'We could not find that page.',
        'message' => 'The page may have moved, or the address may be incorrect.',
    ],
    500 => [
        'title' => 'Something went wrong.',
        'message' => 'An unexpected error occurred. Please try again in a moment.',
    ],
];

if (!isset($errorCode)) {
    $errorCode = filter_input(INPUT_GET, 'code', FILTER_VALIDATE_INT) ?: 404;
}

if (!isset($errorPages[$errorCode])) {
    $errorCode = 404;
}

http_response_code($errorCode);
$errorPage = $errorPages[$errorCode];
$escape = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$scriptDirectory = rawurldecode(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')));
$homePath = $scriptDirectory === '/'
    ? '/'
    : '/' . implode('/', array_map('rawurlencode', explode('/', trim($scriptDirectory, '/')))) . '/';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#153a35">
    <title><?= $escape($errorCode) ?> · <?= $escape($errorPage['title']) ?></title>
    <style>
        :root {
            color-scheme: light;
            font-family: "DM Sans", "Segoe UI", sans-serif;
            color: #183b35;
            background: #f5f7f2;
        }
        * { box-sizing: border-box; }
        body {
            display: grid;
            min-height: 100vh;
            margin: 0;
            padding: 24px;
            place-items: center;
            background:
                radial-gradient(ellipse at 82% 15%, rgba(201, 224, 207, .7), transparent 34%),
                #f5f7f2;
        }
        main {
            width: min(100%, 620px);
            padding: clamp(32px, 8vw, 72px);
            border: 1px solid #e1e9e1;
            border-radius: 28px;
            background: rgba(255, 255, 255, .94);
            box-shadow: 0 24px 70px rgba(21, 58, 53, .09);
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: inherit;
            font-size: 19px;
            font-weight: 800;
            text-decoration: none;
        }
        .brand-mark {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border-radius: 12px;
            background: #153a35;
            color: #fff;
        }
        .brand-light { color: #64877a; }
        .error-code {
            margin: 54px 0 12px;
            color: #638578;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: .14em;
        }
        h1 {
            max-width: 470px;
            margin: 0;
            font-size: clamp(36px, 7vw, 54px);
            letter-spacing: -.045em;
            line-height: 1.08;
        }
        p {
            margin: 18px 0 30px;
            color: #687a73;
            font-size: 17px;
            line-height: 1.65;
        }
        .home-link {
            display: inline-flex;
            min-height: 48px;
            align-items: center;
            padding: 0 21px;
            border-radius: 14px;
            background: #153a35;
            color: #fff;
            font-weight: 700;
            text-decoration: none;
        }
        .home-link:hover, .home-link:focus-visible { background: #24574e; }
    </style>
</head>
<body>
<main>
    <a class="brand" href="<?= $escape($homePath) ?>">
        <span class="brand-mark">L</span>
        <span>Licensure<span class="brand-light">ly</span></span>
    </a>
    <div class="error-code">ERROR <?= $escape($errorCode) ?></div>
    <h1><?= $escape($errorPage['title']) ?></h1>
    <p><?= $escape($errorPage['message']) ?> You can return to the homepage and continue reviewing.</p>
    <a class="home-link" href="<?= $escape($homePath) ?>">Back to homepage</a>
</main>
</body>
</html>
