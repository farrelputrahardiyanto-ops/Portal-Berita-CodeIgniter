<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    	<link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>
<body>

<?= $this->extend('layout/page_layout') ?>

<?=  $this->section('content') ?>

    <div class="container mt-3">
        <div class="row">
            <div class="col-md-6">

            <h3 class="h3">Hello <?= $name ?>!</h3>
            <p>Silahkan hubungi kami melalui link berikut</p>

            <form action="" class="form">

            <div class="form-group">
                <label for="">Email</label>
                <input type="email" class="form-control">
            </div>

            <div class="form-group">
                <label for="">Message</label>
                <textarea name="message" id="" cols="30" rows="10" class="form-control"></textarea>
            </div>

            <div class="form-group">
                <input type="submit" class="btn btn-primary w-100">
            </div>
            </form>
            </div>
        </div>
    </div>

    
    <?=  $this->endSection() ?>
    
</body>
</html>