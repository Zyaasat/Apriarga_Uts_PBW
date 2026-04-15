<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Aduan App</title>

    <!-- Bootstrap -->
     <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<script>
let collapsed = false;

function toggleSidebar() {
    let sidebar = document.getElementById('sidebar');
    let texts = document.querySelectorAll('.sidebar-text');

    if (!collapsed) {
        sidebar.style.width = "80px";

        texts.forEach(el => el.style.display = "none");

    } else {
        sidebar.style.width = "260px";

        texts.forEach(el => el.style.display = "inline");
    }

    collapsed = !collapsed;
}
</script>
<body>
<div class="d-flex">

    <!-- SIDEBAR -->
    @include('layouts.sidebar')

    <!-- CONTENT -->
    <div class="flex-grow-1">

        <!-- NAVBAR -->
        @include('layouts.navbar')

        <!-- MAIN CONTENT -->
        <div class="p-3 m-0">
            @yield('content')
        </div>

    </div>

</div>
</body>
</html>