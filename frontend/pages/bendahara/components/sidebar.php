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
            <img src="../../assets/logos/person.svg" alt="Photo Profile" class="profile-img">
        <?php
        }
        ?>
        <div class="profile-name">
            <p><?php echo $data['name']; ?></p>
        </div>
        <div class="profile-role">
            <p><?php echo $data['role']; ?></p>
        </div>
    </div>
    <button type="button" class="logout" id="logoutModal">Logout</button>
</section>