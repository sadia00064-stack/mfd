<div class="container mt-4">
  <h3>MEL Managers</h3>
  <?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('success'); ?></div>
  <?php endif; ?>
  <a href="<?= site_url('melusers/create'); ?>" class="btn btn-primary mb-3">Add MEL Manager</a>

  <table class="table table-striped">
    <thead>
      <tr>
        <th>Fullname</th>
        <th>Username</th>
        <th>Email</th>
        <th></th>
      </tr>
    </thead>
    <tbody>
      <?php if(!empty($users)): foreach($users as $u): ?>
        <?php if($u->accounttype==3): ?>
          <tr>
            <td><?= htmlspecialchars($u->fullname); ?></td>
            <td><?= htmlspecialchars($u->username); ?></td>
            <td><?= htmlspecialchars($u->email); ?></td>
            <td>
              <a href="<?= site_url('melusers/edit/'.$u->custid); ?>" class="btn btn-sm btn-secondary">Edit</a>
              <a href="<?= site_url('melusers/delete/'.$u->custid); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
            </td>
          </tr>
        <?php endif; ?>
      <?php endforeach; else: ?>
        <tr><td colspan="4">No MEL Managers found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
