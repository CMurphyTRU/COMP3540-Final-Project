<?php 

function savePaymentInformation($conn, $userId) {
    $provider = "demo";
    $cardType = "Visa";
    $lastFour = "4242";
    $expiryMonth = 12;
    $expiryYear = 2028;

    $paymentToken = "demo_" . bin2hex(random_bytes(32));

    $sql = "INSERT INTO payment_information (
                user_id,
                payment_provider,
                card_type,
                card_last_four,
                expiry_month,
                expiry_year,
                payment_token,
                created_at,
                created_by
                ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "isssiisi",
        $userId,
        $provider,
        $cardType,
        $lastFour,
        $expiryMonth,
        $expiryYear,
        $paymentToken,
        $userId
    );

    $stmt->execute();

    $paymentId = $conn->insert_id;

    $stmt->close();

    return $paymentId;
}
