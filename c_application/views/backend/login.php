<!DOCTYPE HTML>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
  <meta name="author" content="Ilgar Guliyev">
  <title><?= $title ?></title>
  <link href="<?= base_url('public') ?>/favicon.ico" rel="shortcut icon">
  <link rel="stylesheet" type="text/css" href="<?= base_url('public/backend/css/vendor.min.css'.config_item('cache')) ?>">
  <link rel="stylesheet" type="text/css" href="<?= base_url('public/backend/css/login.css'.config_item('cache')) ?>">
</head>
<body>
  <main class="login">
    <section class="login-container">
      <div class="login-content">
          <div class="login-header">
              <h2><?= label('login') ?></h2>
              <p><?= label('login_description') ?></p>
          </div>
          <form action="<?= base_url(get_language().'/dashboard/home')?>" method="post">
              <div class="input-box">
                  <label for="email"><?= label('email') ?></label>
                  <input id="email" type="email" name="email" placeholder="<?= label('enter_your_email_address') ?>" required>
              </div>
              <div class="input-box">
                  <label for="password"><?= label('password') ?></label>
                  <input id="password" type="password" class="password" name="password" placeholder="<?= label('enter_your_password') ?>" required>
              </div>
              <button type="submit"><?= label('login') ?></button>
              <?php if($this->session->flashdata('flash')): ?>
                <div class="alert alert-<?= $this->session->flashdata('alert') ?>" role="alert">
                  <?= $this->session->flashdata('flash') ?>
                </div>
              <?php endif; ?>
          </form>
      </div>
    </section>
    <section class="login-image">
      <img src="<?= base_url('uploads/'.$setting['login_image']) ?>" alt="<?= label('login') ?>">
    </section>
  </main>
</body>
</html>