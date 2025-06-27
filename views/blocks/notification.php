<div class="container">
    <div class="row">
        <div class="col">
            <?php if (!empty($_SESSION['err'])): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['err']; unset($_SESSION['err']); ?>
                    <div class="cross_close"><i class="fas fa-times"></i></div>
                </div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['succ'])): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?php echo $_SESSION['succ']; unset($_SESSION['succ']); ?>
                    <div class="cross_close"><i class="fas fa-times"></i></div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>