<!doctype html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="author" content="Ilgar Guliyev">
    <title><?= $title ?></title>
    <link href="<?= base_url('public') ?>/favicon.ico" rel="shortcut icon">
    <link rel="stylesheet" type="text/css" href="<?= base_url('public/backend/css/vendor.min.css'.config_item('cache')) ?>">
    <link rel="stylesheet" type="text/css" href="<?= base_url('public/backend/css/style.css'.config_item('cache')) ?>">
</head>
<body>
  <nav>
    <div class="nav-left">
        <a href="<?= base_url(get_language()) ?>" target="_blank">
            <img class="logo" src="<?= base_url('uploads/'.$setting['logo']) ?>">
        </a>
        <span class="menu" data-url="<?= base_url(get_language().'/dashboard/config/menu?redirect='.current_url()) ?>">
            <img src="<?= base_url('public/backend/images/menu.png') ?>">
        </span>
    </div>
    <div class="nav-right">
        <div class="language">
            <span>
                <img src="<?= base_url('public/backend/flags/'.$clanguage['name'].'.png') ?>" alt="<?= $clanguage['name'] ?>">
            </span>
            <?php if (count($language) > 1): ?>
                <div class="dropdown">
                    <ul>
                        <?php foreach ($language as $key => $value){ ?>
                            <?php if($clanguage['id'] == $value['id']) continue; ?>
                            <li>
                                <a href="<?= base_url(get_language().'/language/switcher/'.$value['code']) ?>">
                                    <img src="<?= base_url('public/backend/flags/').$value['name'].'.png' ?>" alt="<?= $value['name'] ?>">
                                </a>
                            </li>
                        <?php } ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
        <div class="line">
            <img src="<?= base_url('public/backend/images/line.png') ?>">
        </div>
        <div class="user-container">
            <p><?= label('welcome') ?></p>
            <a href="javascript:void(0);" class="user">
                <img src="<?= base_url('uploads/admin/'.$admin['image']) ?>">
                <span><?= $admin['fullname'] ?></span>
            </a>
            <span>
                <img src="<?= base_url('public/backend/images/arrow-down.png') ?>">
            </span>
            <div class="dropdown">
                <ul>
                    <?php if ($admin['privilege'] == 1): ?>
                        <li>
                            <a href="<?= base_url(get_language().'/dashboard/admin') ?>"><i class="fas fa-users-cog"></i><?= label('adminlist') ?></a>
                        </li>
                        <li>
                            <a href="<?= base_url(get_language().'/dashboard/setting') ?>"><i class="fas fa-cogs"></i><?= label('setting') ?></a>
                        </li>
                        <li>
                            <a href="<?= base_url(get_language().'/dashboard/language') ?>"><i class="fas fa-globe"></i><?= label('language') ?></a>
                        </li>
                        <li>
                            <a href="<?= base_url(get_language().'/dashboard/translate') ?>"><i class="fas fa-language"></i><?= label('translate') ?></a>
                        </li>
                    <?php endif; ?>
                    <li>
                        <a href="<?= base_url(get_language().'/dashboard/home/logout') ?>"><i class="fas fa-power-off"></i><?= label('logout') ?></a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
  </nav>