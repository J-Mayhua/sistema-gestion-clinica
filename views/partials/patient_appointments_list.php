<?php
$emptyTitle = $emptyTitle ?? 'Aún no tienes citas';
$emptyText = $emptyText ?? 'Cuando reserves un horario, aparecerá aquí con su estado actual.';
$badgeClasses = [
    'pendiente' => 'badge-pending',
    'confirmada' => 'badge-confirmed',
    'completada' => 'badge-completed',
    'cancelada' => 'badge-cancelled',
];
?>
<?php if (empty($appointments)): ?>
    <div class="empty-state">
        <h3><?= e($emptyTitle) ?></h3>
        <p><?= e($emptyText) ?></p>
        <a class="btn btn-primary btn-sm" href="<?= e(app_url('views/users/patient_request_form.php')) ?>">Reservar cita</a>
    </div>
<?php else: ?>
    <div class="appointment-list" role="list">
        <?php foreach ($appointments as $appointment): ?>
            <?php
            $estado = $appointment['estado'] ?? 'Pendiente';
            $estadoKey = strtolower($estado);
            $badgeClass = $badgeClasses[$estadoKey] ?? 'badge-neutral';
            $citaFecha = $appointment['cita_fecha'] ?? '';
            $horaInicio = $appointment['hora_inicio'] ?? '';
            $horaFin = $appointment['hora_fin'] ?? '';
            $doctor = trim((string) ($appointment['nombre_doctor'] ?? ''));
            ?>
            <article class="appointment-card" role="listitem">
                <div class="appointment-date">
                    <?php if ($citaFecha !== ''): ?>
                        <strong><?= e(date('d/m', strtotime($citaFecha))) ?></strong>
                        <span><?= e(date('Y', strtotime($citaFecha))) ?></span>
                    <?php else: ?>
                        <strong>—</strong>
                        <span>Sin fecha</span>
                    <?php endif; ?>
                </div>

                <div class="appointment-body">
                    <h2><?= e($appointment['especialidad'] ?? 'Consulta') ?></h2>
                    <div class="appointment-meta">
                        <?php if ($doctor !== ''): ?>
                            <span>Dr(a). <?= e($doctor) ?></span>
                        <?php endif; ?>
                        <?php if ($horaInicio !== '' && $horaFin !== ''): ?>
                            <span><?= e(substr($horaInicio, 0, 5)) ?>–<?= e(substr($horaFin, 0, 5)) ?></span>
                        <?php endif; ?>
                        <span>Solicitada el <?= e($appointment['fecha_solicitud'] ?? '—') ?></span>
                    </div>
                    <div>
                        <span class="badge <?= e($badgeClass) ?>"><?= e($estado) ?></span>
                    </div>
                </div>

                <div class="appointment-actions">
                    <a class="btn btn-secondary btn-sm" href="<?= e(app_url('views/users/view_appointment.php?id=' . (int) $appointment['cita_id'])) ?>">Ver detalles</a>
                    <?php if (Appointment::transicionValida($estado, 'Cancelada')): ?>
                        <form action="<?= e(app_url('views/users/cancel_appointment.php')) ?>" method="post" data-confirm="¿Cancelar esta cita? El horario volverá a quedar disponible." data-confirm-label="Sí, cancelar cita">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= e($appointment['cita_id']) ?>">
                            <button class="btn btn-danger btn-sm" type="submit">Cancelar</button>
                        </form>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
