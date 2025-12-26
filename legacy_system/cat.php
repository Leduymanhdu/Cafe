<?php
// Redirect sang hệ thống mới - chuyển đổi tham số nhom_id sang category
$nhom_id = $_GET['nhom_id'] ?? $_GET['category'] ?? 0;
header('Location: views/pages/products.php?category=' . $nhom_id);
exit;

?>
<style>
.current-ten{
    text-transform: uppercase;
    color: green;
    font-weight: bold;

}
    </style>
<main class="main-wrapper">
    <div class="container" id="trangchu">
 <div class="home-title-block" id="home-title">
                <h2 class="home-title">Sản phẩm bạn cần</h2>
            </div>
            <div class="home-products" id="home-products"> 
                 <?php       $limit = 8; 
                            $count = 0; 
                            while ($row= mysqli_fetch_assoc($result)) { 
                                if ($count >= $limit) {
                                    break; 
                                }    
                        ?>  
                <div class="col-product">
               
                    <article class="card-product" >
                        <div class="card-header">
                            <a href="chitiet.php?masp=<?php echo $row["masp"] ?>" class="card-image-link" >
                                        <img  src="upload/<?php echo $row["img1"] ?>" alt="" class="card-image"  >
                                    </a> 
                         
                        </div>
                        <form action="cart.php" method="post" class="product__items-cart">
                      
                        <div class="card-footer">
                                            <div class="product-buy">
                                                <!-- <i class="fa-regular fa-cart-shopping-fast"></i> -->
                                            <input type="submit" value="Đặt món" name="addcart" class="card-button order-itemt">
                                        </div>
                                    </div>
                           
                                            <input type="hidden" name="soluong" value="1">
                                            <input type="hidden" name="tensp" value="<?php echo $row["tensp"] ?>">
                                            <input type="hidden" name="dongiamoi" value="<?php echo $row["dongiamoi"] ?> 000 VNĐ">
                                            <input type="hidden" name="img1" value="<?php echo $row["img1"] ?>">   
                                    </form>
                        <div class="food-info">
                            <div class="card-content">
                                <div class="card-title">
                                    <a href="#" class="card-title-link" ></a>
                                </div>
                            </div>
                            <div class="card-footer">
                            <div class="product-price">
                                    <span class="current-ten"><?php echo $row["tensp"] ?></span>
                                </div>
                                <div class="product-price">
                                    <span class="current-price"><?php echo $row["dongiamoi"] ?> 000 VNĐ</span>
                                </div>
                            <!-- <div class="product-buy">
                            
                                <button  class="card-button order-item"><i class="fa-regular fa-cart-shopping-fast"></i> Đặt món</button>
                            </div>  -->
                        </div>
                        
                        </div>
                   
            </div>
          <?php 
                            $count++;    
                            }     ?>  
           <div class="page-nav">
            <ul class="page-nav-list">
               </ul>
           </div>
        </div> 
      </div>
    </div>
                        </div>
 <?php include "footernguoidung.php";?>