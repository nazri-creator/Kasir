<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Flaticon Uicons -->
<link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css">
<!-- SELECT2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<style>
    .topbar {
        height: 60px;
        background-color: #ffffff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        position: fixed;
        top: 0;
        left: 250px;
        /* mulai setelah sidebar */
        right: 0;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding: 0 20px;
        z-index: 1000;
    }

    .topbar .user-menu {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .topbar img {
        width: 35px;
        height: 35px;
        border-radius: 50%;
    }
</style>

<!-- TOP NAVBAR -->
<div class="topbar">
    <div class="user-menu">
        <span>Halo, <strong><?php echo $_SESSION['username'] ?? 'User'; ?></strong></span>
        <a href="../logout.php"
            onclick="return confirm('Yakin mau logout?')" style="color:red; text-decoration:none;">
            Logout
        </a>
    </div>
</div>