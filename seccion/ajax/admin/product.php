<?php
require __DIR__ . '/vendor/autoload.php';

use Automattic\WooCommerce\Client;

$woocommerce = new Client(
    'https://caveshop.com.mx',
    'ck_4e4414140ddb15b00d81149deede6e53530d9f95',
    'cs_79c31f99449f85888d1922d824d04ae241e70dd7',
    [
        'wp_api' => true,
        'version' => 'wc/v3',
        'query_string_auth' => true // Force Basic Authentication as query string true and using under HTTPS
    ]
);
?>

<?php echo json_encode($woocommerce->get('orders', array('per_page' => 100, 'after' => '2023-12-08T07:52:45', 'before' => '2024-01-17T07:51:55'))); ?>