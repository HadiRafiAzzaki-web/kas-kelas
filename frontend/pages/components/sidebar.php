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
        <?php if ($data['img_profile'] !== null) {
        ?>
            <img src="<?php echo $data['img_profile'] ?>" alt="Photo Profile" class="profile-img">
        <?php
        } else {
        ?>
            <img src="../../../../assets/logos/person.svg" alt="Photo Profile" class="profile-img">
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