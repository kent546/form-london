<!-- ======= Sidebar ======= -->
<aside id="sidebar" class="sidebar">

  <ul class="sidebar-nav" id="sidebar-nav">

    <li class="nav-item">
      <a class="nav-link" href="index.php?page=dashboard">
        <i class="bi bi-grid"></i>
        <span>Dashboard</span>
      </a>
    </li><!-- End Dashboard Nav -->

    <?php 
      $isCity = in_array($_GET['page'] ?? '', ['tokyo', 'paris', 'london']);
    ?>

    <li class="nav-item">
      <a class="nav-link <?php echo $isCity ? '' : 'collapsed'; ?>" 
         data-bs-target="#cities-nav" data-bs-toggle="collapse" href="#">
        <i class="bi bi-journal-text"></i><span>Cities</span><i class="bi bi-chevron-down ms-auto"></i>
      </a>

      <ul id="cities-nav" 
          class="nav-content collapse <?php echo $isCity ? 'show' : ''; ?>" 
          data-bs-parent="#sidebar-nav">

        <li>
          <a href="index.php?page=tokyo" 
             class="<?php echo ($_GET['page'] ?? '') === 'tokyo' ? 'active' : ''; ?>">
            <i class="bi bi-circle"></i><span>Tokyo</span>
          </a>
        </li>

        <li>
          <a href="index.php?page=paris" 
             class="<?php echo ($_GET['page'] ?? '') === 'paris' ? 'active' : ''; ?>">
            <i class="bi bi-circle"></i><span>Paris</span>
          </a>
        </li>

        <li>
          <a href="index.php?page=london" 
             class="<?php echo ($_GET['page'] ?? '') === 'london' ? 'active' : ''; ?>">
            <i class="bi bi-circle"></i><span>London</span>
          </a>
        </li>

      </ul>
    </li>

  </ul>

</aside><!-- End Sidebar -->
