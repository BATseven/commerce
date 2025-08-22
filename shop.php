<?php
// Simulated product data
$products = [
    ['id' => 1, 'name' => 'Piqué Biker Jacket', 'image' => 'img/product/product-1.jpg', 'price' => 67.24, 'category' => 'new-arrivals', 'is_new' => true, 'rating' => 0],
    ['id' => 2, 'name' => 'Piqué Biker Jacket', 'image' => 'img/product/product-2.jpg', 'price' => 67.24, 'category' => 'hot-sales', 'is_new' => false, 'rating' => 0],
    ['id' => 3, 'name' => 'Multi-pocket Chest Bag', 'image' => 'img/product/product-3.jpg', 'price' => 43.48, 'category' => 'new-arrivals', 'is_sale' => true, 'rating' => 4],
    ['id' => 4, 'name' => 'Diagonal Textured Cap', 'image' => 'img/product/product-4.jpg', 'price' => 60.90, 'category' => 'hot-sales', 'is_new' => false, 'rating' => 0],
    ['id' => 5, 'name' => 'Lether Backpack', 'image' => 'img/product/product-5.jpg', 'price' => 31.37, 'category' => 'new-arrivals', 'is_new' => false, 'rating' => 0],
    ['id' => 6, 'name' => 'Ankle Boots', 'image' => 'img/product/product-6.jpg', 'price' => 98.49, 'category' => 'hot-sales', 'is_new' => false, 'is_sale' => true, 'rating' => 4],
    ['id' => 7, 'name' => 'T-shirt Contrast Pocket', 'image' => 'img/product/product-7.jpg', 'price' => 49.66, 'category' => 'new-arrivals', 'is_new' => false, 'rating' => 0],
    ['id' => 8, 'name' => 'Basic Flowing Scarf', 'image' => 'img/product/product-8.jpg', 'price' => 26.28, 'category' => 'hot-sales', 'is_new' => false, 'rating' => 0],
    ['id' => 9, 'name' => 'Piqué Biker Jacket', 'image' => 'img/product/product-1.jpg', 'price' => 67.24, 'category' => 'new-arrivals', 'is_new' => true, 'rating' => 0],
    ['id' => 10, 'name' => 'Multi-pocket Chest Bag', 'image' => 'img/product/product-3.jpg', 'price' => 43.48, 'category' => 'new-arrivals', 'is_sale' => true, 'rating' => 4],
    ['id' => 11, 'name' => 'Diagonal Textured Cap', 'image' => 'img/product/product-4.jpg', 'price' => 60.90, 'category' => 'hot-sales', 'is_new' => false, 'rating' => 0],
    ['id' => 12, 'name' => 'Ankle Boots', 'image' => 'img/product/product-6.jpg', 'price' => 98.49, 'category' => 'hot-sales', 'is_new' => false, 'is_sale' => true, 'rating' => 4]
];

// Simulated filter options
$categories = ['Men (20)', 'Women (20)', 'Bags (20)', 'Clothing (20)', 'Shoes (20)', 'Accessories (20)', 'Kids (20)'];
$brands = ['Louis Vuitton', 'Chanel', 'Hermes', 'Gucci'];
$price_ranges = ['$0.00 - $50.00', '$50.00 - $100.00', '$100.00 - $150.00', '$150.00 - $200.00', '$200.00 - $250.00', '250.00+'];
$sizes = ['xs', 's', 'm', 'xl', '2xl', 'xxl', '3xl', '4xl'];
$colors = ['black', 'white', 'red', 'blue', 'green', 'yellow', 'purple', 'grey', 'orange'];
$tags = ['Product', 'Bags', 'Shoes', 'Fashio', 'Clothing', 'Hats', 'Accessories'];

// Simulated cart count and total
$cart_count = 0;
$cart_total = 0.00;

// Pagination logic
$items_per_page = 12;
$total_items = count($products);
$total_pages = ceil($total_items / $items_per_page);
$current_page = isset($_GET['page']) ? max(1, min($total_pages, (int)$_GET['page'])) : 1;
$offset = ($current_page - 1) * $items_per_page;
$paginated_products = array_slice($products, $offset, $items_per_page);
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Male_Fashion Template">
    <meta name="keywords" content="Male_Fashion, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Male-Fashion | Shop</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Nunito+Sans:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Css Styles -->
    <link rel="stylesheet" href="css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="css/magnific-popup.css" type="text/css">
    <link rel="stylesheet" href="css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="css/style.css" type="text/css">
