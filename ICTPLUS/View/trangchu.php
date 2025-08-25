<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
    <link rel="stylesheet" href="../../assets/bootstrap/css/bootstrap.min.css">
    <script src="../../assets/bootstrap/js/bootstrap.bundle.min.js"></script>
    <link rel="icon" href="../../img/logo.png" type="image/x-icon">
    <link rel="stylesheet" href="../../assets/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="../../css/trangchu.css">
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
                            <a class="nav-link active" href="#">Trang chủ</a>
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
    <div class="slide-ad">
        <div id="carouselExampleControls" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="https://www.laptopvip.vn/images/companies/1/JVS/Microsoft/Surface-Laptop-6/mota/Carousel-Surface-Laptop-6-002.png?1718867386688" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="https://laptopkimanh.vn/upload/image/product/new-microsoft-surface-laptop-3-i5-1035g-1.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="https://product.hstatic.net/1000369156/product/z3577400566986_ffcbeb1db4a7a6ec8b2ff0ccb97b0689_adb70bb54fe8426eb49fdc4ae1379453.jpg" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="https://www.dickerdata.com.au/hubfs/DDA-118-Carousel-Images-1050x536px-Asus.png" class="d-block w-100" alt="...">
                </div>
                <div class="carousel-item">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSCPzyI8f4ufwK7mYnjVutGmkeDxmZIAjig5w&s" class="d-block w-100" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
    <div class="hang-sp">
        <div class="danhmuc">
            <div class="dleft">Văn Phòng</div>
            <div class="dright">
                <a href="#">Xem tất cả >></a>
            </div>
        </div>
        <div class="sanpham-grid">
            <?php for ($i = 1; $i <= 10; $i++) { ?>
                <div class="sp-card">
                    <img src="https://namanhlaptop.vn/img/p/dell-latitude-7440-i7-14inch-mong-nhe-4305.jpg" alt="">
                    <a href="">Dell Latitude 7440 i7 14inch mỏng nhẹ</a>
                    <p>Mẫu máy doanh nhân VIP mỏng nhẹ cao cấp cho văn phòng, lập trình</p>
                    <div class="sp-gia">
                        16,900,000 đ
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <div class="hang-sp">
        <div class="danhmuc">
            <div class="dleft">Gaming</div>
            <div class="dright">
                <a href="#">Xem tất cả >></a>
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
            <p>&copy copyright by ICT PLUS</p>
        </center>
    </footer>
    <!--live chat-->
    <script type="text/javascript">
        var Tawk_API = Tawk_API || {},
            Tawk_LoadStart = new Date();
        (function() {
            var s1 = document.createElement("script"),
                s0 = document.getElementsByTagName("script")[0];
            s1.async = true;
            s1.src = 'https://embed.tawk.to/68270778d4ac681917c389f4/1irc7abo5';
            s1.charset = 'UTF-8';
            s1.setAttribute('crossorigin', '*');
            s0.parentNode.insertBefore(s1, s0);
        })();
    </script>
    <!--End of Tawk.to Script-->
</body>

</html>