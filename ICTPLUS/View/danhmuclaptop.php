<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh Sách Sản Phẩm</title>
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <script src="../../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <link rel="icon" href="../../img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="../../assets/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../../css/trangchu.css">
    <link rel="stylesheet" href="../../css/danhmuc.css">
</head>

<body>
    <header class="menu">
        <div class="header-top bg-info py-3">
            <div class="container">
                <div class="row align-items-center">
                    <!-- Logo -->
                    <div class="col-md-4 d-flex align-items-center">
                        <a href="#" class="logo d-flex align-items-center text-decoration-none text-dark fw-bold fs-4">
                            <img src="../../img/logo.png" alt="" class="me-2 rounded-circle" width="60" height="60">
                            CÔNG NGHỆ ĐIỆN TỬ ICTPLUS
                        </a>
                    </div>

                    <!-- Tìm kiếm + liên kết -->
                    <div class="col-md-8">
                        <div class="d-flex align-items-center justify-content-between flex-wrap">
                            <!-- Form tìm kiếm -->
                            <form action="" method="get" class="d-flex bg-white rounded-pill overflow-hidden shadow-sm me-3" style="max-width: 400px; flex: 1;">
                                <input type="text" name="q" class="form-control border-0 px-3" placeholder="Tìm kiếm ..." autocomplete="off">
                                <button type="submit" class="btn btn-info px-3">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </button>
                            </form>

                            <!-- Các liên kết -->
                            <div class="d-flex gap-3 mt-2 mt-md-0">
                                <a href="#" class="text-dark text-decoration-none d-flex align-items-center">
                                    <i class="fa-regular fa-comment-dots me-1"></i> Góp ý
                                </a>
                                <a href="#" class="text-dark text-decoration-none d-flex align-items-center">
                                    <i class="fa-solid fa-phone me-1"></i> Liên hệ
                                </a>
                                <a href="login.php" class="text-dark text-decoration-none d-flex align-items-center">
                                    <i class="fa-solid fa-user me-1"></i> Đăng nhập
                                </a>
                                <a href="#" class="text-dark text-decoration-none d-flex align-items-center">
                                    <i class="fa-solid fa-shopping-cart me-1"></i> Giỏ hàng
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <div class="collapse navbar-collapse justify-content-center" id="navbarNavDropdown">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="trangchu.php">Trang chủ</a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                PC
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                                <li><a class="dropdown-item" href="#">PC Gaming</a></li>
                                <li><a class="dropdown-item" href="#">PC Workstation</a></li>
                                <li><a class="dropdown-item" href="#">PC Văn phòng</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink2" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Laptop
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink2">
                                <li><a class="dropdown-item" href="#">Laptop Gaming</a></li>
                                <li><a class="dropdown-item" href="#">Laptop Workstation</a></li>
                                <li><a class="dropdown-item" href="#">Laptop Văn phòng</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink3" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                MAC
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink3">
                                <li><a class="dropdown-item" href="#">iMac</a></li>
                                <li><a class="dropdown-item" href="#">Macbook</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink3" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Linh kiện
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink3">
                                <li><a class="dropdown-item" href="#">Màn hình rời</a></li>
                                <li><a class="dropdown-item" href="#">Ổ cứng SSD-HDD</a></li>
                                <li><a class="dropdown-item" href="#">RAM</a></li>
                                <li><a class="dropdown-item" href="#">Bàn phím</a></li>
                                <li><a class="dropdown-item" href="#">Chuột</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>
    <!--Nội dung-->
    <div class="noidung">
        <div class="luachon">
            <div class="hang">
                <button class="btn btn-outline-primary">Laptop DELL</button>
                <button class="btn btn-outline-primary">laptop HP</button>
                <button class="btn btn-outline-primary">laptop Lenovo</button>
                <button class="btn btn-outline-primary">Laptop Acer</button>
                <button class="btn btn-outline-primary">Laptop Asus</button>
            </div>
            <hr>
            <div class="chonsp">
                <div class="dropdown">
                    <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                        Giá
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                        <li><input type="checkbox" name="" id="" value=""> 5 triệu - 7 triệu</li>
                        <li><input type="checkbox" name="" id="" value=""> 7 triệu - 10 triệu</li>
                        <li><input type="checkbox" name="" id="" value=""> 10 triệu - 15 triệu</li>
                        <li><input type="checkbox" name="" id="" value=""> Trên 15 triệu</li>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                        Tình trạng
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                        <li><input type="checkbox" name="" id="" value=""> Máy cũ</li>
                        <li><input type="checkbox" name="" id="" value=""> Máy mới</li>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                        CPU
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                        <li><input type="checkbox" name="" id="" value=""> Intel core i3</li>
                        <li><input type="checkbox" name="" id="" value=""> Intel core i5</li>
                        <li><input type="checkbox" name="" id="" value=""> Intel core i7</li>
                        <li><input type="checkbox" name="" id="" value=""> Intel Xeon</li>
                        <li><input type="checkbox" name="" id="" value=""> Ryzen 3</li>
                        <li><input type="checkbox" name="" id="" value=""> Ryzen 5</li>
                        <li><input type="checkbox" name="" id="" value=""> Ryzen 7</li>
                        <li><input type="checkbox" name="" id="" value=""> Ryzen 9</li>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                        RAM
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                        <li><input type="checkbox" name="" id="" value=""> 4GB</li>
                        <li><input type="checkbox" name="" id="" value=""> 8GB</li>
                        <li><input type="checkbox" name="" id="" value=""> 16GB</li>
                        <li><input type="checkbox" name="" id="" value=""> 32GB</li>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                        Card đồ hoạ
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                        <li><input type="checkbox" name="" id="" value=""> Card onboard</li>
                        <li><input type="checkbox" name="" id="" value=""> Card rời</li>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                        Dung lượng ổ cứng
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                        <li><input type="checkbox" name="" id="" value=""> SSD 128GB - 240GB</li>
                        <li><input type="checkbox" name="" id="" value=""> SSD 240GB - 480GB</li>
                        <li><input type="checkbox" name="" id="" value=""> SSD 480GB - 1TB</li>
                        <li><input type="checkbox" name="" id="" value=""> SSD trên 1TB</li>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                        Màn hình
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                        <li><input type="checkbox" name="" id="" value="">Màn 12 inch</li>
                        <li><input type="checkbox" name="" id="" value="">Màn 13.3 inch</li>
                        <li><input type="checkbox" name="" id="" value="">Màn 14 inch</li>
                        <li><input type="checkbox" name="" id="" value="">Màn 15.6 inch</li>
                        <li><input type="checkbox" name="" id="" value="">Màn 17 inch</li>
                    </ul>
                </div>
                <div class="dropdown">
                    <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                        Tình năng
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                        <li><input type="checkbox" name="" id="" value="">Màn hình cảm ứng</li>
                        <li><input type="checkbox" name="" id="" value="">Bàn phím LED</li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="sanpham-grid">
            <?php for ($i = 1; $i <= 9; $i++) { ?>
                <div class="sp-card">
                    <img src="https://laptop88.vn/media/product/9211_laptop_c___msi_thin_15_b12uc.jpg" alt="">
                    <a href="">Laptop MSI Gaming Thin 15 B13UCX-2080VN 15.6 inch Full HD 144Hz</a>
                    <p>Học tập, lập trình, đồ họa, chơi game vô tư</p>
                    <div class="sp-gia">
                        15,990,000 đ
                    </div>
                </div>
            <?php } ?>
            <div class="sp-card">
                <img src="https://laptop88.vn/media/product/9211_laptop_c___msi_thin_15_b12uc.jpg" alt="">
                <a href="">Laptop MSI Gaming Thin 15 15.6 inch </a>
                <p>Học tập, lập trình, đồ họa, chơi game vô tư</p>
                <div class="sp-gia">
                    15,990,000 đ
                </div>
            </div>
        </div>
    </div>
    <!--footer-->
    <footer style="margin-top: 50px;">
        <div id="contact">
            <div class="container-fluid padding">
                <div class="row padding">
                    <!-- Cột 1: Về chúng tôi -->
                    <div class="col-md-4">
                        <h4>Về chúng tôi</h4>
                        <p>
                            "ICT PLUS là công ty công nghệ điện tử uy tín chuyên cung cấp dịch vụ sửa chữa laptop, PC và các thiết bị công nghệ với chất lượng cao, nhanh chóng và chuyên nghiệp. Với đội ngũ kỹ thuật viên giàu kinh nghiệm, được đào tạo bài bản cùng trang thiết bị hiện đại, chúng tôi cam kết mang đến giải pháp tối ưu cho mọi sự cố máy tính, từ phần cứng đến phần mềm. ICT PLUS luôn đặt uy tín và sự hài lòng của khách hàng lên hàng đầu, đảm bảo quy trình sửa chữa minh bạch, giá cả hợp lý và chế độ bảo hành rõ ràng. Không chỉ là nơi sửa chữa, chúng tôi còn là người bạn đồng hành đáng tin cậy giúp khách hàng yên tâm sử dụng thiết bị công nghệ một cách hiệu quả và bền vững."
                        </p>
                    </div>

                    <!-- Cột 2: Liên hệ -->
                    <div class="col-md-4">
                        <h4>
                            Liên hệ
                        </h4>
                        <p><i class="fa-solid fa-phone"></i> 0973906899</p>
                        <p><i class="fa-solid fa-envelope"></i> congngheictplus@gmail.com</p>
                        <p><i class="fa-solid fa-location-dot"></i> Phố kiểu, Yên Trường, Yên Định, Thanh Hoá</p>
                        <p><i class="fa-brands fa-facebook"></i> Công Nghệ - Điện Tử ICT Plus </p>
                        <p><i class="fa-brands fa-tiktok"></i> @ictplus</p>
                    </div>

                    <!-- Cột 3: Menu + Bản đồ -->
                    <div class="col-md-4">
                        <h4></h4>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d404.5110438669551!2d105.58757267590977!3d20.02472425950473!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x313692a5e6662c07%3A0xa61ffae88e802481!2zQ8O0bmcgTmdo4buHIC0gxJBp4buHbiBU4butIElDVCBQbHVz!5e1!3m2!1svi!2s!4v1747386120053!5m2!1svi!2s" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
        <hr>
        <center>
            <p>&copyCopyright by ICT PLUS</p>
        </center>
    </footer>
</body>

</html>