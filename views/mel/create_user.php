<div class="container mt-4">
  <h3><?= $action=='create' ? 'Create' : 'Edit'; ?> MEL Manager</h3>
  <?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
  <?php endif; ?>

  <?php if($action=='create'): ?>
    <?= form_open('melusers/store'); ?>
  <?php else: ?>
    <?= form_open('melusers/update/'.$user->custid); ?>
  <?php endif; ?>

    <div class="form-group">
      <label>Fullname</label>
      <input type="text" name="fullname" class="form-control" value="<?= isset($user)?htmlspecialchars($user->fullname):''; ?>" required>
    </div>

    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" class="form-control" value="<?= isset($user)?htmlspecialchars($user->username):''; ?>" <?= $action=='edit'?'readonly':''; ?> required>
    </div>

    <div class="form-group">
      <label>Password <?= $action=='edit'?'(leave blank to keep)':''; ?></label>
      <input type="password" name="password_plain" class="form-control" <?= $action=='create'?'required':''; ?>>
    </div>

    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" class="form-control" value="<?= isset($user)?htmlspecialchars($user->email):''; ?>">
    </div>

    <button type="submit" class="btn btn-primary"><?= $action=='create'?'Create':'Update'; ?></button>
    <a href="<?= site_url('melusers'); ?>" class="btn btn-secondary">Cancel</a>

  <?= form_close(); ?>
</div>
