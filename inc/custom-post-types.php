<?php

function create_flower_shop_post_types() {
    // Products CPT
    register_post_type('products', array(
        'labels' => array(
            'name' => __('Ürünler', 'flower-shop'),
            'singular_name' => __('Ürün', 'flower-shop')
        ),
        'public' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-cart',
    ));

    // Testimonials CPT
    register_post_type('testimonials', array(
        'labels' => array(
            'name' => __('Müşteri Yorumları', 'flower-shop'),
            'singular_name' => __('Yorum', 'flower-shop')
        ),
        'public' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-format-quote',
    ));

    // Team Members CPT
    register_post_type('team_members', array(
        'labels' => array(
            'name' => __('Ekip Üyeleri', 'flower-shop'),
            'singular_name' => __('Ekip Üyesi', 'flower-shop')
        ),
        'public' => true,
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-groups',
    ));
}
add_action('init', 'create_flower_shop_post_types');

function create_product_taxonomy() {
    $labels = array(
        'name'              => _x( 'Ürün Kategorileri', 'taxonomy general name', 'flower-shop' ),
        'singular_name'     => _x( 'Ürün Kategorisi', 'taxonomy singular name', 'flower-shop' ),
        'search_items'      => __( 'Kategori Ara', 'flower-shop' ),
        'all_items'         => __( 'Tüm Kategoriler', 'flower-shop' ),
        'parent_item'       => __( 'Üst Kategori', 'flower-shop' ),
        'parent_item_colon' => __( 'Üst Kategori:', 'flower-shop' ),
        'edit_item'         => __( 'Kategoriyi Düzenle', 'flower-shop' ),
        'update_item'       => __( 'Kategoriyi Güncelle', 'flower-shop' ),
        'add_new_item'      => __( 'Yeni Kategori Ekle', 'flower-shop' ),
        'new_item_name'     => __( 'Yeni Kategori Adı', 'flower-shop' ),
        'menu_name'         => __( 'Kategoriler', 'flower-shop' ),
    );

    $args = array(
        'hierarchical'      => true, // Makes it behave like categories
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'urun-kategorisi' ), // URL slug for this taxonomy
        'show_in_rest'      => true, // Important for block editor
    );

    register_taxonomy( 'product_category', array( 'products' ), $args );
}
add_action( 'init', 'create_product_taxonomy', 0 );

// Add Meta Box for Product Price
function add_product_price_metabox() {
    add_meta_box(
        'product_price_metabox',
        __('Ürün Fiyatı', 'flower-shop'),
        'display_product_price_metabox',
        'products', // CPT slug
        'side', // position
        'default'
    );
}
add_action('add_meta_boxes', 'add_product_price_metabox');

// Display the Meta Box
function display_product_price_metabox($post) {
    // Add a nonce field so we can check for it later.
    wp_nonce_field('product_price_nonce', 'product_price_nonce_field');

    $price = get_post_meta($post->ID, '_price', true);
    ?>
    <label for="product_price_field"><?php _e('Fiyat (TL)', 'flower-shop'); ?></label>
    <input type="text" id="product_price_field" name="product_price_field" value="<?php echo esc_attr($price); ?>" size="25" />
    <?php
}

// Save the Meta Box data
function save_product_price_metabox_data($post_id) {
    // Check if our nonce is set.
    if (!isset($_POST['product_price_nonce_field'])) {
        return;
    }

    // Verify that the nonce is valid.
    if (!wp_verify_nonce($_POST['product_price_nonce_field'], 'product_price_nonce')) {
        return;
    }

    // If this is an autosave, our form has not been submitted, so we don't want to do anything.
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check the user's permissions.
    if (isset($_POST['post_type']) && 'products' == $_POST['post_type']) {
        if (!current_user_can('edit_page', $post_id)) {
            return;
        }
    } else {
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
    }

    /* OK, it's safe for us to save the data now. */
    
    // Make sure that it is set.
    if (!isset($_POST['product_price_field'])) {
        return;
    }

    // Sanitize user input.
    $my_data = sanitize_text_field($_POST['product_price_field']);

    // Update the meta field in the database.
    update_post_meta($post_id, '_price', $my_data);
}
add_action('save_post', 'save_product_price_metabox_data');

// Add Meta Box for Product Stock Status
function add_product_stock_status_metabox() {
    add_meta_box(
        'product_stock_status_metabox',
        __('Stok Adedi', 'flower-shop'),
        'display_product_stock_status_metabox',
        'products',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'add_product_stock_status_metabox');

// Display the Meta Box
function display_product_stock_status_metabox($post) {
    wp_nonce_field('product_stock_status_nonce', 'product_stock_status_nonce_field');
    $stock_status = get_post_meta($post->ID, '_stock_status', true);
    ?>
    <label for="product_stock_status_field"><?php _e('Stok Adedi', 'flower-shop'); ?></label>
    <input type="number" id="product_stock_status_field" name="product_stock_status_field" value="<?php echo esc_attr($stock_status); ?>" placeholder="Örn: 15" size="25" />
    <?php
}

// Save the Meta Box data
function save_product_stock_status_metabox_data($post_id) {
    if (!isset($_POST['product_stock_status_nonce_field']) || !wp_verify_nonce($_POST['product_stock_status_nonce_field'], 'product_stock_status_nonce')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (!isset($_POST['product_stock_status_field'])) {
        return;
    }
    $my_data = sanitize_text_field($_POST['product_stock_status_field']);
    update_post_meta($post_id, '_stock_status', $my_data);
}
add_action('save_post', 'save_product_stock_status_metabox_data');

?>