</head>
<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>

    <!-- Offcanvas Menu Begin -->
    <div class="offcanvas-menu-overlay"></div>
    <div class="offcanvas-menu-wrapper">
        <div class="offcanvas__option">
            <div class="offcanvas__links">
                <a href="login.php">Sign in</a>
                <a href="faq.php">FAQs</a>
            </div>
            <div class="offcanvas__top__hover">
                <span>Usd <i class="arrow_carrot-down"></i></span>
                <ul>
                    <li>USD</li>
                    <li>EUR</li>
                    <li>USD</li>
                </ul>
            </div>
        </div>
        <div class="offcanvas__nav__option">
            <a href="#" class="search-switch"><img src="img/icon/search.png" alt=""></a>
            <a href="wishlist.php"><img src="img/icon/heart.png" alt=""></a>
            <a href="cart.php"><img src="img/icon/cart.png" alt=""> <span><?php echo $cart_count; ?></span></a>
            <div class="price">$<?php echo number_format($cart_total, 2); ?></div>
        </div>
        <div id="mobile-menu-wrap"></div>
        <div class="offcanvas__text">
            <p>Free shipping, 30-day return or refund guarantee.</p>
        </div>
    </div>
    <!-- Offcanvas Menu End -->

    <!-- Header Section Begin -->
    <header class="header">
        <div class="header__top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-6 col-md-7">
                        <div class="header__top__left">
                            <p>Free shipping, 30-day return or refund guarantee.</p>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-5">
                        <div class="header__top__right">
                            <div class="header__top__links">
                                <a href="login.php">Sign in</a>
                                <a href="faq.php">FAQs</a>
                            </div>
                            <div class="header__top__hover">
                                <span>Usd <i class="arrow_carrot-down"></i></span>
                                <ul>
                                    <li>USD</li>
                                    <li>EUR</li>
                                    <li>USD</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-3">
                    <div class="header__logo">
                        <a href="index.php"><img src="img/logo.png" alt=""></a>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6">
                    <nav class="header__menu mobile-menu">
                        <ul>
                            <li><a href="index.php">Home</a></li>
                            <li class="active"><a href="shop.php">Shop</a></li>
                            <li><a href="#">Pages</a>
                                <ul class="dropdown">
                                    <li><a href="about.php">About Us</a></li>
                                    <li><a href="shop-details.php">Shop Details</a></li>
                                    <li><a href="cart.php">Shopping Cart</a></li>
                                    <li><a href="checkout.php">Check Out</a></li>
                                    <li><a href="blog-details.php">Blog Details</a></li>
                                </ul>
                            </li>
                            <li><a href="blog.php">Blog</a></li>
                            <li><a href="contact.php">Contacts</a></li>
                        </ul>
                    </nav>
                </div>
                <div class="col-lg-3 col-md-3">
                    <div class="header__nav__option">
                        <a href="#" class="search-switch"><img src="img/icon/search.png" alt=""></a>
                        <a href="wishlist.php"><img src="img/icon/heart.png" alt=""></a>
                        <a href="cart.php"><img src="img/icon/cart.png" alt=""> <span><?php echo $cart_count; ?></span></a>
                        <div class="price">$<?php echo number_format($cart_total, 2); ?></div>
                    </div>
                </div>
            </div>
            <div class="canvas__open"><i class="fa fa-bars"></i></div>
        </div>
    </header>
    <!-- Header Section End -->

    <!-- Shop Section Begin -->
    <section class="shop spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="shop__sidebar">
                        <div class="shop__sidebar__search">
                            <form action="shop.php" method="get">
                                <input type="text" name="search" placeholder="Search...">
                                <button type="submit"><span class="icon_search"></span></button>
                            </form>
                        </div>
                        <div class="shop__sidebar__accordion">
                            <div class="accordion" id="accordionExample">
                                <div class="card">
                                    <div class="card-heading">
                                        <a data-toggle="collapse" href="#collapseOne">Categories</a>
                                    </div>
                                    <div id="collapseOne" class="collapse show" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <div class="shop__sidebar__categories">
                                                <ul class="nice-scroll">
                                                    <?php foreach ($categories as $category): ?>
                                                    <li><a href="shop.php?category=<?php echo urlencode($category); ?>"><?php echo htmlspecialchars($category); ?></a></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-heading">
                                        <a data-toggle="collapse" href="#collapseTwo">Branding</a>
                                    </div>
                                    <div id="collapseTwo" class="collapse show" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <div class="shop__sidebar__brand">
                                                <ul>
                                                    <?php foreach ($brands as $brand): ?>
                                                    <li><a href="shop.php?brand=<?php echo urlencode($brand); ?>"><?php echo htmlspecialchars($brand); ?></a></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-heading">
                                        <a data-toggle="collapse" href="#collapseThree">Filter Price</a>
                                    </div>
                                    <div id="collapseThree" class="collapse show" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <div class="shop__sidebar__price">
                                                <ul>
                                                    <?php foreach ($price_ranges as $range): ?>
                                                    <li><a href="shop.php?price=<?php echo urlencode($range); ?>"><?php echo htmlspecialchars($range); ?></a></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-heading">
                                        <a data-toggle="collapse" href="#collapseFour">Size</a>
                                    </div>
                                    <div id="collapseFour" class="collapse show" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <div class="shop__sidebar__size">
                                                <?php foreach ($sizes as $size): ?>
                                                <label for="size-<?php echo htmlspecialchars($size); ?>">
                                                    <?php echo htmlspecialchars($size); ?>
                                                    <input type="checkbox" id="size-<?php echo htmlspecialchars($size); ?>" name="size[]" value="<?php echo htmlspecialchars($size); ?>">
                                                </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-heading">
                                        <a data-toggle="collapse" href="#collapseFive">Colors</a>
                                    </div>
                                    <div id="collapseFive" class="collapse show" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <div class="shop__sidebar__color">
                                                <?php foreach ($colors as $index => $color): ?>
                                                <label class="<?php echo htmlspecialchars($color); ?>" for="color-<?php echo $index; ?>">
                                                    <input type="checkbox" id="color-<?php echo $index; ?>" name="color[]" value="<?php echo htmlspecialchars($color); ?>">
                                                </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-heading">
                                        <a data-toggle="collapse" href="#collapseSix">Tags</a>
                                    </div>
                                    <div id="collapseSix" class="collapse show" data-parent="#accordionExample">
                                        <div class="card-body">
                                            <div class="shop__sidebar__tags">
                                                <?php foreach ($tags as $tag): ?>
                                                <a href="shop.php?tag=<?php echo urlencode($tag); ?>"><?php echo htmlspecialchars($tag); ?></a>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-9">
                    <div class="shop__product__option">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="shop__product__option__left">
                                    <p>Showing <?php echo $offset + 1; ?>–<?php echo min($offset + $items_per_page, $total_items); ?> of <?php echo $total_items; ?> results</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <div class="shop__product__option__right">
                                    <p>Sort by Price:</p>
                                    <select name="sort" onchange="window.location.href='shop.php?sort='+this.value">
                                        <option value="low-high">Low To High</option>
                                        <option value="high-low">High To Low</option>
                                        <option value="0-55">$0 - $55</option>
                                        <option value="55-100">$55 - $100</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <?php foreach ($paginated_products as $index => $product): ?>
                        <div class="col-lg-4 col-md-6 col-sm-6">
                            <div class="product__item<?php echo isset($product['is_sale']) && $product['is_sale'] ? ' sale' : (isset($product['is_new']) && $product['is_new'] ? ' new' : ''); ?>">
                                <div class="product__item__pic set-bg" data-setbg="<?php echo htmlspecialchars($product['image']); ?>">
                                    <?php if (isset($product['is_new']) && $product['is_new']): ?>
                                        <span class="label">New</span>
                                    <?php elseif (isset($product['is_sale']) && $product['is_sale']): ?>
                                        <span class="label">Sale</span>
                                    <?php endif; ?>
                                    <ul class="product__hover">
                                        <li><a href="wishlist.php?product_id=<?php echo $product['id']; ?>"><img src="img/icon/heart.png" alt=""></a></li>
                                        <li><a href="compare.php?product_id=<?php echo $product['id']; ?>"><img src="img/icon/compare.png" alt=""> <span>Compare</span></a></li>
                                        <li><a href="shop-details.php?product_id=<?php echo $product['id']; ?>"><img src="img/icon/search.png" alt=""></a></li>
                                    </ul>
                                </div>
                                <div class="product__item__text">
                                    <h6><?php echo htmlspecialchars($product['name']); ?></h6>
                                    <a href="cart.php?action=add&product_id=<?php echo $product['id']; ?>" class="add-cart">+ Add To Cart</a>
                                    <div class="rating">
                                        <?php for ($i = 0; $i < 5; $i++): ?>
                                            <i class="fa fa-star<?php echo $i < $product['rating'] ? '' : '-o'; ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                    <h5>$<?php echo number_format($product['price'], 2); ?></h5>
                                    <div class="product__color__select">
                                        <label for="pc-<?php echo ($index * 3) + 1; ?>">
                                            <input type="radio" id="pc-<?php echo ($index * 3) + 1; ?>">
                                        </label>
                                        <label class="active black" for="pc-<?php echo ($index * 3) + 2; ?>">
                                            <input type="radio" id="pc-<?php echo ($index * 3) + 2; ?>">
                                        </label>
                                        <label class="grey" for="pc-<?php echo ($index * 3) + 3; ?>">
                                            <input type="radio" id="pc-<?php echo ($index * 3) + 3; ?>">
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="product__pagination">
                                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                    <a <?php echo $i == $current_page ? 'class="active"' : ''; ?> href="shop.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                <?php endfor; ?>
                                <?php if ($total_pages > 3): ?>
                                    <span>...</span>
                                    <a href="shop.php?page=<?php echo $total_pages; ?>"><?php echo $total_pages; ?></a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Shop Section End -->

    <!-- Footer Section Begin -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="footer__about">
                        <div class="footer__logo">
                            <a href="index.php"><img src="img/footer-logo.png" alt=""></a>
                        </div>
                        <p>The customer is at the heart of our unique business model, which includes design.</p>
                        <a href="#"><img src="img/payment.png" alt=""></a>
                    </div>
                </div>
                <div class="col-lg-2 offset-lg-1 col-md-3 col-sm-6">
                    <div class="footer__widget">
                        <h6>Shopping</h6>
                        <ul>
                            <li><a href="shop.php">Clothing Store</a></li>
                            <li><a href="shop.php">Trending Shoes</a></li>
                            <li><a href="shop.php">Accessories</a></li>
                            <li><a href="shop.php">Sale</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-6">
                    <div class="footer__widget">
                        <h6>Shopping</h6>
                        <ul>
                            <li><a href="contact.php">Contact Us</a></li>
                            <li><a href="payment.php">Payment Methods</a></li>
                            <li><a href="delivery.php">Delivery</a></li>
                            <li><a href="returns.php">Return & Exchanges</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 offset-lg-1 col-md-6 col-sm-6">
                    <div class="footer__widget">
                        <h6>Newsletter</h6>
                        <div class="footer__newslatter">
                            <p>Be the first to know about new arrivals, look books, sales & promos!</p>
                            <form action="subscribe.php" method="post">
                                <input type="email" name="email" placeholder="Your email" required>
                                <button type="submit"><span class="icon_mail_alt"></span></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 text-center">
                    <div class="footer__copyright__text">
                        <p>Copyright &copy; <?php echo date('Y'); ?> All rights reserved | This template is made with <i class="fa fa-heart-o" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a></p>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Section End -->

    <!-- Search Begin -->
    <div class="search-model">
        <div class="h-100 d-flex align-items-center justify-content-center">
            <div class="search-close-switch">+</div>
            <form class="search-model-form" action="search.php" method="get">
                <input type="text" id="search-input" name="query" placeholder="Search here.....">
            </form>
        </div>
    </div>
    <!-- Search End -->

    <!-- Js Plugins -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.nice-select.min.js"></script>
    <script src="js/jquery.nicescroll.min.js"></script>
    <script src="js/jquery.magnific-popup.min.js"></script>
    <script src="js/jquery.countdown.min.js"></script>
    <script src="js/jquery.slicknav.js"></script>
    <script src="js/mixitup.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>