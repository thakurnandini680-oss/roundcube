<?php

$rcmail = rcmail::get_instance();
$db = $rcmail->get_dbh();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $customer = trim($_POST['customer_name'] ?? '');
    $amount = (float)($_POST['amount'] ?? 0);
    $method = trim($_POST['payment_method'] ?? '');

    if ($customer === '' || $amount <= 0 || !in_array($method, ['UPI', 'Card', 'Net Banking'], true)) {
        $rcmail->output->show_message('Invalid payment details.', 'error');
    } else {

        $transaction = 'DEMO-' . strtoupper(bin2hex(random_bytes(5)));
        $status = (random_int(1, 10) <= 8) ? 'Success' : 'Failed';

        $db->query(
            "INSERT INTO payment_transactions
            (transaction_id, customer_name, amount, payment_method, status)
            VALUES (?, ?, ?, ?, ?)",
            $transaction,
            $customer,
            $amount,
            $method,
            $status
        );

        $rcmail->output->show_message(
            'Demo payment status: ' . $status . ' | Transaction ID: ' . $transaction,
            $status === 'Success' ? 'confirmation' : 'error'
        );
    }
}

