<?php
declare(strict_types=1);

require_once __DIR__ . '/../core/Model.php';

class Invoice extends Model
{
    protected static string $table = 'invoices';

    // Calculate tax, discount and total for one invoice
    public static function calculateTotal(array $invoice): array
    {
        $amount           = (float) $invoice['amount'];
        $taxRate          = (float) $invoice['tax_rate'];
        $discountRate     = (float) $invoice['discount_rate'];

        $taxAmount        = $amount * $taxRate / 100;
        $discountAmount   = $amount * $discountRate / 100;
        $total            = $amount + $taxAmount - $discountAmount;

        return [
            'amount'          => $amount,
            'tax_rate'        => $taxRate,
            'tax_amount'      => $taxAmount,
            'discount_rate'   => $discountRate,
            'discount_amount' => $discountAmount,
            'total'           => $total
        ];
    }

    // Find an invoice by token
    public static function findByToken(string $token): array|false
    {
        $stmt = static::$pdo->prepare(
            "SELECT * FROM invoices WHERE token = :token"
        );
        $stmt->execute(['token' => $token]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Get invoices filtered by status
    public static function findByStatus(string $status): array
    {
        $stmt = static::$pdo->prepare(
            "SELECT * FROM invoices WHERE status = :status"
        );
        $stmt->execute(['status' => $status]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function jsonSerialize(): mixed
    {
        return get_object_vars($this);
    }
}