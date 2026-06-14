<?php
// Exit if accessed directly
if ( !defined( 'ABSPATH' ) ) exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if ( !function_exists( 'chld_thm_cfg_locale_css' ) ):
    function chld_thm_cfg_locale_css( $uri ){
        if ( empty( $uri ) && is_rtl() && file_exists( get_template_directory() . '/rtl.css' ) )
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter( 'locale_stylesheet_uri', 'chld_thm_cfg_locale_css' );
         
if ( !function_exists( 'child_theme_configurator_css' ) ):
    function child_theme_configurator_css() {
        wp_enqueue_style( 'chld_thm_cfg_child', trailingslashit( get_stylesheet_directory_uri() ) . 'style.css', array( 'astra-theme-css','woocommerce-layout','woocommerce-smallscreen','woocommerce-general' ) );
    }
endif;
add_action( 'wp_enqueue_scripts', 'child_theme_configurator_css', 10 );

// END ENQUEUE PARENT ACTION
// 

/* =====================================================
   TÍTULO PERSONALIZADO SHOP / CATEGORÍAS
   ===================================================== */

remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );

add_action( 'woocommerce_before_shop_loop', 'ilika_custom_shop_title', 5 );

function ilika_custom_shop_title() {

    if ( is_shop() ) {
        echo '<h1 class="ilika-shop-title">Toda nuestra colección</h1>';
    }

    if ( is_product_category() ) {
        echo '<h1 class="ilika-shop-title">' . single_term_title('', false) . '</h1>';
    }
}

add_filter( 'astra_page_layout', 'ilika_shop_force_sidebar_layout', 999 );

function ilika_shop_force_sidebar_layout( $layout ) {
    if ( is_admin() || ! function_exists( 'is_shop' ) ) {
        return $layout;
    }

    if ( is_shop() || is_product_taxonomy() ) {
        return 'left-sidebar';
    }

    return $layout;
}


function whatsapp_floating_button() {
    ?>

    <a href="https://wa.me/5492657582700?text=Hola%20vengo de Illika Web%20y quiero consultar sobre el producto: "
       class="whatsapp-float"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="WhatsApp">

       💬

    </a>

    <?php
}
add_action('wp_footer', 'whatsapp_floating_button');

/**
 * ============================================================
 * CAMPO PERSONALIZADO: PRECIO TRANSFERENCIA
 * ============================================================
 */

add_action('woocommerce_product_options_pricing', function () {

    woocommerce_wp_text_input(array(
        'id' => '_precio_transferencia',
        'label' => 'Precio transferencia',
        'desc_tip' => true,
        'description' => 'Precio para transferencia bancaria o efectivo.'
    ));

});

add_action('woocommerce_process_product_meta', function ($post_id) {

    if (isset($_POST['_precio_transferencia'])) {

        update_post_meta(
            $post_id,
            '_precio_transferencia',
            wc_clean($_POST['_precio_transferencia'])
        );
    }

});

/**
 * ============================================================
 * MOSTRAR PRECIOS EN PRODUCTO Y CATÁLOGO
 * ============================================================
 */

add_filter('woocommerce_get_price_html', function ($price_html, $product) {

    if (is_admin()) {
        return $price_html;
    }

    $precio_tarjeta = (float) $product->get_price();

    $precio_transferencia = get_post_meta(
        $product->get_id(),
        '_precio_transferencia',
        true
    );

    if (empty($precio_transferencia)) {
        return $price_html;
    }

    ob_start();
    ?>

    <div class="illika-precios">

        <div style="
            font-size:18px;
            font-weight:700;
            color:#198754;
            margin-bottom:4px;
        ">
            <?php echo wc_price($precio_transferencia); ?>
            transferencia / efectivo
        </div>

        <div style="
            font-size:15px;
            color:#666;
        ">
            <?php echo wc_price($precio_tarjeta); ?>
            tarjeta
        </div>

    </div>

    <?php

    return ob_get_clean();

}, 100, 2);

/**
 * ============================================================
 * DESCUENTO AUTOMÁTICO
 * BACS = Transferencia bancaria
 * COD  = Efectivo / Contra reembolso
 * ============================================================
 */

