<?php
include($_SERVER['DOCUMENT_ROOT'] . "/cake-main/inc/header.php");
include($_SERVER['DOCUMENT_ROOT'] . "/database/connect.php");

$cart = (isset($_SESSION['cart'])) ? $_SESSION['cart'] : [];
$total_price = (isset($_SESSION['total_price'])) ? $_SESSION['total_price'] : 0;

if (isset($_SESSION['error'])) {
    echo '<div class="alert alert-danger" role="alert">';
    echo $_SESSION['error'];
    echo '</div>';
    unset($_SESSION['error']);
}

if (isset($_SESSION['message'])) {
    echo '<div class="alert alert-success" role="alert">';
    echo $_SESSION['message'];
    echo '</div>';
    unset($_SESSION['message']);
}
?>

<div class="breadcrumb-option">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="breadcrumb__text">
                    <h2>Giỏ Hàng</h2>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6">
                <div class="breadcrumb__links">
                    <a href="./index.php">Trang chủ</a>
                    <a href="./list_product.php">Cửa hàng</a>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="shop spad">
    <div class="container">
        <div class="row">
        <div class="table-responsive text-nowrap">
          <table class="table" style="text-align: center">
            <thead>
              <tr>
                <th>STT</th>
                <th>Tên sản phẩm</th>
                <th>Hình ảnh</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Thành tiền</th>
                <th>Chức năng</th>
              </tr>
            </thead>
            <tbody class="table-border-bottom-0">
              <?php
              $stt = 1;
              foreach ($cart as $key => $value) : ?>
                <tr>
                  <td><?php echo $stt++ ?></td>
                  <td><?php echo $value['name'] ?></td>
                  <td>
                    <img src="..//admin//uploads//<?php echo $value['image'] ?>" alt="" width="120">
                  </td>
                  <td>
                    <form action="cart.php">
                        <input type="hidden" name="action" value="update">
                        <input type="hidden" name="id" value="<?php echo $value['id'] ?>">
                        <input  type="text" style="width: 10" name="quantity" value="<?php echo $value['quantity'] ?>">
                        <button class="btn btn-primary" type="submit">Cập nhật</button>
                    </form>
                    </td>
                    <td><?php echo $value['sellprice'] ?></td>
                    <td><?php echo $value['sellprice'] * $value['quantity'] ?> USD</td>
                  <td>
                    <button type="button" class="btn btn-danger">
                      <a style="color: white" href="cart.php?id=<?php echo $value['id'] ?>&action=delete" onclick="return confirm('Bạn có chắc chắn xóa ?')">Xóa</a>
                    </button>
                  </td>
                </tr>
              <?php endforeach; ?>
              <tr>
                <td>Tổng tiền</td>
                <td colspan="6" class="text-center bg-infor"><?php echo $total_price ?> USD</td>
              </tr>
            </tbody> 
          </table>
          <?php if (!empty($cart)) : ?>
          <button class="btn btn-success">
              <a style="color: white;" href="checkout.php">Thanh toán</a>
          </button>
          <?php else : ?>
              <div class="alert alert-warning" role="alert">
                  Giỏ hàng của bạn đang trống.
              </div>
          <?php endif; ?>
        </div>
        </div>
    </div>
</section>

<?php
include($_SERVER["DOCUMENT_ROOT"] . '/cake-main/inc/footer.php');
?>
