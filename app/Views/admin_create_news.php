<?=  $this->extend('layout/admin/admin_layout') ?>
<?= $this->section('content') ?>

<form action="" method="post" id="text-editor">
    <div class="form-group my-2">
        <label for="">Title</label>
        <input type="text" name="title" placeholder="News title" required class="form-control">
    </div>
    <div class="form-group my-2">
        <label for="">Content</label>
        <textarea name="content" cols="30" rows="10" placeholder="Write a great news!" id="" class="form-control"></textarea>
    </div>
    <div class="form-group">
        <button class="btn btn-primary" type="submit" name="status" value="published">Publish</button>
        <button class="btn btn-secondary" type="submit" name="status" value="draft">Save to Draft</button>
    </div>
</form>

<?= $this->endSection() ?>