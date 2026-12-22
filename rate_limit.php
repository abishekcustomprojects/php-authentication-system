
<?php

function checkRateLimit(
    PDO $conn,
    string $action,
    string $identifier,
    int $maxAttempts = 5,
    int $windowMinutes = 15
): bool {

    $windowMinutes = max(1, $windowMinutes);

    $sql = "SELECT COUNT(*) FROM login_attempts
            WHERE action = ?
            AND identifier = ?
            AND attempted_at > DATE_SUB(
                NOW(), INTERVAL $windowMinutes MINUTE
            )";

    $stmt = $conn->prepare($sql);
    $stmt->execute([$action, $identifier]);

    $attempts = (int) $stmt->fetchColumn();

    return $attempts < $maxAttempts;
}


function recordAttempt(
    PDO $conn,
    string $action,
    string $identifier
): void {

    $stmt = $conn->prepare(
        "INSERT INTO login_attempts
         (action, identifier, attempted_at)
         VALUES (?, ?, NOW())"
    );

    $stmt->execute([$action, $identifier]);
}


function clearAttempts(
    PDO $conn,
    string $action,
    string $identifier
): void {

    $stmt = $conn->prepare(
        "DELETE FROM login_attempts
         WHERE action = ? AND identifier = ?"
    );

    $stmt->execute([$action, $identifier]);
}
