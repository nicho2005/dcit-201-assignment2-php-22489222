<?php

declare(strict_types=1);

// Name: Nicholas
// Student ID: 22489222
// Question 3: Polymorphism - Checkout Payment Methods


enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}


interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}


class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must be 10 digits and start with 0."
            );
        }
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->network->value})";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}


class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
    }

    public function getName(): string
    {
        return "Card ending in " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}


class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}


class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {
    }

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}


function checkout(
    PaymentMethod $method,
    float $amount
): string {
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return
        "Payment Method: " . $method->getName() . "\n" .
        "Amount: GHS " . number_format($amount, 2) . "\n" .
        "Fee: GHS " . number_format($fee, 2) . "\n" .
        "Total: GHS " . number_format($total, 2) . "\n";
}


echo "CAMPUS SHOP CHECKOUT\n";
echo "====================\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00);
    echo "--------------------\n";

    $totalFees += $payment->getFee(200.00);
}

echo "\nTOTAL PAYMENT FEES: GHS "
    . number_format($totalFees, 2) . "\n";


echo "\nINVALID MOBILE MONEY TEST\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}