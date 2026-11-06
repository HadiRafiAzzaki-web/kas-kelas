<?php
/**
 * @var array{
 *     img_profile: ?string,
 *     name: string,
 *     role: string
 * } $data
 */
?>

<section class="sidebar">
    <div class="profile">
        <?php if ($data['img_profile'] !== null && $data['img_profile'] !== '') {
        ?>
            <img src="http://localhost/kas-kelas/frontend/assets/uploads/profiles/<?php echo basename($data['img_profile']); ?>" alt="Photo Profile" class="profile-img">
        <?php
        } else {
        ?>
            <img src="http://localhost/kas-kelas/frontend/assets/logos/person.svg" alt="Photo Profile" class="profile-img">
        <?php
        }
        ?>
        <div class="profile-name">
            <div><?php echo $data['name']; ?></div>
        </div>
        <div class="profile-role">
            <div><?php echo $data['role']; ?></div>
        </div>
        <?php if ($data['role'] === 'siswa'): ?>
        <div class="status">✓ Tidak ada tanggungan</div>
        <?php endif; ?>
    </div>
    <button type="button" class="logout" id="logoutModal">Logout</button>
</section>
