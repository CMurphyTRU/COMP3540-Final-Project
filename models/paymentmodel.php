<?php 

function savePaymentInformation($conn, $userId, $cardLastFour, $expiryDate, $cardholderName) {
    if (!is_string($cardLastFour) || !preg_match('/^[0-9]{4}$/', $cardLastFour))
    {
        throw new InvalidArgumentException("Invalid saved card number suffix.");
    }

    if (!is_string($cardholderName))
    {
        throw new InvalidArgumentException("Invalid saved cardholder name.");
    }

    $cardholderName = trim($cardholderName);

    if (preg_match('/^.{1,150}$/us', $cardholderName) !== 1)
    {
        throw new InvalidArgumentException("Invalid saved cardholder name.");
    }

    if (!is_string($expiryDate) || !preg_match('/^(0[1-9]|1[0-2])\/([0-9]{2}|[0-9]{4})$/', $expiryDate, $expiryParts))
    {
        throw new InvalidArgumentException("Invalid saved card expiration date.");
    }

    $provider = "demo";
    $cardType = "Card";
    $expiryMonth = (int)$expiryParts[1];
    $expiryYear = (int)$expiryParts[2];

    if (strlen($expiryParts[2]) === 2)
    {
        $expiryYear += 2000;
    }

    $paymentToken = "demo_" . bin2hex(random_bytes(32));

    $sql = "INSERT INTO payment_information (
                user_id,
                payment_provider,
                card_type,
                cardholder_name,
                card_last_four,
                expiry_month,
                expiry_year,
                payment_token,
                created_at,
                created_by
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "issssiisi",
        $userId,
        $provider,
        $cardType,
        $cardholderName,
        $cardLastFour,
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
