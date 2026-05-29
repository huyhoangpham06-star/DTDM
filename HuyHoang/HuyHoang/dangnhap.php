<?php
session_start();
include("connect.php");

$thongbao = "";

if(isset($_POST['dangnhap'])){

    $tentk = $_POST['tentk'];
    $mk = $_POST['mk'];

    $sql = "SELECT * FROM taikhoan WHERE tentk='$tentk'";

    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

echo "MK nhập: " . $mk . "<br>";
echo "MK trong SQL: " . $row['mk'] . "<br>";

        // kiểm tra mật khẩu đã mã hóa
        if(password_verify($mk, $row['mk'])){

            $_SESSION['tentk'] = $tentk;

            header("Location: index.php");
            exit();

        }else{
            $thongbao = "Sai mật khẩu!";
        }

    }else{
        $thongbao = "Không tìm thấy tài khoản!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Đăng nhập Gaming</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
    width:400px;
    padding:40px;
    background:rgba(0,0,0,0.6);
    border-radius:20px;
    text-align:center;
    color:white;
    box-shadow:0 0 25px #c77dff;
}

.logo{
    width:100px;
    margin-bottom:15px;
}

h2{
    margin-bottom:25px;
    color:#e0aaff;
}

.input-box{
    position:relative;
    margin:20px 0;
}

.input-box i{
    position:absolute;
    left:15px;
    top:50%;
    transform:translateY(-50%);
    color:#c77dff;
    font-size:18px;
}

.input-box input{
    width:100%;
    padding:14px 14px 14px 45px;
    border:none;
    border-radius:12px;
    background:#3c096c;
    color:white;
    font-size:16px;
    outline:none;
}

.input-box input::placeholder{
    color:#ddd;
}

button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:12px;
    background:#9d4edd;
    color:white;
    font-size:17px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#c77dff;
    transform:scale(1.03);
}

a{
    color:#e0aaff;
    text-decoration:none;
}

p{
    margin-top:15px;
}

.error{
    color:#ff8fab;
    margin-top:10px;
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

<h2>ĐĂNG NHẬP</h2>

<form method="POST">

<div class="input-box">
    <i class="fa-solid fa-user"></i>

    <input type="text"
           name="tentk"
           placeholder="Tên tài khoản"
           required>
</div>

<div class="input-box">
    <i class="fa-solid fa-lock"></i>

    <input type="password"
           name="mk"
           placeholder="Mật khẩu"
           required>
</div>

<button type="submit" name="dangnhap">
    Đăng Nhập
</button>

</form>

<p class="error">
<?php echo $thongbao; ?>
</p>

<p>
Chưa có tài khoản?
<a href="dangky.php">Đăng ký</a>
</p>

</div>

</body>
</html>
```
