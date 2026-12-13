<?php
$translations = [
    'en' => [
        'shop' => 'Shop', 'cart' => 'Cart', 'my_orders' => 'My Orders',
        'logout' => 'Logout', 'checkout' => 'Checkout', 
        'contact_phone' => 'Contact Phone', 
        'phone_number' => 'Phone Number',   
        'country' => 'Select Country', 'delivery_method' => 'Delivery Method',
        'home_delivery' => 'Home Delivery', 'pickup' => 'Campus Pickup (Free - Ashesi only)',
        'address' => 'Delivery Address', 'total' => 'Total Amount to Pay',
        'pay_now' => 'Pay Now with Paystack', 'register' => 'Register', 'login' => 'Login',
        'login_to_shop' => 'Login to Shop', 
        'order_summary' => 'Order Summary',
        'subtotal' => 'Subtotal',
        'delivery_fee' => 'Delivery Fee',
        
        // My Orders Page
        'order' => 'Order',
        'placed_on' => 'Placed on',
        'contact_support' => 'Contact Support',
        'paid' => 'PAID',
        'shipped' => 'SHIPPED',
        'delivered' => 'DELIVERED',
        'items' => 'Items',
        'shipping_to' => 'Shipping To',
        'method' => 'Method',
        'total_paid' => 'Total Paid',
        'ghana_option' => 'Ghana (Local Delivery / Pickup)',
        'intl_option' => 'International',
        
        // Dynamic Progress Bar
        'ready_for_pickup' => 'READY FOR PICKUP',
        'picked_up' => 'PICKED UP',
        'out_for_delivery' => 'OUT FOR DELIVERY',
        
        // Homepage:
        'hero_title' => "Elegance in Every Thread",
        'hero_sub' => "Discover exclusive Mauritanian dresses and two-piece outfits.",
        'shop_now' => "Shop Now",
        'featured' => "Featured Products",
        'categories' => "Categories",
        'no_products' => "No dresses available right now.",
        
        // The forms:
        'email' => 'Email Address',
        'password' => 'Password',
        'full_name' => 'Full Name',
        'city' => 'City',
        'create_account' => 'Create an Account',
        'welcome_back' => 'Welcome Back',
        'no_account' => "Don't have an account?",
        'have_account' => "Already have an account?",
        'password_rule' => 'Must be at least 8 characters, including 1 letter and 1 number.',
        'category' => 'Category',
        'stock' => 'Stock Available',
        'description' => 'Description',
        'fabric' => 'Fabric',
        'available_sizes' => 'Available Sizes',
        'select_size' => 'Select Size',
        'choose_size' => '-- Choose a Size --',
        'quantity' => 'Quantity',
        'add_to_cart' => 'Add to Cart',
    ],
    'fr' => [
        'shop' => 'Boutique', 'cart' => 'Panier', 'my_orders' => 'Mes Commandes',
        'logout' => 'Déconnexion', 'checkout' => 'Paiement', 
        'contact_phone' => 'Téléphone', 
        'phone_number' => 'Numéro de téléphone',
        'country' => 'Choisir le Pays', 'delivery_method' => 'Mode de livraison',
        'home_delivery' => 'Livraison à domicile', 'pickup' => 'Retrait sur le campus (Gratuit - Ashesi)',
        'address' => 'Adresse de livraison', 'total' => 'Montant total à payer',
        'pay_now' => 'Payer avec Paystack', 'register' => 'S\'inscrire', 'login' => 'Connexion',
        'login_to_shop' => 'Se connecter pour acheter', 
        'order_summary' => 'Récapitulatif',
        'subtotal' => 'Sous-total',
        'delivery_fee' => 'Frais de livraison',
        
        // My Orders Page
        'order' => 'Commande',
        'placed_on' => 'Passée le',
        'contact_support' => 'Contacter le Support',
        'paid' => 'PAYÉ',
        'shipped' => 'EXPÉDIÉ',
        'delivered' => 'LIVRÉ',
        'items' => 'Articles',
        'shipping_to' => 'Livraison à',
        'method' => 'Méthode',
        'total_paid' => 'Total Payé',
        'ghana_option' => 'Ghana (Livraison Locale / Retrait)',
        'intl_option' => 'International',
        
        // Dynamic Progress Bar
        'ready_for_pickup' => 'PRÊT POUR LE RETRAIT',
        'picked_up' => 'RETIRÉ',
        'out_for_delivery' => 'EN COURS DE LIVRAISON',
        
        // Homepage:
        'hero_title' => "L'Élégance dans Chaque Fil",
        'hero_sub' => "Découvrez des robes mauritaniennes exclusives et des tenues en deux pièces.",
        'shop_now' => "Acheter Maintenant",
        'featured' => "Produits Vedettes",
        'categories' => 'Catégories',
        'no_products' => "Aucune robe disponible pour le moment.",
        
        // The forms:
        'email' => 'Adresse E-mail',
        'password' => 'Mot de passe',
        'full_name' => 'Nom Complet',
        'city' => 'Ville',
        'create_account' => 'Créer un Compte',
        'welcome_back' => 'Bon Retour',
        'no_account' => "Vous n'avez pas de compte ?",
        'have_account' => "Vous avez déjà un compte ?",
        'password_rule' => 'Doit contenir au moins 8 caractères, dont 1 lettre et 1 chiffre.',
        'category' => 'Catégorie',
        'stock' => 'Stock Disponible',
        'description' => 'Description',
        'fabric' => 'Tissu',
        'available_sizes' => 'Tailles Disponibles',
        'select_size' => 'Choisir la Taille',
        'choose_size' => '-- Choisir une Taille --',
        'quantity' => 'Quantité',
        'add_to_cart' => 'Ajouter au Panier',
    ]
];
function __($key) {
    global $translations;
    $lang = $_SESSION['lang'] ?? 'en';
    return $translations[$lang][$key] ?? $key;
}
?>