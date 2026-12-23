<aside class="admin-sidebar">


    <!-- Logo -->
    <div class="sidebar-brand">
        <a href="index.html">
            little store<span>.</span>
        </a>

        <small>ADMIN PANEL</small>
    </div>

    <!-- Navigation -->
    <div class="sidebar-menu">

        <p class="sidebar-heading">MAIN MENU</p>

        <a href="{{ route('dashboard.index.admin') }}" class="sidebar-link active">
            <i>▦</i>
            <span>Overview</span>
        </a>

        <a href="{{ route('products.index.admin') }}" class="sidebar-link">
            <i>▣</i>
            <span>Products</span>
        </a>

        <a href="{{ route('category.index.admin') }}" class="sidebar-link">
            <i>◈</i>
            <span>Categories</span>
        </a>

        <a href="{{ route('users.index.admin') }}" class="sidebar-link">
            <i>♙</i>
            <span>Users</span>
        </a>

        <a href="{{ route('orders.index.admin') }}" class="sidebar-link">
            <i>▤</i>
            <span>Orders</span>

        </a>


        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>



    <!-- Bottom -->
    <div class="sidebar-bottom">
        <a href="../user/index.html" class="store-link">
            <i>↗</i>
            <span>View Store</span>
        </a>
    </div>

</aside>