<h2>Daftar Reservasi Hotel</h2>
<?php if (empty($this->reservations)): ?>
    <p>Belum ada reservasi.</p>
<?php else: ?>
    <ul>
        <?php foreach ($this->reservations as $index => $res): ?>
            <li>
                <?= $res ?>
                <form method="post" style="display:inline;">
                    <input type="hidden" name="cancel" value="<?= $index ?>">
                    <button type="submit">Cancel</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
