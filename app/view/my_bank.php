
<?php

require_once __DIR__ . '/../core/Session.php';

Session::requireLogin();

$_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Connect Bank | FinTrack</title>
</head>

<body>

    <h1>Connect Bank</h1>

    <input type="hidden" id="csrf_token"
        value="<?= htmlspecialchars(
            $_SESSION['csrf_token'],
            ENT_QUOTES,
            'UTF-8'
        ) ?>">

    <button id="connect-bank">
        Test Plaid Connection
    </button>

    <p id="result"></p>

    <script>

        const button = document.getElementById("connect-bank");

        button.addEventListener("click", async function () {

            const result = document.getElementById("result");

            const token = document.getElementById("csrf_token").value;

            try {

                const response = await fetch(
                    "/Fintrack/public/create_link_token.php",
                    {
                        method: "POST",
                        body: new URLSearchParams({
                            csrf_token: token
                        })
                    }
                );

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.error);
                }

                if (!data.link_token) {
                    throw new Error("Missing link token");
                }

                result.textContent =
                    "Plaid connection successful!";

            } catch (error) {

                result.textContent = error.message;

            }

        });

    </script>

</body>
</html>
