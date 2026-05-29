<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>TH29.15</title>
	<link rel="stylesheet" type="text/css" href="CSS/header.css">
	<link rel="stylesheet" href="http://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

	<style>
body{
    margin:0;
    font-family: Arial;
}

.topnav {
    overflow: hidden;
    background-color: #6a0dad;
}

.topnav a {
    float: left;
    display: block;
    color: white;
    text-align: center;
    padding: 14px 18px;
    text-decoration: none;
    font-size: 17px;
}

.topnav a:hover {
    background-color: #8e44ad;
}

.topnav a.active {
    background-color: #4b0082;
}

.search-container {
    float: right;
}

.search-container input[type=text] {
    padding: 6px;
    margin-top: 8px;
    font-size: 17px;
    border: none;
    border-radius: 5px;
}

.search-container button {
    padding: 6px 10px;
    margin-top: 8px;
    margin-right: 10px;
    background: white;
    font-size: 17px;
    border: none;
    cursor: pointer;
    border-radius: 5px;
}

.search-container button:hover {
    background: #ddd;
}
</style>

</head>

<body>
	<img src="IMG/177563232640655725844.webp" width="100%">
	<div id="header">
	<div class="topnav">
  <a class="active" href="#home"><i class='fas fa-home'></i>Trang chủ</a>
		<a href="sanpham.php"><i class="fa fa-television"></i>Sản phẩm</a>
  <a href="#contact">Hãng</a>
  <a href="tintuc.php">Tin tức</a>
  <a href="dangky.php">Đăng ký</a>
  <a href="dangnhap.php">Đăng nhập</a>
  <div class="search-container">
    <form action="/action_page.php">
      <input type="text" placeholder="Search.." name="search">
      <button type="submit"><i class="fa fa-search"></i></button>
    </form>
  </div>
</div>
	</div>
</body>
</html>