<?php //date_default_timezone_set('America/Bogota');?>
<footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b><?php echo date('d/m/Y'); ?></b>
    </div>
    <strong><a href="http://.com/">{{session()->get('nombre')}} </a>- <?php echo date('Y'); ?></strong> 
  </footer>