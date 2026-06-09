<?php
if (!defined('ABSPATH')) exit;

/* ============================================================
 * HELPERS
 * ============================================================
 */

function ilika_get_post_bool($value) {
    return in_array($value, array('yes', '1', 1, true), true);
}

/* ============================================================
 * PRODUCTOS - PROMO MODO
 * ============================================================
 */

add_action('woocommerce_product_options_general_product_data', function () {

    woocommerce_wp_checkbox(array(
        'id'          => '_promo_modo',
        'label'       => 'Promo MODO',
        'description' => 'Este producto participa en promociones MODO'
    ));
});

add_action('woocommerce_process_product_meta', function ($product_id) {

    $valor = isset($_POST['_promo_modo']) ? 'yes' : 'no';

    update_post_meta($product_id, '_promo_modo', $valor);
});


/* ============================================================
 * CATEGORÍAS - PROMO MODO
 * ============================================================
 */

add_action('product_cat_add_form_fields', function () { ?>

    <div class="form-field">
        <label>Promo MODO</label>
        <input type="checkbox" name="promo_modo" value="1">
        <p>Aplica promo MODO a todos los productos de esta categoría</p>
    </div>

<?php });

add_action('product_cat_edit_form_fields', function ($term) {

    $valor = get_term_meta($term->term_id, 'promo_modo', true);
    ?>

    <tr class="form-field">
        <th scope="row">Promo MODO</th>
        <td>
            <input type="checkbox" name="promo_modo" value="1" <?php checked($valor, '1'); ?>>
            <p class="description">Aplica promo MODO a esta categoría</p>
        </td>
    </tr>

<?php });

add_action('created_product_cat', 'ilika_guardar_categoria_modo');
add_action('edited_product_cat', 'ilika_guardar_categoria_modo');

function ilika_guardar_categoria_modo($term_id) {
    update_term_meta(
        $term_id,
        'promo_modo',
        isset($_POST['promo_modo']) ? '1' : '0'
    );
}


/* ============================================================
 * FUNCIÓN CENTRAL: ¿ES PROMO MODO?
 * ============================================================
 */

function ilika_producto_tiene_modo($product_id) {

    if (get_post_meta($product_id, '_promo_modo', true) === 'yes') {
        return true;
    }

    $categorias = get_the_terms($product_id, 'product_cat');

    if (empty($categorias) || is_wp_error($categorias)) {
        return false;
    }

    foreach ($categorias as $cat) {

        if (get_term_meta($cat->term_id, 'promo_modo', true) === '1') {
            return true;
        }
    }

    return false;
}


/* ============================================================
 * BADGE PRODUCTO INDIVIDUAL
 * ============================================================
 */

add_action('woocommerce_single_product_summary', function () {

    global $product;
    if (!$product) return;

    if (!ilika_producto_tiene_modo($product->get_id())) return;

    echo '<div class="ilika-modo-badge">
        🔥 Promo MODO disponible
    </div>';

}, 11);


/* ============================================================
 * BADGE CATALOGO
 * ============================================================
 */

add_action('woocommerce_before_shop_loop_item_title', function () {

    global $product;
    if (!$product) return;

    if (!ilika_producto_tiene_modo($product->get_id())) return;

    echo '<div class="ilika-modo-badge-loop">
        🔥 MODO
    </div>';

}, 5);


/* ============================================================
 * SHORTCODE [promos_modo]
 * ============================================================
 */

add_shortcode('promos_modo', function () {

    $productos = wc_get_products(array(
        'limit'  => -1,
        'status' => 'publish',
    ));

    if (empty($productos)) return '';

    ob_start();

    echo '<div class="ilika-modo-grid">';

    foreach ($productos as $producto) {

        if (!ilika_producto_tiene_modo($producto->get_id())) {
            continue;
        }

        $GLOBALS['product'] = $producto;

        echo '<div class="ilika-modo-item">';

        wc_get_template_part('content', 'product');

        echo '</div>';
    }

    echo '</div>';

    return ob_get_clean();
});

/* ============================================================
 * GATEWAY: PROMO MODO (FIX COMPATIBLE WOOCOMMERCE MODERNO)
 * ============================================================
 */

// 1. Cargar clase siempre disponible
add_action('init', function () {

    if (!class_exists('WC_Payment_Gateway')) return;

    if (class_exists('WC_Gateway_Promo_Modo')) return;

    class WC_Gateway_Promo_Modo extends WC_Payment_Gateway {

        public function __construct() {

            $this->id = 'promo_modo';
            $this->title = 'Promo MODO';
            $this->method_title = 'Promo MODO';
            $this->method_description = 'Pago con promoción MODO';

            $this->has_fields = false;

            $this->supports = array('products');

            $this->init_form_fields();
            $this->init_settings();

            add_action(
                'woocommerce_update_options_payment_gateways_' . $this->id,
                array($this, 'process_admin_options')
            );
        }

        public function init_form_fields() {

            $this->form_fields = array(
                'enabled' => array(
                    'title'   => 'Activar',
                    'type'    => 'checkbox',
                    'label'   => 'Habilitar Promo MODO',
                    'default' => 'yes'
                )
            );
        }

        public function process_payment($order_id) {

            $order = wc_get_order($order_id);

            $order->update_status(
                'on-hold',
                'Pedido en validación MODO'
            );

            wc_reduce_stock_levels($order_id);

            WC()->cart->empty_cart();

            return array(
                'result'   => 'success',
                'redirect' => $this->get_return_url($order)
            );
        }
    }
});


// 2. Registrar gateway correctamente
add_filter('woocommerce_payment_gateways', function ($gateways) {

    if (!in_array('WC_Gateway_Promo_Modo', $gateways)) {
        $gateways[] = 'WC_Gateway_Promo_Modo';
    }

    return $gateways;
});