add_action('woocommerce_cart_calculate_fees', function ($cart) {

    if (is_admin() && !defined('DOING_AJAX')) {
        return;
    }

    if (!WC()->session) {
        return;
    }

    $payment_method = WC()->session->get('chosen_payment_method');

    if (!in_array($payment_method, array('bacs', 'cod'))) {
        return;
    }

    $descuento_total = 0;

    foreach ($cart->get_cart() as $item) {

        $product_id = $item['product_id'];

        $precio_transferencia = get_post_meta(
            $product_id,
            '_precio_transferencia',
            true
        );

        if (!$precio_transferencia) {
            continue;
        }

        $precio_actual = $item['data']->get_price();

        $cantidad = $item['quantity'];

        $descuento_total += (
            ($precio_actual - $precio_transferencia)
            * $cantidad
        );
    }

    if ($descuento_total > 0) {

        $cart->add_fee(
            'Descuento transferencia / efectivo',
            -$descuento_total
        );

    }

});

/**
 * ============================================================
 * REFRESCAR CHECKOUT
 * ============================================================
 */

add_action('woocommerce_review_order_before_payment', function () {
?>
<script>
jQuery(function($){

    $('form.checkout').on(
        'change',
        'input[name="payment_method"]',
        function(){
            $('body').trigger('update_checkout');
        }
    );

});
</script>
<?php
});


/**
 * ============================================================
 * HOME / CATEGORÍAS
 * CAMBIAR "AGREGAR AL CARRITO" POR "VER PRODUCTO"
 * ============================================================
 */

add_filter('woocommerce_loop_add_to_cart_link', function($button, $product) {

    return sprintf(
        '<a href="%s" class="button">%s</a>',
        get_permalink($product->get_id()),
        __('Ver producto', 'woocommerce')
    );

}, 10, 2);


/**
 * ============================================================
 * BOTÓN COMPRAR AHORA
 * ============================================================
 */

add_action('woocommerce_after_add_to_cart_button', function () {

    global $product;

    if (!$product) {
        return;
    }

    echo '<a href="?buy-now=' . esc_attr($product->get_id()) . '"
            class="button alt illika-buy-now"
            style="
                margin-top:12px;
                width:100%;
                text-align:center;
                display:block;
            ">
            Comprar ahora
          </a>';

});


/**
 * ============================================================
 * COMPRAR AHORA
 * AGREGA AL CARRITO Y REDIRIGE AL CHECKOUT
 * SIN VACIAR EL CARRITO
 * ============================================================
 */

add_action('template_redirect', function () {

    if (empty($_GET['buy-now'])) {
        return;
    }

    if (!function_exists('WC')) {
        return;
    }

    $product_id = absint($_GET['buy-now']);

    if (!$product_id) {
        return;
    }

    WC()->cart->add_to_cart($product_id);

    wp_safe_redirect(wc_get_checkout_url());

    exit;

});

/**
 * ============================================================
 * CHECKOUT
 * ENLACE PARA MODIFICAR EL CARRITO
 * ============================================================
 */

add_action('woocommerce_before_checkout_form', function () {

    echo '<div style="
            margin-bottom:20px;
            padding:12px;
            border:1px solid #e5e5e5;
            border-radius:6px;
            background:#fafafa;
        ">
            <a href="' . esc_url(wc_get_cart_url()) . '" style="
                text-decoration:none;
                font-weight:600;
            ">
                ← Modificar carrito
            </a>
        </div>';

}, 5);


/* Ocultar Dashboard (Escritorio) */
add_filter('woocommerce_account_menu_items', function($items) {
    unset($items['dashboard']);
    return $items;
});

/* Redirigir /my-account/ a Pedidos */
add_action('template_redirect', function() {

    if (!is_user_logged_in() || !is_account_page()) {
        return;
    }

    global $wp;

    if (empty($wp->query_vars)) {
        wp_safe_redirect(wc_get_account_endpoint_url('orders'));
        exit;
    }

});

/* Después de iniciar sesión ir a Pedidos */
add_filter('woocommerce_login_redirect', function($redirect, $user) {
    return wc_get_account_endpoint_url('orders');
}, 10, 2);

/* Después de cerrar sesión volver a Mi Cuenta */
add_filter('logout_redirect', function($redirect_to, $requested_redirect_to, $user) {
    return wc_get_page_permalink('myaccount');
}, 10, 3);

require_once get_stylesheet_directory() . '/modo-promos.php';

