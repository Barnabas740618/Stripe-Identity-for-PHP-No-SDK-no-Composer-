<?php

// =========================================
// CONFIG
// =========================================

$STRIPE_SECRET = "YOUR_SECRET_KEY_HERE"; // your secret key

// Fake user (hardcoded for demo)
$user = [
    "id" => 123,
    "name" => "John Doe",
    "email" => "john@example.com",
    "verify_session_id" => null,
];


// =========================================
// ROUTING
// =========================================

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'create_session':
        createVerificationSession($user, $STRIPE_SECRET);
        break;

    case 'result':
        showVerificationResult($user, $STRIPE_SECRET);
        break;

    default:
        showIndexPage($user);
        break;
}



// =========================================
// 1) INDEX PAGE
// =========================================

function showIndexPage($user)
{
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Stripe Identity Demo</title>
        <link rel="stylesheet"
              href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    </head>
    <body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-body text-center">

                <h2 class="mb-3">Stripe Identity Verification</h2>
                <p class="text-muted">Demo project – PHP, cURL, no SDK</p>

                <hr>

                <p><strong>User:</strong> <?= htmlspecialchars($user['name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>

                <form action="?action=create_session" method="POST">
                    <button class="btn btn-primary btn-lg mt-3">
                        Start Verification
                    </button>
                </form>

            </div>
        </div>
    </div>

    </body>
    </html>
    <?php
}



// =========================================
// 2) CREATE VERIFICATION SESSION
// =========================================

function createVerificationSession($user, $STRIPE_SECRET)
{
    $returnUrl = "http://localhost/identity.php?action=result&user_id=" . urlencode($user['id']);

    $data = http_build_query([
        "type" => "document",
        "return_url" => $returnUrl,
        "metadata[user_id]" => $user['id'],
    ]);

    $ch = curl_init("https://api.stripe.com/v1/identity/verification_sessions");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, $STRIPE_SECRET . ":");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        die("Stripe error: " . $error);
    }

    $session = json_decode($response, true);

    if (!isset($session['id'])) {
        echo "<pre>";
        print_r($session);
        echo "</pre>";
        die("Failed to create verification session");
    }

    file_put_contents("verify_session.txt", $session['id']);

    header("Location: " . $session['url']);
    exit;
}



// =========================================
// 3) RESULT PAGE
// =========================================

function showVerificationResult($user, $STRIPE_SECRET)
{
    if (!file_exists("verify_session.txt")) {
        die("No verification session found");
    }

    $sessionId = trim(file_get_contents("verify_session.txt"));

    $ch = curl_init("https://api.stripe.com/v1/identity/verification_sessions/" . urlencode($sessionId));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, $STRIPE_SECRET . ":");

    $response = curl_exec($ch);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        die("Stripe error: " . $error);
    }

    $session = json_decode($response, true);
    $status = $session['status'] ?? 'unknown';

    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Verification Result</title>
        <link rel="stylesheet"
              href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    </head>
    <body class="bg-light">

    <div class="container mt-5">
        <div class="card shadow-sm">
            <div class="card-body text-center">

                <h2>Verification Result</h2>
                <hr>

                <p><strong>User:</strong> <?= htmlspecialchars($user['name']) ?></p>
                <p><strong>Status:</strong>
                    <span class="badge bg-info text-dark"><?= htmlspecialchars($status) ?></span>
                </p>

                <pre class="text-start bg-light p-3 border rounded mt-4">
<?php print_r($session); ?>
                </pre>

            </div>
        </div>
    </div>

    </body>
    </html>
    <?php
}
