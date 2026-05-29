<?php
include("connect.php");

$thongbao = "";

if(isset($_POST['dangky'])){


    $tentk = $_POST['tentk'];
    $mk = password_hash($_POST['mk'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO taikhoan(tentk,mk)
            VALUES('$tentk','$mk')";

    if($conn->query($sql) === TRUE){
        $thongbao = "Đăng ký thành công!";
    }else{
        $thongbao = "Tên tài khoản đã tồn tại!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Đăng ký tài khoản</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
    background:linear-gradient(135deg,#240046,#5a189a,#7b2cbf);
}

.background{
    position:absolute;
    width:100%;
    height:100%;
    z-index:-1;
}

.circle{
    position:absolute;
    border-radius:50%;
    background:rgba(255,255,255,0.1);
    animation:float 5s infinite;
}

.circle:nth-child(1){
    width:150px;
    height:150px;
    left:10%;
    top:20%;
}

.circle:nth-child(2){
    width:200px;
    height:200px;
    right:10%;
    bottom:10%;
}

.circle:nth-child(3){
    width:120px;
    height:120px;
    left:50%;
    top:60%;
}

@keyframes float{
    0%{
        transform:translateY(0px);
    }

    50%{
        transform:translateY(-30px);
    }

    100%{
        transform:translateY(0px);
    }
}

.container{
    width:380px;
    padding:40px;
    background:rgba(0,0,0,0.6);
    border-radius:20px;
    text-align:center;
    color:white;
    box-shadow:0 0 20px #c77dff;
}

.logo{
    width:100px;
    margin-bottom:15px;
}

h2{
    margin-bottom:20px;
    color:#e0aaff;
}

.input-box{
    margin:15px 0;
}

.input-box input{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#3c096c;
    color:white;
    font-size:16px;
}

button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#9d4edd;
    color:white;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#c77dff;
}

a{
    color:#e0aaff;
    text-decoration:none;
}

p{
    margin-top:15px;
}

</style>

</head>

<body>

<div class="background">
    <div class="circle"></div>
    <div class="circle"></div>
    <div class="circle"></div>
</div>

<div class="container">

<img src="prx.jpg" class="logo">

<h2>ĐĂNG KÝ </h2>

<form method="POST">

<div class="input-box">
<input type="text" name="tentk" placeholder="Tên tài khoản" required>
</div>

<div class="input-box">
<input type="password" name="mk" placeholder="Mật khẩu" required>
</div>

<button type="submit" name="dangky">
Đăng Ký
</button>

</form>

<p><?php echo $thongbao; ?></p>

<p>
Đã có tài khoản?
<a href="dangnhap.php">Đăng nhập</a>
</p>

</div>

</body>
</html>
```
