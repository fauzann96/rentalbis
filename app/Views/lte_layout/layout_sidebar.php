<!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="../index.html" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="<?= base_url('public/favicon.png'); ?>"
              alt="AdminLTE Logo"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light"><?= env('company_name', "Company Name")?></span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Main navigation"
              data-accordion="false"
              id="navigation"
              >
              <?php 
            foreach ($sidebar_items as $si_key => $si_value) {
            ?>
            <li class="nav-item">
              <a href="<?=$si_value['link']?>" class="nav-link">
                <i class="nav-icon <?=$si_value['nav-icon']?>"></i>
                <p>
                  <?=$si_value['text']?>
                  <?php if($si_value['child']){
                  ?>
                  <i class="nav-arrow bi bi-chevron-right"></i>
                  <?php }
                  ?>
                </p>
              </a>
            <?php 
              if($si_value['child']){
            ?>

              <ul class="nav nav-treeview">
            <?php
                foreach ($si_value['child'] as $si_child_key => $si_child_value) {
            ?>
                <li class="nav-item">
                  <a href="<?=$si_child_value['link']?>" class="nav-link">
                    <i class="far fa-circle nav-icon"></i>
                    <p><?=$si_child_value['text']?></p>
                  </a>
                </li>
            <?php
                }//foreach
            ?>
              </ul>
            <?php
              }//if
            ?>
            </li>
            <?php
            }
            ?>
              
            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->