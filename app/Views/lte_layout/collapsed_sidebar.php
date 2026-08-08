<!doctype html>
<html lang="en">
  <?= view_cell('App\Views\lte_layout\LteCell::LoadHead') ?> 
  <body class="layout-fixed sidebar-expand-lg sidebar-mini sidebar-collapse bg-body-tertiary">
    <div class="app-wrapper">
      <?= view_cell('App\Views\lte_layout\LteCell::LayoutHeader') ?> 
      <?= view_cell('App\Views\lte_layout\LteCell::LayoutSidebar') ?> 
      <main class="app-main">
        <?= view_cell('App\Views\lte_layout\LteCell::LayoutContentHeader') ?> 
        <div class="app-content">
          <div class="container-fluid">
            <?= $this->renderSection('app_content') ?>
            <?= $this->renderSection('modals') ?>
          </div>
        </div>
      </main>
      <?= view_cell('App\Views\lte_layout\LteCell::LayoutFooter') ?> 
    </div>
    <?= view_cell('App\Views\lte_layout\LteCell::LoadScript') ?> 
    <?= $this->renderSection('page_script') ?>

  </body>
</html>
