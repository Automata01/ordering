<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
    <link rel="stylesheet" href="../../../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css">
</head>
<style>
    .btn {
        background: #3498db;
        color: #fff;
        padding: 10px 20px;
        cursor: pointer;
        border: none;
        border-radius: 5px;
    }

    /* Modal */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.5);
    }

    .modal-content {
        background: #fff;
        margin: 10% auto;
        padding: 20px;
        border-radius: 10px;
        width: 400px;
        max-width: 90%;
        text-align: center;
        position: relative;
    }

    .modal-content img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 15px;
    }

    .modal-content h2 {
        margin: 10px 0;
    }

    .modal-content p {
        margin: 5px 0;
    }

    .modal-content a {
        display: inline-block;
        margin: 10px 5px;
        color: #3498db;
        border: #3498db 1px solid;
        padding: 12px 25px;
        text-decoration: none;
    }

    .close {
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 24px;
        cursor: pointer;
    }
</style>
<?php

include '../../../db/main.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../../index.php');
    exit();
}

$user_id = $_SESSION['user_id'] ?? null;
$sql = "SELECT * FROM users WHERE user_id=$user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>

<body>
    <!-- Navbar -->
    <header>
        <div class="logo">ADMIN</div>
        <nav>
            <ul id="menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="orders.php">Orders</a></li>
                <li><a href="notifications.php">Notification</a></li>
                <li><a id="openModal"><i class="ri-user-3-line"></i></a></li>
            </ul>
        </nav>
    </header>
    <!-- Modal -->
    <div id="profileModal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <img src="../../../uploads/<?php echo $user['image']; ?>" alt="Profile Picture">
            <h2><?php echo $user['name']; ?></h2>
            <a href="">Change Password</a>
            <a href="../../../php/logout.php">Log Out</a>
        </div>
    </div>

    <script>
        // JS to control modal
        const modal = document.getElementById("profileModal");
        const openBtn = document.getElementById("openModal");
        const closeBtn = document.getElementById("closeModal");

        openBtn.onclick = () => modal.style.display = "block";
        closeBtn.onclick = () => modal.style.display = "none";
        window.onclick = (e) => {
            if (e.target == modal) modal.style.display = "none";
        }
    </script>
</body>

</html>