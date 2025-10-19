<main class="py-4">
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:80px;">ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th style="width:120px;">Rol</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($res && mysqli_num_rows($res) > 0): ?>
                                <?php while ($u = mysqli_fetch_assoc($res)): ?>
                                    <tr>
                                        <td><?php echo (int)$u['id']; ?></td>
                                        <td><?php echo e($u['nombre']); ?></td>
                                        <td><?php echo e($u['email']); ?></td>
                                        <td>
                                            <?php if ($u['rol'] === 'admin'): ?>
                                                <span class="badge bg-primary">admin</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">cliente</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        No hay usuarios registrados.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>