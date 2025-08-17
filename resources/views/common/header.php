<header class="navbar navbar-expand-lg navbar-light bg-light border-bottom navbar-header pc-header">
    <div class="container-fluid betplus-container-fluid">
        <div class="navbar-logo">
            <a class="navbar-brand" href="<?php echo G5_URL; ?>">
                <img src="<?php echo G5_IMG_URL; ?>/logo.png" alt="main-logo">
            </a>
        </div>
    </div>
</header>
<header class="navbar navbar-expand-lg navbar-light bg-light border-bottom navbar-header m-header">
    <div class="container-fluid betplus-container-fluid">
        <div class="navbar-logo">
            <a class="navbar-brand" href="<?php echo G5_URL; ?>">
                <img src="<?php echo G5_IMG_URL; ?>/logo.png" alt="main-logo">
            </a>
        </div>
    </div>
</header>
<div class="mb_login">
    <?php if($is_member) { ?>
    <a href="<?php echo G5_BBS_URL ?>/member_confirm.php?url=register_form.php">
        <?php } else { ?>
        <a href="<?php echo G5_BBS_URL ?>/login.php">
            <?php } ?>
            <i class="fa fa-user" aria-hidden="true"></i></a>
</div>