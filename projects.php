<!-- our project -->
<?php include 'layout/glass.php'; ?>

<!-- navbar -->
<?php include 'layout/dark-navigation.php'; ?>

<section class="Our projects-section">
    <div class="container">
        <div class="projects-header ">
            <div class="d-flex flex-column  mb-5">
                <h1 class="project-title">مشاريعنا</h1>
                <h2 class="project-subtitl">خبرة تبني ثقة ..</h2>
            </div>
            <!-- authenticated -->
            <?php include 'layout/authenticated.php'; ?>
        </div>

        <div class="row">
            <h3 class="project-Browse">تصفح قائمة المشاريع</h3>

            <!-- Card 1 -->
            <div class="col-md-6 project-work">
                <div class="card project-card">
                    <div class="card-circle">
                        <a href="single-project.php" class="glass-circle">
                            <?php
                            $content = '<p class="project-vision">رؤية المشروع</p>';
                            renderGlassSurface($content);
                            ?>
                        </a>
                    </div>
                    <a href="single-project.php">
                        <img src="assets/images/Olives.png" class="card-img-top" alt="Cloud">
                    </a>
                    <div class="card-body">
                        <p class="card-text">أعمال مشروع محطة السحابب</p>
                        <p class="card-text textcity">مدينة ابها</p>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-6 project-work">
                <div class="card project-card">
                    <div class="card-circle">
                        <a href="single-project.php" class="glass-circle">
                            <?php
                            $content = '<p class="project-vision">رؤية المشروع</p>';
                            renderGlassSurface($content);
                            ?>
                        </a>
                    </div>
                    <a href="single-project.php">
                        <img src="assets/images/Olives.png" class="card-img-top" alt="Olives">
                    </a>
                    <div class="card-body">
                        <p class="card-text">أعمال مشروع محطة الزيتون</p>
                        <p class="card-text textcity">مدينة خميس مشيط</p>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-6 project-work">
                <div class="card project-card">
                    <div class="card-circle">
                        <a href="single-project.php" class="glass-circle">
                            <?php
                            $content = '<p class="project-vision">رؤية المشروع</p>';
                            renderGlassSurface($content);
                            ?>
                        </a>
                    </div>
                    <a href="single-project.php">
                        <img src="assets/images/Cloud2.png" class="card-img-top" alt="Cloud">
                    </a>
                    <div class="card-body">
                        <p class="card-text">أعمال مشروع محطة السحابب</p>
                        <p class="card-text textcity">مدينة ابها</p>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col-md-6 project-work">
                <div class="card project-card">
                    <div class="card-circle">
                        <a href="single-project.php" class="glass-circle">
                            <?php
                            $content = '<p class="project-vision">رؤية المشروع</p>';
                            renderGlassSurface($content);
                            ?>
                        </a>
                    </div>
                    <a href="single-project.php">
                        <img src="assets/images/Olives2.png" class="card-img-top" alt="Olives">
                    </a>
                    <div class="card-body">
                        <p class="card-text">أعمال مشروع محطة الزيتون</p>
                        <p class="card-text textcity">مدينة خميس مشيط</p>
                    </div>
                </div>
            </div>

            <!-- Card 5 -->
            <div class="col-md-6 project-work">
                <div class="card project-card">
                    <div class="card-circle">
                        <a href="single-project.php" class="glass-circle">
                            <?php
                            $content = '<p class="project-vision">رؤية المشروع</p>';
                            renderGlassSurface($content);
                            ?>
                        </a>
                    </div>
                    <a href="single-project.php">
                        <img src="assets/images/Station B15.png" class="card-img-top" alt="Station B15">
                    </a>
                    <div class="card-body">
                        <p class="card-text">عمال مشروع تطوير محطة بي 15</p>
                        <p class="card-text textcity">مدينة صمخ</p>
                    </div>
                </div>
            </div>

            <!-- Card 6 -->
            <div class="col-md-6 project-work">
                <div class="card project-card">
                    <div class="card-circle">
                        <a href="single-project.php" class="glass-circle">
                            <?php
                            $content = '<p class="project-vision">رؤية المشروع</p>';
                            renderGlassSurface($content);
                            ?>
                        </a>
                    </div>
                    <a href="single-project.php">
                        <img src="assets/images/Olives3.png" class="card-img-top" alt="Olives3">
                    </a>
                    <div class="card-body">
                        <p class="card-text">أعمال مشروع محطة الزيتون</p>
                        <p class="card-text textcity">مدينة خميس مشيط</p>
                    </div>
                </div>
            </div>

            <a class="btn about-us-btn m-auto mt-2" href="#">رؤية المزيد</a>

        </div>
    </div>
</section>

<!-- Contact Section -->
<?php include 'components/home/contact-section.php'; ?>

<!-- Footer -->
<?php include 'layout/footer.php'; ?>