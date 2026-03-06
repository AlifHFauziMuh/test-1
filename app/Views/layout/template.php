<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<style>
body{
    overflow-x:hidden;
}

#sidebar{
    width:250px;
    transition:0.3s;
}

#sidebar.collapsed{
    width:80px;
}

#sidebar.collapsed .menu-text{
    display:none;
}

.content{
    width:100%;
    transition:0.3s;
}
</style>
</head>

<body>

<div class="d-flex">

    <?= $this->include('layout/sidebar'); ?>

    <div class="content p-3">

        <button class="btn btn-dark mb-3" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>

        <?= $this->renderSection('content'); ?>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    function toggleSidebar(){
        let sidebar = document.getElementById('sidebar');
        sidebar.classList.toggle('collapsed');

        localStorage.setItem("sidebar", sidebar.classList.contains('collapsed'));
    }

    window.onload = function(){
        if(localStorage.getItem("sidebar") === "true"){
            document.getElementById('sidebar').classList.add('collapsed');
        }
    }
</script>



</body>
</html>
