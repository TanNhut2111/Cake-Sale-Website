<?php
include($_SERVER['DOCUMENT_ROOT'] . "/cake-main/inc/header.php");
include($_SERVER['DOCUMENT_ROOT'] . "/database/connect.php");

// Số sản phẩm mỗi trang
$limit = 8; // Bạn có thể điều chỉnh số lượng sản phẩm hiển thị mỗi trang
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; // Trang hiện tại
$start = ($page - 1) * $limit; // Điểm bắt đầu

$query = "SELECT * FROM Products WHERE status = 1 AND is_accept = 1 ORDER BY CountView DESC LIMIT $start, $limit";
$Products = mysqli_query($conn, $query);

// Truy vấn tổng số sản phẩm
$total_query = "SELECT COUNT(*) AS total FROM Products WHERE status = 1 AND is_accept = 1";
$total_result = mysqli_query($conn, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_products = $total_row['total'];
$total_pages = ceil($total_products / $limit); // Tổng số trang

$query1 = "SELECT * FROM Category WHERE status = 1";
$Category = mysqli_query($conn, $query1);
?>

<div class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="breadcrumb__text">
                    <h2>Cửa hàng</h2>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="breadcrumb__links">
                    <a href="./index.php">Trang chủ</a>
                    <span>Cửa hàng</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb End -->

<!-- Shop Section Begin -->
<section class="shop spad">
    <div class="container">
        <div class="shop__option">
            <div class="row">
                <div class="col-lg-7 col-md-7">
                    <div class="shop__option__search">
                        <form action="search_product.php" method="POST">
                            <select name="id_category" id="id_category" onchange="location = this.value;">
                                <option value="">Category</option>
                                <?php foreach ($Category as $key => $value) { ?>
                                    <option value='list_product_by_category.php?id=<?php echo $value["CategoryId"] ?>'>
                                        <?php echo $value["CategoryName"] ?>
                                    </option>
                                <?php } ?>
                            </select>
                            <input type="text" name="search" class="form-control rounded" placeholder="Search" />
                            <button class="btn btn-primary" type="submit" name="submit">Search</button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-5 col-md-5">
                    <div class="shop__option__right">
                        <select style="display: none;">
                            <option value="">Default sorting</option>
                            <option value="">A to Z</option>
                            <option value="">1 - 8</option>
                            <option value="">Name</option>
                        </select>
                        <div class="nice-select" tabindex="0"><span class="current">Default sorting</span>
                            <ul class="list">
                                <li data-value="" class="option selected">Default sorting</li>
                                <li data-value="" class="option">A to Z</li>
                                <li data-value="" class="option">1 - 8</li>
                                <li data-value="" class="option">Name</li>
                            </ul>
                        </div>
                        <a href="#"><i class="fa fa-list"></i></a>
                        <a href="#"><i class="fa fa-reorder"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <?php foreach ($Products as $key => $value) : ?>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="product__item">
                        <div class="product__item__pic set-bg">
                            <a href="product_detail.php?id=<?php echo $value['ProductId'] ?>">
                                <img src="../admin/uploads/<?php echo $value['Image'] ?>" alt="Chi tiết sản phẩm">
                            </a>
                            <div class="product__label">
                                <!-- <span>Cupcake</span> -->
                            </div>
                        </div>
                        <div class="product__item__text">
                            <h6>
                                <a href="product_detail.php?id=<?php echo $value['ProductId']; ?>">
                                    <?php echo $value['Name']; ?>
                                </a>
                            </h6>
                            <h5>Giá:  <?php echo $value['SellPrice'] . 'USD'; ?></h5>
                            <div>
                                <?php if ($value['Avaiable_quantity'] > 0): ?>
                                    <button class="btn primary-btn mt-4">
                                        <a style="color: white" href="cart.php?id=<?php echo $value['ProductId']; ?>">Thêm giỏ hàng</a>
                                    </button>
                                <?php else: ?>
                                    <span style="color: red;">Hết hàng</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <!-- Phân trang -->
        <div class="shop__last__option">
            <div class="row">
                <div class="col-lg-12">
                    <div class="shop__pagination">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <a href="?page=<?php echo $i; ?>" class="<?php echo ($i == $page) ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Shop Section End -->

<!-- Map End -->
<?php
include($_SERVER["DOCUMENT_ROOT"] . '/cake-main/inc/footer.php');
?>
