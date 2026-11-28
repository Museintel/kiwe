<?php

declare(strict_types=1);

function kiwe_test_gateway(string $root, string $method, string $route, array $body): array
{
    $file = $root . '/data/gateway.json';
    $state = json_decode(file_get_contents($file), true, flags: JSON_THROW_ON_ERROR);
    $fields = explode('?', $route, 2);
    $route = $fields[0];
    parse_str($fields[1] ?? '', $query);
    if ($route === '/payment_links') {
        if ($method === 'GET') {
            return ['payment_links' => array_values(array_filter($state['links'], static fn ($item) => $item['reference_id'] === $query['reference_id']))];
        }
        foreach ($state['links'] as $link) {
            if ($link['reference_id'] === $body['reference_id']) throw new RuntimeException('Duplicate payment link reference.');
        }
        $id = 'plink_Fixture' . (count($state['links']) + 1);
        $link = $body + ['id' => $id, 'status' => 'created', 'amount_paid' => 0, 'short_url' => 'https://rzp.io/i/' . $id];
        $state['links'][$id] = $link;
        $lost = $state['lose_link'] ?? false;
        $state['lose_link'] = false;
        file_put_contents($file, json_encode($state, JSON_THROW_ON_ERROR));
        if ($lost) throw new KiweCheckoutError('Razorpay is still confirming the payment link.', 503);
        return $link;
    }
    $path = explode('/', trim($route, '/'));
    if ($path[0] === 'payment_links') return $state['links'][$path[1]];
    if ($path[0] === 'payments') return $state['payments'][$path[1]] ?? throw new RuntimeException('Payment is missing from the fixture.');
    if ($path[0] === 'invoices' && $method === 'GET') {
        return $state['invoices'][$path[1]] ?? throw new KiweCheckoutError('The provider invoice is temporarily unavailable.', 503);
    }
    if ($path[0] === 'orders') {
        if (!isset($path[2])) return $state['orders'][$path[1]] ?? throw new RuntimeException('Order is missing from the fixture.');
        return ['items' => array_values(array_filter($state['payments'], static fn ($item) => $item['order_id'] === $path[1]))];
    }
    if ($path[0] === 'plans') {
        $amount = $state['plan_amounts'][$path[1]] ?? null;
        if ($amount === null) {
            $plan = json_decode(file_get_contents($root . '/client-plan.json'), true, flags: JSON_THROW_ON_ERROR);
            $amount = $plan[$path[1] === 'plan_ReferralFixture' ? 'referred' : 'direct']['renewalMinor'];
        }
        $period = $path[1] === 'plan_AnnualFixture' ? 'yearly' : 'monthly';
        return ['id' => $path[1], 'period' => $period, 'interval' => 1, 'item' => ['amount' => $amount, 'currency' => 'INR']];
    }
    if ($route === '/subscriptions' && $method === 'POST') {
        $id = 'sub_Fixture' . (count($state['subscriptions']) + 1);
        $state['subscriptions'][$id] = $body + ['id' => $id, 'status' => 'created', 'paid_count' => 0, 'short_url' => 'https://rzp.io/rzp/' . $id];
        file_put_contents($file, json_encode($state, JSON_THROW_ON_ERROR));
        return $state['subscriptions'][$id];
    }
    if ($path[0] === 'subscriptions') {
        if ($method === 'POST' && ($path[2] ?? '') === 'cancel') {
            $state['subscriptions'][$path[1]]['status'] = 'cancelled';
            file_put_contents($file, json_encode($state, JSON_THROW_ON_ERROR));
        }
        return $state['subscriptions'][$path[1]];
    }
    throw new RuntimeException('Unexpected fixture gateway operation.');
}

function kiwe_test_start(string $root, string $origin, string $token, string $action, array $body): array
{
    $url = $origin . '/projects/api/' . $action;
    $headers = ['Content-Type: application/json', 'Authorization: Bearer ' . $token];
    $content = json_encode($body, JSON_THROW_ON_ERROR);
    $socket = getenv('KIWE_BILLING_TEST_START_SOCKET');
    if ($socket !== false && $socket !== '') {
        $request = curl_init($url);
        curl_setopt_array($request, [
            CURLOPT_UNIX_SOCKET_PATH => $socket, CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_POST => true, CURLOPT_POSTFIELDS => $content, CURLOPT_HTTPHEADER => $headers, CURLOPT_TIMEOUT => 5,
        ]);
        try {
            $reply = curl_exec($request);
        } finally {
            curl_close($request);
        }
    } else {
        $opts = stream_context_create(['http' => [
            'method' => 'POST', 'header' => $headers,
            'content' => $content, 'timeout' => 5, 'ignore_errors' => true,
        ]]);
        $reply = file_get_contents($url, false, $opts);
    }
    if (!is_string($reply)) throw new KiweCheckoutError('Start is still opening your project.', 503);
    $data = json_decode($reply, true, flags: JSON_THROW_ON_ERROR);
    if (isset($data['error'])) throw new KiweCheckoutError('Start fixture response: ' . $data['error'], 503);
    $flag = $root . '/data/lose-start';
    if ($action === 'purchases' && is_file($flag)) {
        unlink($flag);
        throw new KiweCheckoutError('Start is still opening your project.', 503);
    }
    return $data;
}
